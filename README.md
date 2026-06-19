# 🏢 FID — Hệ Thống Quản Lý Công Việc & Phê Duyệt Tích Hợp AI

<p align="center">
  <img src="https://img.shields.io/badge/FID-PentaTodo-gold" alt="FID PentaTodo">
  <img src="https://img.shields.io/badge/PHP-8.3-777BB4" alt="PHP 8.3">
  <img src="https://img.shields.io/badge/Laravel-13.8-FF2D20" alt="Laravel 13.8">
  <img src="https://img.shields.io/badge/Vue.js-3.x-4FC08D" alt="Vue.js 3">
  <img src="https://img.shields.io/badge/Tailwind-4.0-06B6D4" alt="Tailwind CSS 4.0">
  <img src="https://img.shields.io/badge/Database-MySQL%20%7C%20SQLite-4479A1" alt="Database">
  <img src="https://img.shields.io/badge/Docker-Ready-2496ED" alt="Docker Ready">
  <img src="https://img.shields.io/badge/LLM%20AI-Integration-FF6F00" alt="LLM AI">
</p>

## 📋 Tổng Quan

**FID** là nền tảng quản lý công việc và quy trình phê duyệt doanh nghiệp, được xây dựng với kiến trúc **Backend-heavy** trên Laravel 13.8, tích hợp AI Agent và MCP (Model Context Protocol) để tự động hóa các tác vụ hành chính.

---

## 🏗️ Kiến Trúc Hệ Thống

### Công Nghệ Stack

| Tầng | Công Nghệ |
|------|-----------|
| **Backend** | Laravel 13.8, PHP 8.3 |
| **Frontend** | Vue.js 3 (qua Vite) + Tailwind CSS 4.0 |
| **Database** | SQLite (phát triển) / MySQL (production) |
| **Xác Thực** | JWT (Custom HS256 Implementation) |
| **AI/LLM** | OpenAI / Anthropic / Gemini Integration |
| **Container** | Docker (PHP 8.4-FPM + Nginx + MySQL) |

### Sơ Đồ Kiến Trúc

```
┌─────────────────────────────────────────────────────────────┐
│                   Frontend (Vue.js + Tailwind)               │
│               Giao diện SPA quản lý công việc               │
└────────────────────────┬────────────────────────────────────┘
                         │ REST API + JWT Auth
┌────────────────────────v────────────────────────────────────┐
│            Middleware: JWT Auth + Role-Based Access           │
│                                                             │
│  ┌──────────┐ ┌──────────┐ ┌──────────┐ ┌──────────┐       │
│  │  Auth    │ │  Tasks   │ │Approvals │ │Activities│       │
│  │Controller│ │Controller│ │Controller│ │Controller│       │
│  └──────────┘ └──────────┘ └──────────┘ └──────────┘       │
│                                                             │
│  ┌──────────┐ ┌──────────┐ ┌──────────┐ ┌──────────┐       │
│  │Dashboard │ │ AI/MCP   │ │  User/   │ │   Core   │       │
│  │Controller│ │Integration│ │  Dept    │ │Services  │       │
│  └──────────┘ └──────────┘ └──────────┘ └──────────┘       │
│                                                             │
│  ┌──────────────────────────────────────────────────┐       │
│  │               Database Layer (Eloquent ORM)       │       │
│  │   Users │ Tasks │ Approvals │ Activities │ ...   │       │
│  └──────────────────────────────────────────────────┘       │
└─────────────────────────────────────────────────────────────┘
```

### Module Kiến Trúc Mở Rộng

```
app/
├── Modules/          # Hỗ trợ mở rộng theo bộ phận
│   ├── Core/         # Module cốt lõi (hiện tại)
│   ├── Finance/      # Module Kế toán (tương lai)
│   ├── HR/           # Module Nhân sự (tương lai)
│   ├── Sales/        # Module Kinh doanh (tương lai)
│   ├── Marketing/    # Module Marketing (tương lai)
│   └── IT/           # Module IT (tương lai)
├── Http/Controllers/ # Core controllers
├── Models/           # Core models
└── Services/         # Core services
```

---

## 🛠️ API Endpoints

### Authentication
| Method | Endpoint | Mô Tả | Auth |
|--------|----------|-------|------|
| POST | `/api/login` | Đăng nhập | ❌ |
| POST | `/api/register` | Đăng ký với invite code | ❌ |
| GET | `/api/me` | Thông tin user hiện tại | ✅ JWT |

### Tasks
| Method | Endpoint | Mô Tả |
|--------|----------|-------|
| GET | `/api/tasks` | Danh sách tasks (role-based) |
| POST | `/api/tasks` | Tạo task mới |
| PUT | `/api/tasks/{id}/status` | Cập nhật trạng thái (kèm approval workflow) |

### Approvals
| Method | Endpoint | Mô Tả |
|--------|----------|-------|
| GET | `/api/approvals` | Danh sách yêu cầu phê duyệt |
| POST | `/api/approvals` | Tạo yêu cầu phê duyệt |
| POST | `/api/approvals/{id}/action` | Duyệt / Từ chối |

### Activities
| Method | Endpoint | Mô Tả |
|--------|----------|-------|
| GET | `/api/activities` | Danh sách hoạt động |
| POST | `/api/activities` | Tạo hoạt động |
| PUT | `/api/activities/{id}` | Cập nhật hoạt động |
| DELETE | `/api/activities/{id}` | Xóa hoạt động |

### Dashboard & AI
| Method | Endpoint | Mô Tả |
|--------|----------|-------|
| GET | `/api/stats` | Thống kê dashboard |
| GET | `/api/notifications` | Thông báo gần đây |
| GET | `/api/ai-memory` | Lấy AI memories |
| POST | `/api/ai-memory` | Lưu AI memory |
| POST | `/api/ai-simulate` | Kích hoạt AI Agent |

---

## 🔐 Vai Trò & Phân Quyền

| Vai Trò | Mô Tả | Quyền |
|---------|-------|-------|
| 👑 **Boss** | Quản trị cấp cao | Toàn quyền truy cập tất cả dữ liệu |
| 👔 **Manager** | Quản lý phòng ban | Quyền trên dữ liệu phòng ban của mình |
| 👷 **Employee** | Nhân viên | Chỉ xem được dữ liệu cá nhân |

> Invite Code đặc biệt: `BOSS-GLOBAL-000` — Đăng ký tài khoản Boss

---

## 🚀 Quick Start

### Yêu cầu
- PHP 8.3+
- Composer 2.x
- Node.js 20+
- Docker (option cho production)

### Development

```bash
# Clone & setup
git clone <repo-url> fid
cd fid

# Cài đặt dependencies
composer install
npm install

# Môi trường
copy .env.example .env
php artisan key:generate

# Database
php artisan migrate
php artisan db:seed

# Chạy dev server
php artisan serve          # Backend: localhost:8000
npm run dev                # Frontend: Vite hot reload
```

### Docker Production

```bash
docker-compose up -d
# Truy cập: http://localhost
```

---

## 📊 Hiện Trạng Phát Triển

| Module | Mức Độ | Ghi Chú |
|--------|--------|---------|
| **Backend API** | 🟢 75% | Core endpoints hoạt động |
| **Authentication** | 🟢 85% | JWT + Invite Code |
| **Task Management** | 🟢 70% | CRUD + Approval Workflow |
| **Approvals** | 🟢 75% | Workflow cơ bản |
| **Activities** | 🟡 60% | Thiếu authorization |
| **Dashboard** | 🟡 50% | Stats + Notifications |
| **AI Integration** | 🔴 20% | Đang phát triển |
| **Frontend** | 🔴 5% | Skeleton HTML |
| **Tests** | 🔴 0% | Chưa implement |

---

## 📈 Lộ Trình Phát Triển

### Giai đoạn 0 — Security Hotfix (Ngay lập tức)
- [ ] Di chuyển JWT secret vào `.env`
- [ ] Thêm CORS middleware
- [ ] Rate limiting

### Giai đoạn 1 — Nền tảng (1-2 ngày)
- [ ] Hoàn thiện Task CRUD (PUT, DELETE, Filter)
- [ ] Thêm pagination
- [ ] Authorization cho Activities
- [ ] Index database

### Giai đoạn 2 — Chất lượng (3-5 ngày)
- [ ] Unit tests + Feature tests
- [ ] Password reset + Email verification
- [ ] Soft delete

### Giai đoạn 3 — Mở rộng (1 tuần+)
- [ ] Module architecture
- [ ] Permission matrix
- [ ] Real AI integration (LLM API)
- [ ] Frontend Vue.js SPA

---

## 📚 Tài Liệu

| Tài Liệu | Mô Tả |
|----------|-------|
| [`ARCHITECTURE.md`](ARCHITECTURE.md) | Kiến trúc chi tiết hệ thống |
| [`docs/PENTA_ANALYSIS_REPORT.md`](docs/PENTA_ANALYSIS_REPORT.md) | Báo cáo phân tích toàn diện |

---

<p align="center">
  <strong>FID — Hệ Thống Quản Lý Doanh Nghiệp Thông Minh</strong><br>
  <em>Built with Laravel 13.8 · Vue.js 3 · Tailwind CSS 4.0</em>
</p>