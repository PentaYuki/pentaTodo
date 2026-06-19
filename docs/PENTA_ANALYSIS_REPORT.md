# 🏗️ PentaTodo — Báo Cáo Phân Tích Hệ Thống Toàn Diện

> **Ngày:** 2026-06-19  
> **Phiên bản phân tích:** v1.0  
> **Mức độ hoàn thiện thực tế:** ~45%

---

## MỤC LỤC

1. [Tổng Quan Hệ Thống & Kiến Trúc](#1-tổng-quan-hệ-thống--kiến-trúc)
2. [Điểm Nghẽn Hệ Thống (Bottlenecks)](#2-điểm-nghẽn-hệ-thống-bottlenecks)
3. [Lỗi Liên Kết Database & Schema](#3-lỗi-liên-kết-database--schema)
4. [Bộ Bìa Test Tổng Hợp (Test Coverage Plan)](#4-bộ-bìa-test-tổng-hợp-test-coverage-plan)
5. [Tool Đề Xuất Cho Từng Bộ Phận](#5-tool-đề-xuất-cho-từng-bộ-phận)
6. [Cơ Chế Mở Rộng Hệ Thống](#6-cơ-chế-mở-rộng-hệ-thống)
7. [Kết Luận & Lộ Trình Ưu Tiên](#7-kết-luận--lộ-trình-ưu-tiên)

---

## 1. Tổng Quan Hệ Thống & Kiến Trúc

### Công Nghệ & Kiến Trúc Hiện Tại

| Tầng | Công Nghệ Hiện Tại | Ghi Chú |
|------|-------------------|--------|
| **Backend** | Laravel 13.8 + PHP 8.3 | Thuần REST API |
| **Frontend** | Vue.js (skeleton) + Tailwind 4.0 | Chưa có SPA |
| **Database** | SQLite (dev) / MySQL (prod) | 6 bảng custom + 2 bảng Laravel mặc định |
| **Xác Thực** | JWT tự implement (HS256) | Secret hardcoded |
| **Queue** | Database driver (sync) | Không có async worker thực sự |
| **Container** | Docker (PHP 8.4-FPM + Nginx + MySQL) | Sẵn sàng |

### Sơ Đồ Luồng Dữ Liệu Hiện Tại

```
[Client] → HTTP REST → [Middleware: auth.jwt]
                              ↓
                    [Routes in web.php]
                              ↓
               ┌──────┬──────┬──────┬──────┬──────┐
               │ Auth │ Task │Appro-│Activ-│Dash- │
               │      │      │ val  │ ity  │ board│
               └──────┴──────┴──────┴──────┴──────┘
                              ↓
                    [Eloquent Models + SQLite]
```

---

## 2. Điểm Nghẽn Hệ Thống (Bottlenecks)

### 🔴 CRITICAL: Điểm Nghẽn Nghiêm Trọng

#### 2.1. JWT Secret Hardcoded (Security Bottleneck)

**File:** `app/Services/JwtService.php:9`
```php
protected static $secret = 'penta_todo_jwt_secret_key_2026_change_me_in_prod';
```

**Tác động:**
- 🔴 Mọi dev đều biết secret → Có thể forge token
- 🔴 Không thể rotate secret khi deploy
- 🔴 Nếu source code leak, toàn bộ hệ thống bị compromise

**Giải pháp:**
```php
protected static $secret = null;
public static function getSecret(): string {
    if (!self::$secret) {
        self::$secret = env('JWT_SECRET', Str::random(64));
    }
    return self::$secret;
}
```
Cập nhật `.env`: `JWT_SECRET=your_production_secret_here`

---

#### 2.2. Không Có CORS Configuration (Connectivity Bottleneck)

**Tác động:**
- 🔴 Frontend không thể gọi API từ domain khác
- 🔴 Browser sẽ block tất cả requests do CORS policy
- 🔴 Hệ thống hoàn toàn không thể hoạt động với Vue.js SPA

**Giải pháp:** Install `laravel-cors` package hoặc config middleware:
```bash
composer require fruitcake/laravel-cors
```
Publish config và set allowed origins, methods, headers.

---

#### 2.3. Auth Middleware Load User Mỗi Request (Performance Bottleneck)

**File:** `app/Http/Middleware/AuthMiddleware.php:33`
```php
$user = User::find($payload['sub']);
```

**Tác động:**
- 🔴 Mỗi API request (kể cả GET /api/stats) đều query database
- 🔴 Tốn ~5-20ms per request, với 1000 request → 5-20s database time
- 🔴 Không tận dụng cache

**Giải pháp:**
```php
// Option 1: Lazy load - chỉ query khi thực sự cần
$user = User::find($payload['sub']); // keep but ensure eager loading

// Option 2: Cache user trong request lifecycle
private static $users = [];
```

---

#### 2.4. `checkAndSetOverdueTasks()` Gọi Mỗi Khi GET /api/tasks (Performance Bottleneck)

**File:** `app/Http/Controllers/TaskController.php:21`
```php
$this->checkAndSetOverdueTasks();
```

**Tác động:**
- 🟠 Mỗi lần xem danh sách tasks đều UPDATE database
- 🟠 Với 10k tasks, mỗi GET request mất thêm 50-200ms
- 🟠 Lãng phí: không phải request nào cũng cần check overdue

**Giải pháp:**
```php
// Option 1: Chạy qua scheduled task (cron)
// app/Console/Kernel.php
$schedule->call(function () {
    Task::whereNotIn('status', ['completed', 'overdue'])
        ->whereNotNull('due_date')
        ->where('due_date', '<', Carbon::now())
        ->update(['status' => 'overdue']);
})->everyMinute();

// Option 2: Dùng queue job
dispatch(new CheckOverdueTasksJob());
```

---

#### 2.5. AI/MCP Integration 100% Mock (Functional Bottleneck)

**File:** `app/Http/Controllers/DashboardController.php:182-235`

**Tác động:**
- 🔴 `simulateAiAgent()` chỉ tạo dummy log, chọn action ngẫu nhiên
- 🔴 AI Memory được lưu nhưng không AI nào đọc
- 🔴 MCP Log không thực sự MCP protocol
- 🔴 Marketing claim "AI-powered" không đúng với thực tế

**Giải pháp:**
```bash
composer require openai-php/client
# Hoặc Anthropic SDK
```

Tạo Service thực sự:
```php
class AiAgentService {
    public function analyzeOverdueTasks(): array { ... }
    public function autoApproveRoutine(User $user): bool { ... }
    public function suggestWorkloadOptimization(): array { ... }
}
```

---

### 🟠 HIGH: Điểm Nghẽn Trung Bình

#### 2.6. Route Định Nghĩa Trong web.php Thay Vì api.php

**File:** `routes/web.php` — Tất cả API routes đều ở đây

**Tác động:**
- 🟠 Không có prefix `/api` mặc định
- 🟠 Không có rate limiting middleware
- 🟠 Không có API versioning
- 🟠 Không thể apply middleware riêng cho API

**Giải pháp:** Tạo `routes/api.php` và cấu hình trong `bootstrap/app.php`:
```php
->withRouting(
    web: __DIR__.'/../routes/web.php',
    api: __DIR__.'/../routes/api.php',
    commands: __DIR__.'/../routes/console.php',
    health: '/up',
)
```

---

#### 2.7. Không Có Rate Limiting (Security Bottleneck)

**Tác động:**
- 🟠 Brute-force login attacks không bị chặn
- 🟠 DOS attacks từ 1 IP có thể gây sập hệ thống
- 🟠 API có thể bị abuse data scraping

**Giải pháp:**
```php
// Trong RouteServiceProvider hoặc bootstrap/app.php
RateLimiter::for('api', fn (Request $request) => 
    Limit::perMinute(60)->by($request->user()?->id ?: $request->ip())
);
```

---

#### 2.8. Password Reset + Email Verification Không Có

**Tác động:**
- 🟠 User quên mật khẩu không thể đăng nhập → mất tài khoản vĩnh viễn
- 🟠 Không verify email → spam accounts dễ dàng
- 🟠 Thiếu tính năng cơ bản nhất của authentication

**Giải pháp:** 
```bash
php artisan make:notification ResetPasswordNotification
php artisan make:notification VerifyEmailNotification
```
Implement `MustVerifyEmail` interface + routes.

---

#### 2.9. Task Controller Thiếu CRUD Cơ Bản

**Tác động:**
- 🟠 Không có `PUT /api/tasks/{id}` để update thông tin task
- 🟠 Không có `DELETE /api/tasks/{id}` để xóa task
- 🟠 Không có filter/search/pagination → UX kém với >100 tasks

**Giải pháp:**
```php
public function update(Request $request, $id) { ... }
public function destroy($id) { ... }
public function index(Request $request) {
    // Thêm filter: ?status=pending&priority=high&search=keyword
}
```

---

#### 2.10. Activity Controller Không Có Authorization

**File:** `app/Http/Controllers/ActivityController.php`

**Tác động:**
- 🟠 Ai cũng có thể GET/POST/PUT/DELETE activities
- 🟠 Employee có thể sửa/cuộc họp của Boss
- 🟠 Không có audit trail

**Giải pháp:**
```php
// Thêm middleware hoặc check role
if (!$user->isBoss() && !$user->isManager()) {
    // Employee chỉ xem được activities có mình trong participants
    $activities = $activity->whereJsonContains('participants', $user->name);
}
```

---

### 🟡 MEDIUM: Điểm Nghẽn Nhẹ

#### 2.11. Thiếu Pagination Cho Tất Cả Endpoints

**Tác động:**
- 🟡 Load toàn bộ tasks/approvals trong 1 response
- 🟡 Với 10k records, memory consumption có thể >50MB
- 🟡 Frontend phải tự xử lý virtual scrolling

**Giải pháp:**
```php
$tasks = $query->latest()->paginate(20);
```

---

#### 2.12. N+1 Query Problem

**File:** `app/Http/Controllers/TaskController.php`
```php
$tasks = $query->with(['assignee', 'creator'])->latest()->get();
```

**Tác động:**
- 🟡 Mặc dù đã dùng `with()` (eager loading), nhưng nhiều chỗ khác không dùng
- 🟡 `DashboardController::stats()` query users nhiều lần
- 🟡 `ApprovalController::index()` không eager load relationships

**Giải pháp:** Audit tất cả queries và thêm `with()` / `load()`.

---

#### 2.13. Không Có Async Queue Worker

**Tác động:**
- 🟡 AI simulate chạy đồng bộ → block request
- 🟡 Gửi email không thể async
- 🟡 Không thể schedule background tasks

**Giải pháp:**
```bash
# Cấu hình queue worker thực sự
php artisan queue:work --queue=high,default
```

---

## 3. Lỗi Liên Kết Database & Schema

### 3.1. 🔴 Không Có Index Cho Foreign Keys

**Migration files:**
- `tasks.assignee_id` → có FK nhưng KHÔNG có index
- `tasks.creator_id` → có FK nhưng KHÔNG có index
- `approvals.requester_id` → có FK nhưng KHÔNG có index
- `approvals.approver_id` → có FK nhưng KHÔNG có index
- `activities.participants` → là JSON, không thể index
- `activities.type`/`status` → không có index
- `approvals.type`/`status` → không có index

**Tác động:** JOIN queries trên FK sẽ quét full table với >10k records.

**Giải pháp (migration mới)**: 
```php
Schema::table('tasks', function (Blueprint $table) {
    $table->index('assignee_id');
    $table->index('creator_id');
    $table->index('status');
    $table->index(['status', 'due_date']);
});
// + approvals, activities, ai_memories, mcp_logs
```

---

### 3.2. 🔴 `approvals.related_id` Không Có Foreign Key + Index

**File:** `database/migrations/2026_06_17_000003_create_approvals_table.php:22`
```php
$table->unsignedBigInteger('related_id')->nullable();
```

**Tác động:**
- ❌ Không có FK constraint → có thể reference ID không tồn tại
- ❌ Không có index → query trên `related_id` chậm
- ❌ `related_id` polymorphic nhưng không có `related_type`

**Giải pháp:**
```php
$table->unsignedBigInteger('related_id')->nullable()->index();
$table->string('related_type')->nullable()->index();
// Hoặc dùng Morphs
$table->morphs('related');
```

---

### 3.3. 🔴 `activities.participants` Là JSON Array Không Indexable

**File:** `database/migrations/2026_06_17_000004_create_activities_table.php:23`
```php
$table->json('participants')->nullable();
```

**Tác động:**
- ❌ Không thể tìm activities của 1 user nhanh chóng
- ❌ Phải dùng `whereJsonContains()` chậm
- ❌ Không thể JOIN với users table

**Giải pháp:** Tạo bảng pivot:
```php
Schema::create('activity_participants', function (Blueprint $table) {
    $table->id();
    $table->foreignId('activity_id')->constrained()->cascadeOnDelete();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->unique(['activity_id', 'user_id']);
});
```

---

### 3.4. 🔴 `approvals.type` Không Có Enum/Constraint

**File:** `migrations/2026_06_17_000003_create_approvals_table.php:21`
```php
$table->string('type'); // No enum, no check constraint
```

**Migration ghi chú:** `task_complete` (với underscore)  
**Controller dùng:** `task_completion` (với "tion" ở cuối)

**Tác động:** Inconsistency nghiêm trọng:
- ✅ Migration: `'task_complete'`
- ✅ Controller: `'task_completion'`
- ❌ Cả hai có thể được lưu → khó query

**Giải pháp:**
```php
$table->string('type'); // Vẫn dùng string nhưng ENFORCE ở code
// Hoặc use enum column:
// $table->string('type')->default('task_completion');
```
Thêm validation ở controller: `in:task_completion,leave_request,expense_claim,other`

---

### 3.5. 🟠 `ai_memories.user_id` Nullable Không Indexed

**File:** `migrations/2026_06_17_000005_create_ai_memories_table.php:16`
```php
$table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
$table->string('key')->index();
```

**Tác động:**
- Query: `WHERE user_id = ? OR user_id IS NULL` → không thể dùng index hiệu quả
- Partial index không được hỗ trợ bởi MySQL đầy đủ

**Giải pháp:**
```php
$table->index('user_id');
// Hoặc composite index
$table->index(['user_id', 'key']);
```

---

### 3.6. 🟠 Không Có Soft Delete Cho Bất Kỳ Bảng Nào

**Tác động:**
- ❌ Xóa task/approval/activity là mất vĩnh viễn
- ❌ Không có audit trail cho các thao tác xóa
- ❌ Không thể khôi phục dữ liệu

**Giải pháp:**
```php
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model {
    use SoftDeletes;
    // protected $dates = ['deleted_at'];
}
```
Migration: `$table->softDeletes();`

---

### 3.7. 🟠 Migration `0001_01_01_000001` và `0002` (jobs, cache) Không Cần Thiết

**Tác động:**
- 🟡 Cache table mặc định dùng file driver, database cache table không dùng
- 🟡 Jobs table dùng queue nhưng hệ thống dùng sync driver

**Giải pháp:** Bỏ 2 migrations này nếu không dùng database queue/cache.

---

### 3.8. 🟠 `tasks.metadata` JSON Không Có Validation Schema

**File:** `database/migrations/2026_06_17_000002_create_tasks_table.php:23`
```php
$table->json('metadata')->nullable();
```

**Tác động:**
- Có thể lưu bất kỳ JSON nào → không consistent
- Frontend không biết format mong đợi

**Giải pháp:** Document schema hoặc cast sang DTO:
```php
protected function casts(): array {
    return [
        'metadata' => TaskMetadata::class, // Custom cast
    ];
}
```

---

### 3.9. Sơ Đồ Database Quan Hệ Đã Sửa

```
┌─────────────────────────────────────────────────────────────┐
│                        departments                           │
│  id (PK) | name | employee_invite_code | manager_invite_code│
└─────────────────────────┬───────────────────────────────────┘
                          │ 1
                          │
                  ┌───────┴───────┐─────────────────┐
                  │               │                  │
          ┌───────┴───────┐       │                  │
          │     users      │       │                  │
          │  id (PK)       │       │                  │
          │  department_id │       │                  │
          │  (FK → dept)   │       │                  │
          │  role          │       │                  │
          │  api_code (UQ) │       │                  │
          └───┬───┬───┬───┘       │                  │
              │   │   │           │                  │
     ┌────────┘   │   └───────────┼──────────────────┘
     │            │               │
┌────┴────┐ ┌────┴────┐ ┌────────┴────────┐
│  tasks  │ │approvals│ │  ai_memories    │
│ assignee│ │requester│ │ user_id (FK)    │
│ creator │ │approver │ └─────────────────┘
└─────────┘ │related  │
            └─────────┘
```

---

## 4. Bộ Bìa Test Tổng Hợp (Test Coverage Plan)

### 4.1. Unit Tests

#### JwtServiceTest.php
| # | Test Case | Input | Expected |
|---|-----------|-------|----------|
| 1 | Generate token thành công | User object | 3-part JWT string |
| 2 | Validate token hợp lệ | Valid JWT | Array with sub, email, role |
| 3 | Validate token hết hạn | Expired JWT | null |
| 4 | Validate token sai signature | Tampered JWT | null |
| 5 | Validate token sai format | "abc.def" | null |
| 6 | Base64URL encode/decode roundtrip | Binary data | Giống gốc |

#### UserTest.php
| # | Test Case | Input | Expected |
|---|-----------|-------|----------|
| 7 | isBoss() khi role=boss | role='boss' | true |
| 8 | isBoss() khi role=employee | role='employee' | false |
| 9 | isManagerOf() boss vs employee | Boss + Employee | true |
| 10 | isManagerOf() manager cùng dept | Manager + Employee cùng department | true |
| 11 | isManagerOf() manager khác dept | Manager + Employee khác department | false |
| 12 | Password được hash tự động | password='secret123' | Hash khác plaintext |

### 4.2. Feature Tests

#### AuthTest.php
| # | Test Case | Endpoint | Expected Status |
|---|-----------|----------|----------------|
| 13 | Login thành công | POST /api/login | 200 + token |
| 14 | Login sai password | POST /api/login | 401 |
| 15 | Login email không tồn tại | POST /api/login | 401 |
| 16 | Register với BOSS code | POST /api/register (invite=BOSS-GLOBAL-000) | 210 + role=boss |
| 17 | Register với manager invite | POST /api/register (invite dept manager) | 210 + role=manager |
| 18 | Register với employee invite | POST /api/register (invite dept employee) | 210 + role=employee |
| 19 | Register với code không hợp lệ | POST /api/register (invite=INVALID) | 422 |
| 20 | Register trùng email | POST /api/register (email đã tồn tại) | 422 |
| 21 | GET /me không có token | GET /api/me | 401 |
| 22 | GET /me với token hợp lệ | GET /api/me + Bearer | 200 + user info |
| 23 | GET /me với token hết hạn | GET /api/me + expired token | 401 |

#### TaskTest.php
| # | Test Case | Endpoint | Expected |
|---|-----------|----------|----------|
| 24 | Boss thấy tất cả tasks | GET /api/tasks | All tasks |
| 25 | Employee chỉ thấy task của mình | GET /api/tasks | Filtered tasks |
| 26 | Tạo task thành công | POST /api/tasks | 201 + task |
| 27 | Tạo task không có title | POST /api/tasks (no title) | 422 |
| 28 | Tạo task với priority sai | POST /api/tasks (priority=urgent) | 422 |
| 29 | Manager assign task ngoài department | POST /api/tasks (assignee khác dept) | 403 |
| 30 | Employee tạo task hoàn thành → auto approval | PUT /api/tasks/{id}/status (completed) | Pending approval |
| 31 | Boss update status trực tiếp | PUT /api/tasks/{id}/status (completed) | Completed |
| 32 | Update status không có quyền | PUT /api/tasks/{id}/status (employee ≠ assignee) | 403 |
| 33 | Overdue auto-detect | Task due_date < now | status=overdue |

#### ApprovalTest.php
| # | Test Case | Endpoint | Expected |
|---|-----------|----------|----------|
| 34 | Boss thấy tất cả approvals | GET /api/approvals | All |
| 35 | Employee chỉ thấy approval mình tạo | GET /api/approvals | Own requests |
| 36 | Tạo approval request | POST /api/approvals | 201 |
| 37 | Approve approval → task completed | POST /api/approvals/{id}/action (approved) | Task = completed |
| 38 | Reject approval → task revert | POST /api/approvals/{id}/action (rejected) | Task = original status |
| 39 | Người khác approve hộ | POST /api/approvals/{id}/action (not approver) | 403 |
| 40 | Trùng approval cho cùng task | Task completed 2 lần | Duplicate blocked |

#### ActivityTest.php
| # | Test Case | Endpoint | Expected |
|---|-----------|----------|----------|
| 41 | Tạo activity | POST /api/activities | 201 |
| 42 | Tạo activity với end_time < start_time | POST (invalid time) | 422 |
| 43 | Get activities list | GET /api/activities | 200 + array |
| 44 | Update activity status | PUT /api/activities/{id} | 200 |
| 45 | Delete activity | DELETE /api/activities/{id} | 200 |

#### DashboardTest.php
| # | Test Case | Endpoint | Expected |
|---|-----------|----------|----------|
| 46 | Boss stats counts | GET /api/stats | All tasks counts |
| 47 | Manager stats chỉ department | GET /api/stats | Department tasks |
| 48 | Employee stats chỉ của mình | GET /api/stats | Own tasks |
| 49 | Notifications có dữ liệu | GET /api/notifications | Array ≤5 |
| 50 | AI memory save | POST /api/ai-memory | 200 + memory |
| 51 | AI memory get | GET /api/ai-memory | Array of memories |
| 52 | AI memory delete | DELETE /api/ai-memory/{id} | 200 |
| 53 | AI simulate | POST /api/ai-simulate | 200 + log |

#### MiddlewareTest.php
| # | Test Case | Input | Expected |
|---|-----------|-------|----------|
| 54 | Không có Authorization header | Request | 401 |
| 55 | Bearer token sai | Request + fake token | 401 |
| 56 | Token hợp lệ | Request + valid JWT | Pass through |
| 57 | Token trong query param | Request + ?token=... | Pass through |

### 4.3. Integration Tests

| # | Test Case | Mô Tả |
|---|-----------|-------|
| 58 | Full workflow employee → manager | Employee tạo task → hoàn thành → approval → manager duyệt → task completed |
| 59 | Full workflow employee → boss (no manager) | Employee (dept không có manager) → boss duyệt |
| 60 | Department isolation | Manager dept A không thấy data dept B |
| 61 | Concurrent task updates | 2 users update cùng task → consistency |
| 62 | Large dataset performance | 1000 tasks → filter/search < 500ms |

### 4.4. Security Tests

| # | Test Case | Mô Tả |
|---|-----------|-------|
| 63 | SQL Injection | Attempt SQL injection trong task title |
| 64 | XSS | XSS trong description |
| 65 | Token bruteforce | Nhiều request với token sai |
| 66 | Role escalation | Employee cố gắng access boss endpoint |

### 4.5. Frontend Tests (Future)

| # | Test Case | Mô Tả |
|---|-----------|-------|
| 67 | Login page render | UI render correctly |
| 68 | Login form validation | Empty fields → error |
| 69 | Task list display | Tasks display correctly |
| 70 | Approval workflow UI | Button states + status |

---

## 5. Tool Đề Xuất Cho Từng Bộ Phận

### 5.1. Kế Toán (Finance/Accounting)

| Tool | Mô Tả | Endpoints Cần |
|------|-------|---------------|
| **Invoice Generator** | Tạo hóa đơn từ approval đã duyệt | `POST /api/invoices`, `GET /api/invoices` |
| **Expense Tracker** | Theo dõi chi phí theo department | `POST /api/expenses`, `GET /api/expenses` |
| **Budget Manager** | Quản lý ngân sách department | `POST /api/budgets`, `GET /api/budgets` |
| **Payment Scheduler** | Lên lịch thanh toán | `POST /api/payments`, `GET /api/payments` |
| **Report Generator** | Tạo báo cáo tài chính | `POST /api/finance-reports` |
| **Tax Calculator** | Tính thuế tự động | Background job |

### 5.2. Nhân Sự (HR)

| Tool | Mô Tả | Endpoints Cần |
|------|-------|---------------|
| **Leave Manager** | Quản lý nghỉ phép + duyệt | `POST /api/leaves`, `PUT /api/leaves/{id}/approve` |
| **Timesheet System** | Chấm công | `POST /api/timesheets`, `GET /api/timesheets` |
| **Employee Directory** | Danh bạ nhân viên | `GET /api/users` (cần tạo profile endpoint) |
| **Recruitment Tracker** | Theo dõi tuyển dụng | `POST /api/candidates`, `POST /api/interviews` |
| **Onboarding Checklist** | Checklist nhân viên mới | `POST /api/onboarding` |
| **Performance Review** | Đánh giá hiệu suất | `POST /api/reviews` |

### 5.3. Kinh Doanh (Sales/Business)

| Tool | Mô Tả | Endpoints Cần |
|------|-------|---------------|
| **CRM (Customer Relationship)** | Quản lý khách hàng | `POST /api/customers`, `GET /api/customers` |
| **Lead Tracker** | Theo dõi lead | `POST /api/leads`, `PUT /api/leads/{id}/status` |
| **Contract Manager** | Quản lý hợp đồng | `POST /api/contracts`, `POST /api/contracts/approve` |
| **Meeting Scheduler** | Lịch hẹn với khách (mở rộng từ Activity) | `POST /api/meetings` |
| **Deal Pipeline** | Pipeline deal | `POST /api/deals` |
| **Invoice → Payment** | Theo dõi thanh toán | Kết nối với Finance |

### 5.4. IT / Technical

| Tool | Mô Tả | Endpoints Cần |
|------|-------|---------------|
| **Deployment Tracker** | Theo dõi deploy | `POST /api/deployments` |
| **Incident Manager** | Quản lý sự cố | `POST /api/incidents` |
| **Asset Inventory** | Quản lý thiết bị | `POST /api/assets` |
| **API Key Manager** | Quản lý API keys | `GET /api/me/generate-api-key` |
| **System Health Dashboard** | Dashboard health | `GET /api/system/health` |
| **Log Viewer** | Xem logs | `GET /api/logs` |

### 5.5. Marketing

| Tool | Mô Tả | Endpoints Cần |
|------|-------|---------------|
| **Campaign Manager** | Quản lý chiến dịch | `POST /api/campaigns` |
| **Content Calendar** | Lịch content | `POST /api/content` |
| **Social Media Scheduler** | Đăng bài tự động | `POST /api/social-posts` |
| **Analytics Dashboard** | Dashboard analytics | `GET /api/analytics` |
| **Email Campaign** | Gửi email marketing | `POST /api/email-campaigns` |

### 5.6. Quản Lý Dự Án (PM - Project Management)

| Tool | Mô Tả | Dùng Bảng Có Sẵn? |
|------|-------|-------------------|
| **Gantt Chart** | Timeline dự án | Mở rộng từ `tasks` + `metadata` |
| **Resource Allocator** | Phân bổ nhân lực | Dùng `users` + `tasks` |
| **Milestone Tracker** | Theo dõi milestone | `tasks` với type=project |
| **Risk Registry** | Quản lý rủi ro | Bảng mới `risks` |
| **Sprint Board** | Kanban/Scrum | Frontend view trên `tasks` |

---

## 6. Cơ Chế Mở Rộng Hệ Thống

### 6.1. Kiến Trúc Plugin / Module

Để hỗ trợ thêm bộ phận mới mà không phá vỡ hệ thống hiện tại, cần áp dụng kiến trúc module:

```
app/
├── Modules/                          # Thư mục modules mới
│   ├── Core/                         # Module cốt lõi (hiện tại)
│   │   ├── Controllers/
│   │   ├── Models/
│   │   ├── Migrations/
│   │   └── Routes/
│   ├── Finance/                      # Module Tài chính
│   │   ├── Controllers/
│   │   ├── Models/
│   │   ├── Migrations/
│   │   └── Routes/
│   ├── HR/                           # Module Nhân sự
│   │   ├── Controllers/
│   │   ├── Models/
│   │   └── Routes/
│   └── Sales/                        # Module Kinh doanh
│       ├── Controllers/
│       ├── Models/
│       └── Routes/
│
├── Http/                             # Giữ nguyên (core)
│   └── Controllers/
├── Models/                            # Core models
└── Services/
```

### 6.2. Service Provider Cho Từng Module

Mỗi module sẽ có Service Provider riêng:
```php
// app/Modules/Finance/FinanceServiceProvider.php
class FinanceServiceProvider extends ServiceProvider {
    public function register(): void {
        // Đăng ký routes
        // Đăng ký commands
        // Đăng ký listeners
    }
    
    public function boot(): void {
        // Load migrations từ module
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
        // Load routes
        $this->loadRoutesFrom(__DIR__.'/../routes/api.php');
    }
}
```

Thêm vào `config/app.php`:
```php
'providers' => [
    // ...
    App\Modules\Finance\FinanceServiceProvider::class,
    App\Modules\HR\HRServiceProvider::class,
],
```

### 6.3. Ai Là Người Thêm Tool?

| Vai Trò | Trách Nhiệm | Công Cụ Cần |
|---------|-------------|-------------|
| **Super Admin / System Architect** | Khởi tạo module mới, cấu hình routing, migration | CLI: `php artisan module:create Finance` |
| **Developer của bộ phận đó** | Code controller, model, validation, business logic | IDE + Laravel |
| **Tech Lead** | Review code, merge, deploy | GitHub + CI/CD |
| **Product Owner (Boss)** | Quyết định module nào được thêm | Admin UI |
| **End User (Manager/Employee)** | Đề xuất tính năng, test, feedback | Frontend UI |

**Quy trình thêm tool mới:**

```
1. Yêu cầu từ bộ phận → Product Owner (Boss)
       ↓
2. System Architect phê duyệt + tạo module skeleton
       ↓
3. Developer implement:
   a. Tạo Model + Migration
   b. Tạo Controller + Validation
   c. Định nghĩa Routes
   d. Viết Tests
   e. Thêm vào Permission Matrix
       ↓
4. Tech Lead review code + merge
       ↓
5. CI/CD Deploy lên staging
       ↓
6. End User test + feedback
       ↓
7. Deploy production
```

### 6.4. Permission Matrix Cho Module Mới

```php
// app/Providers/PermissionServiceProvider.php
class PermissionServiceProvider extends ServiceProvider {
    protected $permissions = [
        'finance' => [
            'invoice.create' => ['boss', 'manager'],
            'invoice.read' => ['boss', 'manager', 'employee'],
            'invoice.approve' => ['boss'],
            'expense.create' => ['boss', 'manager'],
            'expense.read' => ['boss', 'manager'],
            'budget.manage' => ['boss'],
        ],
        'hr' => [
            'leave.create' => ['employee'],
            'leave.approve' => ['manager', 'boss'],
            'timesheet.read' => ['boss', 'manager'],
            'employee.read' => ['boss', 'manager'],
            'employee.create' => ['boss'],
        ],
        'sales' => [
            'customer.create' => ['employee', 'manager'],
            'customer.read' => ['boss', 'manager', 'employee'],
            'deal.create' => ['employee'],
            'deal.approve' => ['manager', 'boss'],
        ],
    ];
}
```

### 6.5. Migration Strategy Cho Module Mới

Mỗi module có prefix riêng:
```
database/
├── migrations/                      # Core migrations
├── modules/
│   ├── finance/
│   │   ├── 2026_07_01_000001_create_invoices_table.php
│   │   └── 2026_07_01_000002_create_expenses_table.php
│   ├── hr/
│   │   └── 2026_07_01_000001_create_leaves_table.php
│   └── sales/
│       └── 2026_07_01_000001_create_customers_table.php
```

### 6.6. Frontend Component Extension

```javascript
// resources/js/modules/finance/index.js
const financeModule = {
    name: 'finance',
    routes: [
        { path: '/invoices', component: InvoiceList },
        { path: '/invoices/create', component: InvoiceCreate },
    ],
    sidebarItems: [
        { label: 'Hóa đơn', icon: 'file-invoice', route: '/invoices' },
        { label: 'Chi phí', icon: 'receipt', route: '/expenses' },
    ],
    permissions: ['invoice.create', 'invoice.read'],
};
```

---

## 7. Kết Luận & Lộ Trình Ưu Tiên

### Priority Matrix

| Priority | Item | Tác Động | Nỗ Lực | 
|----------|------|----------|--------|
| 🔴 P0 | JWT Secret → .env | Security | 1h |
| 🔴 P0 | CORS configuration | Connectivity | 1h |
| 🔴 P0 | Route migration → api.php | Structure | 2h |
| 🔴 P0 | DB indexes cho FKs | Performance | 2h |
| 🟠 P1 | Rate limiting | Security | 3h |
| 🟠 P1 | Password reset + Email verification | Authentication | 4h |
| 🟠 P1 | Task CRUD (PUT + DELETE + Filter) | Functionality | 4h |
| 🟠 P1 | Activity authorization | Security | 2h |
| 🟠 P1 | Pagination all endpoints | Performance | 3h |
| 🟡 P2 | Async queue + job processing | Performance | 8h |
| 🟡 P2 | Soft delete | Data integrity | 3h |
| 🟡 P2 | N+1 query optimization | Performance | 3h |
| 🟢 P3 | Real AI integration (LLM API) | Feature | 16h |
| 🟢 P3 | Participant pivot table | Structure | 4h |
| 🟢 P3 | Tests implementation | Quality | 16h |
| 🟢 P3 | Module architecture | Extensibility | 24h |

### Lộ Trình Ưu Tiên Khắc Phục

**Giai đoạn 0 — Security Hotfix (Ngay lập tức)**
```
[ ] Move JWT secret to .env
[ ] Add CORS middleware
[ ] Add rate limiting
[ ] Remove hardcoded credentials
```

**Giai đoạn 1 — Stability (1-2 ngày)**
```
[ ] Migrate routes to api.php
[ ] Add DB indexes
[ ] Task CRUD hoàn chỉnh (PUT, DELETE, filter)
[ ] Activity authorization
[ ] Pagination
```

**Giai đoạn 2 — Test Coverage (3-5 ngày)**
```
[ ] Unit tests cho JWT + Models
[ ] Feature tests cho Auth
[ ] Feature tests cho Tasks
[ ] Feature tests cho Approvals
[ ] Feature tests cho Activities
```

**Giai đoạn 3 — Extension Preparation (1 tuần)**
```
[ ] Module architecture setup
[ ] Permission matrix system
[ ] ServiceProvider pattern
[ ] Admin tool management UI
```

---

## 📊 Bảng Tổng Kết Lỗi Database

| # | Lỗi | File | Mức Độ | Fix |
|---|-----|------|--------|-----|
| 1 | No indexes on FKs | All migrations | 🔴 | Migration mới |
| 2 | `related_id` no FK + no type | `approvals` | 🔴 | Morphs |
| 3 | `participants` JSON not indexable | `activities` | 🔴 | Pivot table |
| 4 | `type` inconsistency (task_complete vs task_completion) | `approvals` | 🔴 | Standardize |
| 5 | `user_id` nullable no index | `ai_memories` | 🟠 | Index |
| 6 | No soft delete | All tables | 🟠 | Migration |
| 7 | Cache/jobs tables unused | Laravel default | 🟡 | Skip |
| 8 | `metadata` JSON no schema validation | `tasks` | 🟡 | Cast/DTO |

---

*Báo cáo được tạo tự động dựa trên phân tích mã nguồn PentaTodo v1.0-alpha*  
*Tổng số dòng code phân tích: ~1,500 lines*  
*Tổng số lỗi/bottleneck phát hiện: 20+*