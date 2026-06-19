# PentaTodo — Hệ Thống Quản Lý Công Việc & Phê Duyệt Tích Hợp AI

## 📋 Tổng Quan Hệ Thống

**PentaTodo** là một nền tảng quản lý công việc và quy trình phê duyệt dành cho doanh nghiệp, với khả năng tích hợp AI Agent và MCP (Model Context Protocol) để tự động hóa các tác vụ hành chính.

### Công Nghệ Stack

| Tầng | Công Nghệ |
|------|-----------|
| **Backend** | Laravel 13.8, PHP 8.3 |
| **Frontend** | Vue.js (qua Vite) + Tailwind CSS 4.0 |
| **Database** | SQLite (phát triển) / MySQL (production) |
| **Xác Thực** | JWT (Custom Implementation) |
| **Công Cụ** | Docker, Composer, NPM, Vite, PHPUnit |

### Kiến Trúc Phân Tầng

```
┌─────────────────────────────────────────────────────┐
│              Frontend (Vue.js + Tailwind)           │
│         (TRẠNG THÁI: Skeleton HTML chỉ)            │
└────────────────────┬────────────────────────────────┘
                     │ REST API + JWT
┌────────────────────v────────────────────────────────┐
│          Middleware: JWT Auth + Role-Based          │
│              ↓                                       │
│          ┌─────────────────────────────┐           │
│          │   HTTP Controllers (6)      │           │
│          │  - Auth, Tasks, Approvals   │           │
│          │  - Activities, Dashboard    │           │
│          └────────────┬────────────────┘           │
│                       │                            │
│          ┌────────────v────────────────┐           │
│          │    Services & Models        │           │
│          │  - JwtService               │           │
│          │  - 7 Eloquent Models        │           │
│          └────────────┬────────────────┘           │
│                       │                            │
│          ┌────────────v────────────────┐           │
│          │    Database Layer (Eloquent)│           │
│          │    - 8 Migrations           │           │
│          └────────────────────────────┘           │
└─────────────────────────────────────────────────────┘
         ┌──────────────┐    ┌──────────────┐
         │ SQLite (Dev) │    │ MySQL (Prod) │
         └──────────────┘    └──────────────┘
```

---

## 📦 Cấu Trúc Dự Án Chi Tiết

### Backend Structure

```
app/
├── Http/
│   ├── Controllers/  (6 controllers)
│   │   ├── AuthController.php           ✅ Triển khai đủ (Login/Register)
│   │   ├── TaskController.php           ✅ Triển khai đủ (CRUD + Status)
│   │   ├── ApprovalController.php       ✅ Triển khai đủ (Workflow)
│   │   ├── ActivityController.php       ✅ Triển khai đủ (Meeting/Partner Visit)
│   │   ├── DashboardController.php      ⚠️  Phần nào mocked (simulateAiAgent)
│   │   └── Controller.php               ⚪ Base controller (rỗng)
│   └── Middleware/
│       └── AuthMiddleware.php           ✅ Triển khai đủ (JWT validation)
│
├── Models/ (7 models)
│   ├── User.php                         ✅ Triển khai đủ
│   ├── Task.php                         ✅ Triển khai đủ
│   ├── Approval.php                     ✅ Triển khai đủ
│   ├── Department.php                   ✅ Triển khai đủ
│   ├── Activity.php                     ✅ Triển khai đủ
│   ├── AiMemory.php                     ✅ Triển khai đủ
│   └── McpLog.php                       ✅ Triển khai đủ
│
├── Services/
│   └── JwtService.php                   ✅ Triển khai đủ (HS256)
│
└── Providers/
    └── AppServiceProvider.php           ⚪ Rỗng (chỉ cấu hình)
```

### Database & Migrations

```
database/
├── migrations/ (8 files)
│   ├── 0001_01_01_000000_create_users_table.php
│   ├── 0001_01_01_000001_create_cache_table.php
│   ├── 0001_01_01_000002_create_jobs_table.php
│   ├── 2026_06_17_000002_create_tasks_table.php
│   ├── 2026_06_17_000003_create_approvals_table.php
│   ├── 2026_06_17_000004_create_activities_table.php
│   ├── 2026_06_17_000005_create_ai_memories_table.php
│   └── 2026_06_17_000006_create_mcp_logs_table.php
│
├── factories/
│   └── UserFactory.php                  ✅ Để test seeding
│
└── seeders/
    └── DatabaseSeeder.php               ⚪ Rỗng (có thể thêm dữ liệu mẫu)
```

### Frontend

```
resources/
├── js/
│   └── app.js                           ⚪ Rỗng (chỉ dòng comment)
│
├── css/
│   └── app.css                          ⚪ Rỗng (cần Tailwind directives)
│
└── views/
    └── welcome.blade.php                ⚠️  Skeleton HTML + inline styles
                                            (Chưa có Vue SPA routing)
```

### Configuration

```
config/
├── app.php                              ✅ Cấu hình core
├── auth.php                             ✅ Guard + Provider
├── cache.php                            ✅ Session caching
├── database.php                         ✅ DB connection
├── filesystems.php                      ✅ Storage
├── logging.php                          ✅ Log level
├── mail.php                             ✅ SMTP stub
├── queue.php                            ✅ Job queue (synchronous)
├── services.php                         ✅ Third-party API keys
└── session.php                          ✅ Session management
```

### Infrastructure

```
├── Dockerfile                           ✅ PHP 8.4-FPM
├── docker-compose.yml                   ✅ (Nếu có)
├── entrypoint.sh                        ✅ Setup script
├── nginx/default.conf                   ✅ Reverse proxy
│
├── composer.json                        ✅ PHP dependencies
├── package.json                         ✅ Node dependencies
├── vite.config.js                       ✅ Frontend build config
├── phpunit.xml                          ✅ Test runner config
└── artisan                              ✅ CLI tool
```

---

## 🏗️ Chi Tiết Từng Thành Phần

### 1. AUTHENTICATION (Xác Thực)

#### ✅ Triển Khai

- **JWT Service** (`JwtService.php`)
  - ✅ Sinh token HS256 (HMAC-SHA256)
  - ✅ Validate token với signature check
  - ✅ Payload: sub, email, name, role, department_id, iat, exp
  - ✅ Base64URL encoding/decoding
  - ⚠️ Secret key hardcoded: `'penta_todo_jwt_secret_key_2026_change_me_in_prod'` → **PHẢI MOVE TO ENV**

- **Auth Middleware** (`AuthMiddleware.php`)
  - ✅ Validate JWT từ `Authorization: Bearer <token>` header
  - ✅ Fallback to query param `?token=...`
  - ✅ Set `auth()->user()` trong request

- **Auth Controller** (`AuthController.php`)
  - ✅ **Login**: Email + Password validation, token generation
  - ✅ **Register**: Smart invite code routing (BOSS/MANAGER/EMPLOYEE)
    - `BOSS-GLOBAL-000` → Role = boss
    - Department invite codes → Role = manager hoặc employee
  - ✅ Auto-generate API code per user: `penta_<random>`
  - ✅ Password hashing với bcrypt
  - ✅ **GET /me**: Return current user info
  - ✅ Error handling: 401/422 status codes

#### ❌ Thiếu

- ❌ Password reset workflow
- ❌ Email verification
- ❌ Refresh token mechanism (token lifetime hardcoded = 24h)
- ❌ CORS configuration cho frontend
- ❌ Rate limiting trên endpoints
- ❌ API Key authentication (ngoài JWT) - `api_code` field tạo nhưng không dùng

---

### 2. TASK MANAGEMENT (Quản Lý Công Việc)

#### ✅ Triển Khai

**Models & Relations**
- ✅ `Task` model với properties: title, description, status, priority, due_date, metadata
- ✅ Relationships:
  - `assignee()` → User (người nhận công việc)
  - `creator()` → User (người tạo công việc)

**TaskController**
- ✅ **index()**: Role-based visibility
  - Boss: Thấy tất cả tasks
  - Manager: Tasks của department + task tạo/giao cho mình
  - Employee: Task được giao hoặc tạo
  - Auto-detect overdue tasks
- ✅ **store()**: Create new task
  - Validation: title, priority (low/medium/high), optional assignee_id, due_date
  - Permission check: Manager chỉ giao task cho department members
  - Status default = 'pending'
- ✅ **updateStatus()**: Update task status với smart workflow
  - Status enum: pending, in_progress, completed, overdue
  - **Smart Approval Workflow**: Employee marks task as 'completed' → auto-create Approval request
  - Authorization: Assignee, creator, hoặc manager/boss
  - If rejected approval: revert task status

**Database**
- ✅ `tasks` table migration
  - Columns: id, title, description, status, priority, assignee_id, creator_id, due_date, metadata, timestamps
  - ForeignKeys: assignee_id, creator_id → users.id (ON DELETE SET NULL)

#### ⚠️ Phần Mocked/Incomplete

- ⚠️ **checkAndSetOverdueTasks()** method (called nhưng không thấy impl)
  - Ý định: Auto-check + mark overdue tasks
  - Hiện tại: Placeholder, cần implement
- ⚠️ Task deletion endpoint (GET đầy đủ nhưng không có DELETE)
- ⚠️ Task update (PUT) - chỉ có updateStatus, không có update general properties
- ⚠️ Filtering & Search (index chỉ return toàn bộ tasks, không có filter by status/priority/date range)
- ⚠️ Metadata handling - accepted nhưng không có validation rules
- ⚠️ Attachment/file storage cho tasks
- ⚠️ Task history/changelog tracking

#### ❌ Thiếu

- ❌ Subtasks hoặc task dependencies
- ❌ Task comments/notes
- ❌ Task time tracking (spent hours)
- ❌ Recurring tasks
- ❌ Task templates

---

### 3. APPROVAL WORKFLOW (Quy Trình Phê Duyệt)

#### ✅ Triển Khai

**Models & Relations**
- ✅ `Approval` model: title, description, status (pending/approved/rejected), requester_id, approver_id, type, related_id, metadata
- ✅ Relationships:
  - `requester()` → User
  - `approver()` → User

**ApprovalController**
- ✅ **index()**: Role-based approval list
  - Boss: Tất cả approvals
  - Manager: Approvals của department + pending cho mình
  - Employee: Approval requests mình tạo
- ✅ **store()**: Create new approval request manually
  - Validation: title, type, optional related_id
  - Auto-assign approver (manager of dept hoặc boss if no manager)
  - Metadata storage for context
- ✅ **action()**: Approve/Reject
  - Status: approved/rejected only
  - Authorization: Assigned approver or boss
  - **Workflow trigger**: If type='task_completion' → update linked task status

**Database**
- ✅ `approvals` table migration
  - Columns: id, title, description, status, requester_id, approver_id, type, related_id, metadata, timestamps

**Auto-Trigger Integration**
- ✅ Task completion → auto-create Approval request (smart workflow)
- ✅ Prevent duplicate approval requests for same task

#### ⚠️ Phần Mocked/Incomplete

- ⚠️ Approval rejection reasons/notes không được capture
- ⚠️ Multi-level approval chain (chỉ 1 approver)
- ⚠️ Approval timeout/SLA tracking
- ⚠️ Approval history (không track when status changed)

#### ❌ Thiếu

- ❌ Batch approvals
- ❌ Conditional approval rules
- ❌ Email notifications khi approval pending
- ❌ Approval analytics/reports
- ❌ Approval delegation (assign to someone else)

---

### 4. ACTIVITY MANAGEMENT (Quản Lý Hoạt Động/Cuộc Họp)

#### ✅ Triển Khai

**Models**
- ✅ `Activity` model: title, description, type (meeting/partner_visit/other), status (scheduled/completed/cancelled), start_time, end_time, location, participants (array), metadata

**ActivityController**
- ✅ **index()**: Return tất cả activities (no auth required)
- ✅ **store()**: Create activity
  - Validation: title, type, start_time, end_time, location
  - Status default = 'scheduled'
  - Participants = array (names hoặc user IDs)
- ✅ **update()**: Update activity details hoặc status
  - Partial update (some fields)
- ✅ **destroy()**: Delete activity

**Database**
- ✅ `activities` table migration
  - Columns: id, title, description, type, status, start_time, end_time, location, participants (JSON), metadata (JSON), timestamps

#### ⚠️ Phần Mocked/Incomplete

- ⚠️ No user authorization check (ai cũng có thể CRUD)
- ⚠️ Participant validation (accept array nhưng không validate user existence)
- ⚠️ Timezone handling (assume UTC)
- ⚠️ No conflict detection (overbooked participants)

#### ❌ Thiếu

- ❌ Calendar view integration
- ❌ Attendee confirmation/RSVP
- ❌ Activity notifications
- ❌ Room/resource booking
- ❌ Activity recurrence
- ❌ Attendee presence tracking

---

### 5. AI & MCP INTEGRATION (Tích Hợp AI & Model Context Protocol)

#### ✅ Triển Khai

**Models**
- ✅ `AiMemory` model: user_id, key, value, context_type (preference/conversation/agent_state)
- ✅ `McpLog` model: user_id, action, details (JSON), status

**DashboardController - AI Endpoints**
- ✅ **getAiMemory()**: Get user's AI memories + global ones
  - Filtering: `user_id` OR `null` (global)
- ✅ **saveAiMemory()**: Create/update memory
  - Validation: key (string), value (string), context_type enum
  - Upsert: findOrCreate by (user_id, key)
  - Support 3 context types: preference, conversation, agent_state
- ✅ **clearAiMemory()**: Delete memory by ID
- ✅ **getAiLogs()**: Fetch recent AI action logs
  - Boss sees all, employees see own only
  - Limit: 20 recent logs
- ✅ **simulateAiAgent()**: Dummy AI workflow runner
  - Auto-mark overdue tasks
  - Create MCP log with random action (scan_overdue_tasks / auto_approve_routine / optimize_workload)
  - Update last_ai_agent_check memory
  - Return execution summary

**Database**
- ✅ `ai_memories` table migration
- ✅ `mcp_logs` table migration

#### ⚠️ Phần Mocked/Incomplete

- ⚠️ **simulateAiAgent() là 100% MOCK**
  - Không có real AI agent execution
  - Chỉ tạo dummy logs + fake actions
  - Hardcoded action list không thể extend
  - AI không thực sự tự động hóa workflows
- ⚠️ No real MCP protocol implementation
- ⚠️ AI Memory không được sử dụng bởi actual AI (chỉ storage)
- ⚠️ No context/prompt building từ memories
- ⚠️ No integration with actual LLM APIs (OpenAI, Anthropic, etc.)

#### ❌ Thiếu

- ❌ Real AI agent scheduler (async job processing)
- ❌ LLM API integration (OpenAI, Claude, Gemini)
- ❌ Actual MCP Server implementation
- ❌ AI error handling + fallback
- ❌ AI training data preparation
- ❌ Prompt versioning & management
- ❌ AI usage metrics/cost tracking
- ❌ Batch processing cho AI workflows

---

### 6. DASHBOARD & NOTIFICATIONS (Bảng Điều Khiển & Thông Báo)

#### ✅ Triển Khai

**DashboardController**
- ✅ **stats()**: Dashboard statistics
  - Tasks count by status (pending, in_progress, completed, overdue)
  - Pending approvals count
  - Total employees in dept (managers) or company (boss)
  - Assignable users (dropdown data)
  - Department info
  - Role-based filtering
- ✅ **notifications()**: Simple notification feed (soft real-time)
  - Recent tasks (5 most recent)
  - Recent approvals (3 most recent)
  - Formulate simple text notifications
  - Return up to 5 notifications
  - Role-based visibility

#### ⚠️ Phần Mocked/Incomplete

- ⚠️ **Notifications là soft real-time**
  - Không websocket, chỉ pull-based (frontend polling)
  - Stateless (không track read/unread)
  - No persistence
- ⚠️ **stats() không có historical data**
  - No trends, no previous period comparison
  - Just current counts

#### ❌ Thiếu

- ❌ WebSocket cho real-time notifications
- ❌ Notification preferences (mute, channels)
- ❌ Notification persistence + read status
- ❌ Email digest notifications
- ❌ Notification templates
- ❌ Dashboard widgets (customizable)
- ❌ Analytics/reporting section
- ❌ Performance metrics (tasks completed/deadline hit rate)

---

### 7. DEPARTMENT & ROLE MANAGEMENT (Quản Lý Phòng Ban & Vai Trò)

#### ✅ Triển Khai

**Models**
- ✅ `User` model
  - Fields: name, email, password (hashed), role, department_id, api_code, email_verified_at, remember_token
  - Roles: boss, manager, employee
  - Methods: isBoss(), isManager(), isEmployee() (implicit from role field)
  - Relationships: department(), tasks(), createdTasks(), approvals()
  
- ✅ `Department` model
  - Fields: name, employee_invite_code, manager_invite_code
  - Relationships: users()

**Smart Invite System**
- ✅ Registration uses invite codes to auto-assign roles & departments
  - `BOSS-GLOBAL-000` → Boss role
  - Department manager_invite_code → Manager role
  - Department employee_invite_code → Employee role
  - Invalid code → 422 error

**Authorization Patterns**
- ✅ Boss: Full access to all resources
- ✅ Manager: Access to their department + own resources
- ✅ Employee: Access to own assigned/created resources only

#### ⚠️ Phần Mocked/Incomplete

- ⚠️ No user profile CRUD endpoints
- ⚠️ No role management UI (hardcoded in registration)
- ⚠️ No permission matrix definition
- ⚠️ Methods like isBoss(), isManager(), isEmployee() không implemented (assume role field checking)

#### ❌ Thiếu

- ❌ User profile update endpoint
- ❌ User deactivation/soft delete
- ❌ Admin panel untuk manage users
- ❌ Role template definitions
- ❌ Custom role creation
- ❌ Permission inheritance
- ❌ API key management UI
- ❌ Two-factor authentication

---

## 🎨 Frontend Status

### ✅ Triển Khai

- ✅ **Vite + Tailwind CSS 4.0** config hoàn chỉnh
  - Build pipeline ready
  - Font import (Instrument Sans)
  - Hot reload configured
- ✅ **Design System** (Inline in welcome.blade.php)
  - Color variables (Tolaria Design System)
  - Dark theme with gold accents
  - CSS custom properties defined
  - Card system, input styles started
- ✅ **HTML Structure** skeleton
  - Meta tags, fonts, FA icons
  - Root div #app
  - Inline CSS (40+ lines)

### ⚠️ Phần Mocked/Incomplete

- ⚠️ **Vue.js SPA application**: Skeleton only
  - `resources/js/app.js` rỗng (chỉ dòng comment)
  - No Vue components
  - No routing
  - No state management
  - No API client setup
  
- ⚠️ **CSS incomplete**: 
  - `app.css` rỗng
  - Only inline styles in HTML
  - Tailwind directives needed

### ❌ Thiếu

- ❌ Vue.js application shell + Router
- ❌ Authentication pages (login/register)
- ❌ Task management UI (list/create/edit)
- ❌ Approval workflow UI
- ❌ Dashboard/analytics UI
- ❌ Activity calendar UI
- ❌ User profile/settings UI
- ❌ Responsive layout (mobile, tablet)
- ❌ Dark/Light theme toggle
- ❌ Accessibility (a11y) features
- ❌ Error boundaries
- ❌ Loading states
- ❌ Toast notifications
- ❌ Modals/dialogs
- ❌ Data visualization (charts)

---

## 🧪 Testing Status

### ✅ Triển Khai

- ✅ **PHPUnit configured** (phpunit.xml present)
- ✅ **Test directories** created (tests/Feature, tests/Unit)
- ✅ **Example test files** (ExampleTest.php × 2)

### ❌ Thiếu

- ❌ **0 actual tests implemented**
- ❌ API endpoint tests
- ❌ Model tests
- ❌ Service tests (JwtService)
- ❌ Middleware tests
- ❌ Feature tests (auth flow, task creation)
- ❌ Integration tests
- ❌ Frontend component tests

---

## 📊 Mức Độ Hoàn Thiện Từng Module

| Module | Hoàn Thiện | Ghi Chú |
|--------|-----------|--------|
| **Backend API** | 75% | Core endpoints done, some validations missing |
| **Authentication** | 85% | JWT works, missing password reset + email verify |
| **Task Management** | 70% | CRUD done, missing search/filters/history |
| **Approvals** | 75% | Workflow done, missing multi-level + SLA |
| **Activities** | 60% | CRUD done, no auth + conflict detection |
| **AI/MCP Integration** | 20% | 100% mocked, no real AI integration |
| **Dashboard** | 50% | Stats + notifications working, no persistence |
| **User/Dept Management** | 50% | Models ready, no CRUD endpoints |
| **Frontend** | 5% | Skeleton only, no Vue app |
| **Database** | 95% | Migrations ready, seeders empty |
| **Tests** | 0% | No tests implemented |
| **Documentation** | 40% | This file, missing API docs |

---

## 🚨 Critical Issues & Priorities

### 🔴 CRITICAL (Phải fix ngay)

1. **JWT Secret hardcoded** → Move to `.env` file
2. **No CORS configuration** → Frontend can't call backend
3. **No password reset** → User locked out if forgot
4. **No async job processing** → AI simulate runs sync (blocks requests)

### 🟠 HIGH (Phải fix soon)

1. **Frontend completely empty** → No UI at all
2. **No email notifications** → Users don't know when approved
3. **No API documentation** → How frontend devs call endpoints?
4. **No rate limiting** → DOS attacks possible
5. **No error logging** → Can't debug production issues

### 🟡 MEDIUM (Nên fix)

1. **AI integration fake** → Marketing claim vs reality
2. **No search/filters** → UX pain for large datasets
3. **No task history** → Can't audit changes
4. **Timezone handling** → Currently UTC only
5. **No tests** → Quality concerns

### 🟢 LOW (Nice to have)

1. **Subtasks** → Nice feature but not critical
2. **Task time tracking** → For timesheet integration
3. **Email digest** → Can be done later
4. **Mobile app** → Can use responsive web for now

---

## 🛣️ Roadmap & Next Steps

### Phase 1: Foundation (Week 1-2)
- [ ] Fix JWT secret to `.env`
- [ ] Setup CORS for frontend
- [ ] Create basic API documentation
- [ ] Implement password reset
- [ ] Database seeder with demo data

### Phase 2: Frontend (Week 3-4)
- [ ] Vue.js app shell + routing
- [ ] Auth pages (login/register)
- [ ] Task management UI
- [ ] Component library

### Phase 3: Polish (Week 5-6)
- [ ] Unit + integration tests
- [ ] Email notifications
- [ ] Search/filter features
- [ ] Error handling + logging

### Phase 4: Advanced (Week 7+)
- [ ] Real AI integration (LLM API)
- [ ] Analytics/reports
- [ ] Mobile responsiveness
- [ ] Performance optimization

---

## 🔗 API Endpoints Summary

### Authentication
- `POST /api/login` - ✅ Login
- `POST /api/register` - ✅ Register with invite code
- `GET /api/me` - ✅ Current user (requires auth)

### Tasks
- `GET /api/tasks` - ✅ List tasks (role-based)
- `POST /api/tasks` - ✅ Create task
- `PUT /api/tasks/{id}/status` - ✅ Update task status (with approval workflow)

### Approvals
- `GET /api/approvals` - ✅ List approvals
- `POST /api/approvals` - ✅ Create approval request
- `POST /api/approvals/{id}/action` - ✅ Approve/Reject

### Activities
- `GET /api/activities` - ✅ List activities
- `POST /api/activities` - ✅ Create activity
- `PUT /api/activities/{id}` - ✅ Update activity
- `DELETE /api/activities/{id}` - ✅ Delete activity

### Dashboard
- `GET /api/stats` - ✅ Stats + assignable users
- `GET /api/notifications` - ✅ Recent notifications

### AI & MCP
- `GET /api/ai-memory` - ✅ Get memories
- `POST /api/ai-memory` - ✅ Save memory
- `DELETE /api/ai-memory/{id}` - ✅ Delete memory
- `GET /api/ai-logs` - ✅ Get MCP logs
- `POST /api/ai-simulate` - ⚠️ Trigger dummy AI workflow

---

## 📚 Database Schema Overview

### users
```
id, name, email, password, role, department_id, api_code, email_verified_at, remember_token, timestamps
Indexes: email (unique)
```

### tasks
```
id, title, description, status, priority, assignee_id, creator_id, due_date, metadata (JSON), timestamps
Foreign Keys: assignee_id → users.id, creator_id → users.id
```

### approvals
```
id, title, description, status, requester_id, approver_id, type, related_id, metadata (JSON), timestamps
Foreign Keys: requester_id → users.id, approver_id → users.id
```

### activities
```
id, title, description, type, status, start_time, end_time, location, participants (JSON), metadata (JSON), timestamps
```

### departments
```
id, name, employee_invite_code, manager_invite_code, timestamps
```

### ai_memories
```
id, user_id, key, value, context_type, timestamps
Foreign Key: user_id → users.id (nullable)
```

### mcp_logs
```
id, user_id, action, details (JSON), status, timestamps
Foreign Key: user_id → users.id
```

### cache, jobs (Laravel default)
```
key-value storage and background job queue
```

---

## 🔐 Security Considerations

### ✅ Implemented
- Password hashing (bcrypt)
- JWT signature validation
- Role-based authorization checks
- SQL injection prevention (Eloquent ORM)

### ❌ Missing
- ❌ Rate limiting (brute force attacks)
- ❌ CSRF token (though API uses JWT so less critical)
- ❌ Input sanitization (rely on validation)
- ❌ SQL query logging (for audit)
- ❌ HTTPS enforcement
- ❌ API key rotation
- ❌ Sensitive field encryption
- ❌ Audit trail (who changed what, when)

---

## 🚀 Deployment Notes

### Docker Setup
- PHP 8.4-FPM image configured
- Nginx reverse proxy (nginx/default.conf)
- Entrypoint script available

### Environment Variables (Missing `.env.example`)
```env
APP_NAME=PentaTodo
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:... # Generate with: php artisan key:generate
APP_URL=https://pentatodo.com

DB_CONNECTION=mysql
DB_HOST=mysql-service
DB_PORT=3306
DB_DATABASE=pentatodo
DB_USERNAME=root
DB_PASSWORD=secret

JWT_SECRET=your_secret_key_here  # MOVE FROM HARDCODE
JWT_EXPIRY=86400

MAIL_DRIVER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=...
MAIL_PASSWORD=...

QUEUE_CONNECTION=database
```

### Setup Commands
```bash
composer install
php artisan migrate
php artisan db:seed  # Need to implement seeders
npm install
npm run build
```

---

## 📝 Summary

**PentaTodo** là một hệ thống **Backend-heavy, Frontend-light** với:
- ✅ Solid backend API foundation (75% done)
- ⚠️ Frontend hoàn toàn empty (5% done)
- ⚠️ AI integration là 100% mock/placeholder
- ❌ Thực tế hoàn thiện tổng thể chỉ ~45%

**Để production-ready cần:**
1. Implement full Vue.js frontend
2. Add test coverage
3. Integrate real AI/LLM APIs
4. Fix security issues
5. Setup monitoring/logging
6. Performance optimization

---

*Document generated: 2026-06-19*
*PentaTodo v1.0-alpha*
