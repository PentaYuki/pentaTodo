# PentaTodo — Hướng Dẫn Hoàn Thiện Hệ Thống

## 📋 Danh Sách Chi Tiết Những Gì Thiếu & Phần Nào Là Mock

### 1. Backend Issues & Fixes

#### 🔴 CRITICAL - Phải fix ngay

**JWT Secret Hardcoded**
```php
// CURRENT (INSECURE): app/Services/JwtService.php line 6
protected static $secret = 'penta_todo_jwt_secret_key_2026_change_me_in_prod';

// FIX: Use env variable
protected static $secret = env('JWT_SECRET', 'dev-key-change-in-production');
```

**Missing CORS Header**
- ❌ Frontend (port 5173) không thể call backend (port 8000)
- **FIX**: Add CORS middleware hoặc config

**Missing checkAndSetOverdueTasks()**
```php
// Called in TaskController.php:17 nhưng không implement
// FIX: Add method to TaskController
private function checkAndSetOverdueTasks(): void
{
    Task::where('status', '!=', 'completed')
        ->whereNotNull('due_date')
        ->where('due_date', '<', Carbon::now())
        ->update(['status' => 'overdue']);
}
```

#### 🟠 HIGH - Missing Features

**Password Reset Workflow**
```
POST /api/password-reset/request
- email: required
- response: { success, message }

GET /api/password-reset/verify/{token}
- Verify token valid
- response: { valid, expires_at }

POST /api/password-reset/confirm
- token: required
- new_password: required
- response: { success, message }
```

**Email Verification**
- Add `email_verified_at` column check
- POST /api/auth/send-verification-email
- GET /api/auth/verify-email/{token}

**Token Refresh**
```php
POST /api/auth/refresh
- old_token: required (in header)
- response: { token, expires_in }
```

**API Key Management**
- Currently `api_code` created but never used
- Need: GET /api/api-keys, POST /api/api-keys, DELETE /api/api-keys/{key}
- Create Alternative auth: `Authorization: ApiKey <api_code>`

---

### 2. Task Management - Missing Features

**❌ MISSING ENDPOINTS**

1. **Task Deletion**
   ```
   DELETE /api/tasks/{id}
   - Only creator/boss can delete
   - Soft delete recommended (add deleted_at column)
   ```

2. **Task General Update**
   ```
   PUT /api/tasks/{id}
   - title, description, priority, assignee_id, due_date
   - Currently only status can be updated
   ```

3. **Task Search & Filter**
   ```
   GET /api/tasks?status=pending&priority=high&assignee_id=5&due_before=2026-12-31
   - Currently: no filtering at all
   - Add query parameters to index()
   ```

4. **Task History/Changelog**
   - Migration: `create_task_histories_table`
   - Log: old_value → new_value for each change
   - GET /api/tasks/{id}/history

5. **Task Comments/Discussion**
   - Model: TaskComment
   - Relation: Task hasMany TaskComment
   - Migration & Controller

**❌ MISSING VALIDATIONS**
- Assignee validation: Check if user exists when assigning
- Due date validation: Can't be in past
- Priority validation: Only low/medium/high
- Title uniqueness: No duplicate titles (optional)

**⚠️ MOCK IMPLEMENTATION**
- `checkAndSetOverdueTasks()` called but not implemented
- Overdue detection should be automatic via cronjob/scheduler
- Currently: Must manually update status

---

### 3. Approval Workflow - Incomplete

**❌ MISSING FEATURES**

1. **Rejection Reasons**
   ```php
   // Add column to approvals table
   $table->text('rejection_reason')->nullable();
   
   // Capture in action() endpoint
   POST /api/approvals/{id}/action
   {
       "status": "rejected",
       "rejection_reason": "More details needed"
   }
   ```

2. **Multi-Level Approvals**
   ```
   Current: 1 approver only
   Need: approval_chain (array in metadata)
   
   Example:
   - Employee submits
   - Manager approves (level 1)
   - Department head approves (level 2)
   - Boss final approval (level 3)
   ```

3. **Approval Timeout/SLA**
   ```php
   // Add columns
   $table->integer('sla_hours')->default(24);
   $table->dateTime('deadline')->nullable();
   
   // Create deadline when approval created
   $deadline = now()->addHours($approval->sla_hours);
   ```

4. **Approval History**
   - Track status changes: who changed from pending → approved, when
   - Add `ApprovalHistory` model + migration
   - Log each action with user + timestamp

5. **Batch Approvals**
   ```
   POST /api/approvals/batch-action
   {
       "approval_ids": [1, 2, 3],
       "status": "approved"
   }
   ```

**⚠️ MOCK PATTERNS**
- Approver auto-assignment "chỉ chooses manager or boss"
   - Actually should check department, availability, workload
- No validation that approver is qualified
- Task status update on approval success works, but no transaction

---

### 4. Activity Management - Security Issues

**❌ AUTHORIZATION MISSING**
- Currently: Anyone can CRUD any activity (no auth check)
- FIX: Add middleware checks
  - Only organizer/participants can edit
  - Only boss can view all

**❌ MISSING FEATURES**

1. **Participant Validation**
   ```php
   // Current: accepts array without checking
   // FIX: Validate each participant exists (if ID)
   $request->validate([
       'participants.*' => 'required|exists:users,id' // if array of IDs
   ]);
   ```

2. **Conflict Detection**
   ```
   When creating activity with participants, check if they have overlapping meetings
   GET /api/activities/conflicts?participants=1,2,3&start_time=...&end_time=...
   ```

3. **Attendee Confirmation**
   ```
   Activity hasMany ActivityAttendee
   - attendee_id, status (pending/confirmed/declined)
   - RSVP endpoint: POST /api/activities/{id}/attendees/{userId}/respond
   ```

4. **Calendar Sync**
   - iCal export: GET /api/activities/{id}.ics
   - Google Calendar integration

**⚠️ INCOMPLETE**
- Timezone: All times assumed UTC
  - Add `timezone` field to activities
  - Convert on output based on user's timezone
  
- No validation of end_time > start_time on create (only on update)

---

### 5. AI & MCP Integration - 100% MOCK

**🔴 simulateAiAgent() is Pure Fake**

Current implementation (lines 161-200 of DashboardController):
```php
public function simulateAiAgent(Request $request)
{
    // Creates DUMMY data:
    // 1. Reads overdue tasks (actually useful part)
    // 2. Creates fake MCP log with hardcoded random actions
    // 3. Updates AI memory with timestamp only
    
    // Problems:
    $actions = [  // ← Hardcoded list, can't extend
        'scan_overdue_tasks' => "...",
        'auto_approve_routine' => "...",
        'optimize_workload' => "...",
    ];
    
    $randomKey = array_rand($actions);  // ← Random, not intelligent
}
```

**What's actually needed:**

1. **Real Async Job Processing**
   ```
   Queue::dispatch(new RunAiWorkflow($userId))
   
   Job should:
   - Call LLM API (OpenAI/Claude/Gemini)
   - Build context from AiMemory
   - Execute actual workflow (not random)
   - Log real results
   ```

2. **MCP Server Implementation**
   - Currently: Just logs actions in database
   - Need: Actual Model Context Protocol implementation
   - Tools: Create tools for tasks, approvals, activities
   - Schemas: Define input/output for each tool

3. **AI Memory Not Used**
   ```
   // Memory is saved but never read by AI
   - Save: ✅ saveAiMemory() works
   - Use: ❌ No retrieval in any AI logic
   
   // Should build prompt with memory:
   $memories = AiMemory::where('user_id', $userId)->get();
   $systemPrompt = "You are helpful assistant. Context: " . 
       $memories->map(fn($m) => "{$m->key}: {$m->value}")->join(", ");
   ```

4. **Action Execution**
   - simulateAiAgent logs actions but doesn't execute them
   - Example: `auto_approve_routine` suggests approvals but doesn't approve
   - Need: Create actual approvals/tasks based on AI decision

5. **Error Handling**
   ```
   // Currently: No try-catch
   // Need: Handle LLM API failures gracefully
   try {
       $response = OpenAI::request(...);
   } catch (Exception $e) {
       McpLog::create(['status' => 'failed', 'details' => $e->getMessage()]);
       throw;
   }
   ```

**To Make It Real:**

```bash
# Install LLM client
composer require openai-php/client
# or
composer require anthropic/sdk

# Create Job class
php artisan make:job RunAiWorkflow

# Create actual MCP tools
# app/Mcp/Tools/CreateTaskTool.php
# app/Mcp/Tools/ApproveRequestTool.php
# etc.
```

---

### 6. Frontend - 95% Missing

**Current State:**
- `welcome.blade.php`: Skeleton HTML + inline CSS only (200 lines)
- `resources/js/app.js`: Empty (just `//`)
- `resources/css/app.css`: Empty
- **Zero Vue components, routing, state management**

**Needed Implementation:**

**Phase 1: Base Setup**
```bash
npm install vue@3 vue-router@4 pinia axios
```

Create `resources/js/app.js`:
```javascript
import { createApp } from 'vue'
import { createRouter, createWebHistory } from 'vue-router'
import { createPinia } from 'pinia'
import App from './App.vue'

// Routes
import LoginPage from './pages/Login.vue'
import DashboardPage from './pages/Dashboard.vue'
import TasksPage from './pages/Tasks.vue'
// ...

const routes = [
    { path: '/login', component: LoginPage },
    { path: '/dashboard', component: DashboardPage },
    { path: '/tasks', component: TasksPage },
    // ...
]

const app = createApp(App)
app.use(createRouter({ history: createWebHistory(), routes }))
app.use(createPinia())
app.mount('#app')
```

**Phase 2: Core Pages**
```
resources/js/pages/
├── Login.vue              (Auth form)
├── Register.vue           (Invite code registration)
├── Dashboard.vue          (Stats, notifications, quick actions)
├── Tasks/
│   ├── TaskList.vue       (Table with filters)
│   ├── TaskCreate.vue     (Modal or page)
│   └── TaskDetail.vue     (View/edit single task)
├── Approvals/
│   ├── ApprovalList.vue
│   └── ApprovalDetail.vue
├── Activities/
│   ├── Calendar.vue       (or list)
│   └── ActivityForm.vue
└── Settings.vue
```

**Phase 3: Components**
```
resources/js/components/
├── Layout/
│   ├── MainLayout.vue    (Navbar, sidebar)
│   ├── AuthLayout.vue    (For login/register)
│   └── SideNav.vue
├── Forms/
│   ├── TaskForm.vue
│   ├── ApprovalForm.vue
│   └── FormField.vue
├── Common/
│   ├── StatusBadge.vue
│   ├── UserAvatar.vue
│   ├── Modal.vue
│   ├── Toast.vue
│   └── LoadingSpinner.vue
└── Tables/
    ├── DataTable.vue
    └── Pagination.vue
```

**Phase 4: Stores (Pinia)**
```
resources/js/stores/
├── auth.js      (user, token, login, logout, register)
├── tasks.js     (tasks list, create, update)
├── approvals.js
├── ui.js        (modals, toasts, loading states)
└── notifications.js
```

**Phase 5: API Client**
```javascript
// resources/js/api/client.js
import axios from 'axios'

const client = axios.create({
    baseURL: '/api'
})

client.interceptors.request.use(config => {
    const token = localStorage.getItem('token')
    if (token) {
        config.headers.Authorization = `Bearer ${token}`
    }
    return config
})

export default client
```

**Missing Pages/Features:**
- ❌ Login/Register pages
- ❌ Task dashboard + CRUD UI
- ❌ Approval workflow UI
- ❌ Activity calendar
- ❌ User profile/settings
- ❌ Admin panel
- ❌ Reports/analytics
- ❌ Mobile responsive layout
- ❌ Dark/light theme toggle
- ❌ Error pages (404, 500)
- ❌ Dialogs/modals (delete confirm, etc.)
- ❌ Data export (CSV, PDF)
- ❌ Real-time notifications (WebSocket)

---

### 7. Database Migrations - Needed

**Migration to Add:**

1. **Password Reset Token**
   ```php
   Schema::create('password_resets', function (Blueprint $table) {
       $table->string('email');
       $table->string('token');
       $table->timestamp('created_at');
       $table->unique('email');
   });
   ```

2. **Task History**
   ```php
   Schema::create('task_histories', function (Blueprint $table) {
       $table->id();
       $table->foreignId('task_id')->constrained()->onDelete('cascade');
       $table->foreignId('user_id')->nullable()->constrained();
       $table->string('field'); // 'status', 'priority', etc.
       $table->text('old_value')->nullable();
       $table->text('new_value')->nullable();
       $table->timestamps();
       $table->index(['task_id', 'created_at']);
   });
   ```

3. **Activity Attendees**
   ```php
   Schema::create('activity_attendees', function (Blueprint $table) {
       $table->id();
       $table->foreignId('activity_id')->constrained()->onDelete('cascade');
       $table->foreignId('user_id')->constrained()->onDelete('cascade');
       $table->enum('status', ['pending', 'confirmed', 'declined']);
       $table->timestamps();
       $table->unique(['activity_id', 'user_id']);
   });
   ```

4. **MCP Tool Calls**
   ```php
   Schema::create('mcp_tool_calls', function (Blueprint $table) {
       $table->id();
       $table->foreignId('mcp_log_id')->constrained('mcp_logs')->onDelete('cascade');
       $table->string('tool_name');
       $table->json('input_params');
       $table->json('output_result')->nullable();
       $table->string('status'); // 'pending', 'success', 'failed'
       $table->timestamps();
   });
   ```

5. **Soft Delete for Tasks**
   ```php
   // Add to tasks table
   $table->softDeletes();
   ```

---

### 8. Testing - 0% Complete

**Current State:** 2 empty example test files

**Must Implement:**

**Unit Tests** (tests/Unit/)
```php
// tests/Unit/JwtServiceTest.php
class JwtServiceTest extends TestCase {
    public function test_generate_token() { }
    public function test_validate_token() { }
    public function test_invalid_token_fails() { }
    public function test_expired_token_fails() { }
}

// tests/Unit/UserTest.php
class UserTest extends TestCase {
    public function test_user_has_department() { }
    public function test_is_boss() { }
    public function test_is_manager() { }
    public function test_is_employee() { }
}
```

**Feature Tests** (tests/Feature/)
```php
// tests/Feature/AuthTest.php
class AuthTest extends TestCase {
    public function test_login_with_valid_credentials() { }
    public function test_login_fails_with_invalid_password() { }
    public function test_register_with_valid_invite_code() { }
    public function test_register_fails_with_invalid_invite_code() { }
    public function test_jwt_middleware_rejects_missing_token() { }
}

// tests/Feature/TaskTest.php
class TaskTest extends TestCase {
    public function test_employee_sees_only_own_tasks() { }
    public function test_manager_sees_department_tasks() { }
    public function test_boss_sees_all_tasks() { }
    public function test_create_task() { }
    public function test_update_task_status() { }
    public function test_approval_created_on_task_completion() { }
}

// tests/Feature/ApprovalTest.php
class ApprovalTest extends TestCase {
    public function test_approve_task_completion() { }
    public function test_reject_task_completion() { }
    public function test_task_status_updated_on_approval() { }
}
```

---

### 9. Configuration & DevOps

**Missing `.env.example`**
```env
APP_NAME=PentaTodo
APP_ENV=local
APP_DEBUG=true
APP_KEY=base64:generated-by-artisan-key-generate
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite
DB_DATABASE=database.sqlite

JWT_SECRET=change-me-in-production
JWT_EXPIRY=86400
JWT_ALGORITHM=HS256

QUEUE_CONNECTION=sync

MAIL_DRIVER=log
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_FROM_ADDRESS=noreply@pentatodo.local
MAIL_FROM_NAME="PentaTodo"

# Optional: LLM Integration
OPENAI_API_KEY=
ANTHROPIC_API_KEY=

# File Storage
FILESYSTEM_DISK=local
FILESYSTEM_VISIBILITY=private
```

**Missing `.dockerignore`**
```
.env.local
.env.*.local
/node_modules
/vendor
/storage/logs
.git
.gitignore
```

**Docker Compose Missing** (if need full stack)
```yaml
version: '3.9'
services:
  app:
    build: .
    ports:
      - "8000:9000"
    volumes:
      - ./:/var/www
    depends_on:
      - db
  
  db:
    image: mysql:8.0
    environment:
      MYSQL_ROOT_PASSWORD: root
      MYSQL_DATABASE: pentatodo
    volumes:
      - db-data:/var/lib/mysql
  
  nginx:
    image: nginx:latest
    ports:
      - "80:80"
    volumes:
      - ./docker/nginx/default.conf:/etc/nginx/conf.d/default.conf
      - ./:/var/www
    depends_on:
      - app

volumes:
  db-data:
```

---

### 10. Documentation & API Docs

**Missing:**
- ❌ API Documentation (OpenAPI/Swagger)
- ❌ Setup guide
- ❌ Contributing guidelines
- ❌ Architecture decision records (ADRs)
- ❌ Database schema diagram
- ❌ Sequence diagrams for workflows

**Need to Create:**

1. **Swagger/OpenAPI** (`/openapi.yaml`)
   ```yaml
   openapi: 3.0.0
   info:
     title: PentaTodo API
     version: 1.0.0
   paths:
     /api/login:
       post:
         requestBody:
           content:
             application/json:
               schema:
                 properties:
                   email:
                     type: string
                   password:
                     type: string
   ```

2. **Setup Guide** (`SETUP.md`)
3. **Contribution Guide** (`CONTRIBUTING.md`)
4. **API Client Examples** (`API-EXAMPLES.md`)

---

## 🎯 Summary Table: What's Mock vs Real

| Feature | Status | Notes |
|---------|--------|-------|
| JWT Auth | ✅ Real | Works correctly |
| User Registration | ✅ Real | Smart invite code routing |
| Task CRUD | ⚠️ Partial | No delete, update, search |
| Task Status Update | ✅ Real | With approval workflow |
| Approvals | ⚠️ Partial | Single level only, no reasons |
| Activities | ⚠️ Partial | No auth, no conflict check |
| AI Agent | ❌ 100% Mock | Random actions, no LLM |
| Notifications | ⚠️ Mock | Pull-based, no persistence |
| Dashboard Stats | ✅ Real | Works but no historical data |
| Frontend | ❌ 0% | Skeleton HTML only |
| Tests | ❌ 0% | No tests at all |
| Logging | ⚠️ Basic | File logging only |

---

## 🚀 Quick Start for Developers

```bash
# Clone & Setup
git clone <repo>
cd PentaTodo

# Backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve

# Frontend (different terminal)
npm install
npm run dev
# Visit http://localhost:5173

# Run tests
php artisan test

# Check code quality
./vendor/bin/pint
```

---

*Detailed implementation guide for PentaTodo*
*Last updated: 2026-06-19*
