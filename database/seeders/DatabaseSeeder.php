<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;
use App\Models\User;
use App\Models\Task;
use App\Models\Approval;
use App\Models\Activity;
use App\Models\AiMemory;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Departments
        $mkt = Department::create([
            'name' => 'Marketing',
            'employee_invite_code' => 'MKT-EMP-999',
            'manager_invite_code' => 'MKT-MGR-888',
        ]);

        $it = Department::create([
            'name' => 'IT Department',
            'employee_invite_code' => 'IT-EMP-123',
            'manager_invite_code' => 'IT-MGR-123',
        ]);

        $sales = Department::create([
            'name' => 'Kinh doanh',
            'employee_invite_code' => 'SALES-EMP-777',
            'manager_invite_code' => 'SALES-MGR-777',
        ]);

        $finance = Department::create([
            'name' => 'Kế toán',
            'employee_invite_code' => 'FIN-EMP-456',
            'manager_invite_code' => 'FIN-MGR-456',
        ]);

        $hr = Department::create([
            'name' => 'Nhân sự',
            'employee_invite_code' => 'HR-EMP-321',
            'manager_invite_code' => 'HR-MGR-321',
        ]);

        $admin = Department::create([
            'name' => 'Hành chính',
            'employee_invite_code' => 'ADMIN-EMP-654',
            'manager_invite_code' => 'ADMIN-MGR-654',
        ]);

        // 2. Seed Users
        $password = Hash::make('password');

        $boss = User::create([
            'name' => 'CEO Boss',
            'email' => 'ceo@penta.com',
            'password' => $password,
            'role' => 'boss',
            'department_id' => null,
            'api_code' => 'penta_ceo_api_key_12345',
        ]);

        $itManager = User::create([
            'name' => 'Manager IT',
            'email' => 'it_mgr@penta.com',
            'password' => $password,
            'role' => 'manager',
            'department_id' => $it->id,
            'api_code' => 'penta_it_mgr_api_key_54321',
        ]);

        $itEmployee = User::create([
            'name' => 'Employee IT',
            'email' => 'it_emp@penta.com',
            'password' => $password,
            'role' => 'employee',
            'department_id' => $it->id,
            'api_code' => 'penta_it_emp_api_key_99999',
        ]);

        $mktManager = User::create([
            'name' => 'Manager Marketing',
            'email' => 'mkt_mgr@penta.com',
            'password' => $password,
            'role' => 'manager',
            'department_id' => $mkt->id,
            'api_code' => 'penta_mkt_mgr_api_key_88888',
        ]);

        $mktEmployee = User::create([
            'name' => 'Employee Marketing',
            'email' => 'mkt_emp@penta.com',
            'password' => $password,
            'role' => 'employee',
            'department_id' => $mkt->id,
            'api_code' => 'penta_mkt_emp_api_key_77777',
        ]);

        // 3. Seed Tasks
        // Standard pending task
        Task::create([
            'title' => 'Triển khai bảo mật JWT',
            'description' => 'Viết JwtService và AuthMiddleware kiểm thử bảo mật',
            'status' => 'pending',
            'priority' => 'high',
            'assignee_id' => $itEmployee->id,
            'creator_id' => $itManager->id,
            'due_date' => Carbon::now()->addDays(3),
        ]);

        // In progress task
        Task::create([
            'title' => 'Thiết kế Mockup UI Dashboard',
            'description' => 'Tạo giao diện Glassmorphism và thanh Spotlight tối giản',
            'status' => 'in_progress',
            'priority' => 'medium',
            'assignee_id' => $itEmployee->id,
            'creator_id' => $itManager->id,
            'due_date' => Carbon::now()->addDays(1),
        ]);

        // Overdue task (Red visual cues test)
        Task::create([
            'title' => 'Sửa lỗi kết nối Database Docker',
            'description' => 'Docker daemon gặp lỗi không khởi động được, chuyển sang SQLite tạm thời',
            'status' => 'overdue',
            'priority' => 'high',
            'assignee_id' => $itEmployee->id,
            'creator_id' => $boss->id,
            'due_date' => Carbon::now()->subDays(2),
        ]);

        // Completed task
        Task::create([
            'title' => 'Tạo cấu trúc dự án Laravel',
            'description' => 'Cài đặt và thiết lập framework ban đầu',
            'status' => 'completed',
            'priority' => 'low',
            'assignee_id' => $itManager->id,
            'creator_id' => $boss->id,
            'due_date' => Carbon::now()->subDays(5),
        ]);

        // Marketing pending task
        Task::create([
            'title' => 'Lên bài PR PentaTodo',
            'description' => 'Soạn thảo thông cáo báo chí giới thiệu hệ thống tích hợp AI Agent',
            'status' => 'pending',
            'priority' => 'high',
            'assignee_id' => $mktEmployee->id,
            'creator_id' => $mktManager->id,
            'due_date' => Carbon::now()->addDays(5),
        ]);

        // 4. Seed Approvals
        Approval::create([
            'title' => 'Duyệt hoàn thành: Tạo cấu trúc dự án Laravel',
            'description' => "Manager IT đã hoàn thành và gửi yêu cầu phê duyệt.",
            'status' => 'approved',
            'requester_id' => $itManager->id,
            'approver_id' => $boss->id,
            'type' => 'task_completion',
            'related_id' => 4, // ID of the completed task
            'metadata' => ['original_status' => 'in_progress'],
        ]);

        // 5. Seed Activities
        Activity::create([
            'title' => 'Họp rà soát tiến độ tuần',
            'description' => 'Toàn bộ manager các phòng ban báo cáo công việc',
            'type' => 'meeting',
            'status' => 'scheduled',
            'start_time' => Carbon::now()->addHours(2),
            'end_time' => Carbon::now()->addHours(3),
            'location' => 'Phòng Họp Lớn / Zoom',
            'participants' => ['Manager IT', 'Manager Marketing', 'CEO Boss'],
        ]);

        Activity::create([
            'title' => 'Gặp gỡ Quỹ Đầu Tư',
            'description' => 'Demo PentaTodo và trình bày kế hoạch tích hợp MCP AI',
            'type' => 'partner_visit',
            'status' => 'scheduled',
            'start_time' => Carbon::now()->addDays(1)->setHour(10)->setMinute(0),
            'end_time' => Carbon::now()->addDays(1)->setHour(12)->setMinute(0),
            'location' => 'Văn phòng Quỹ / Starbuck',
            'participants' => ['CEO Boss'],
        ]);

        // 6. Seed AI Memory
        AiMemory::create([
            'user_id' => $boss->id,
            'key' => 'preferred_ai_mode',
            'value' => 'verbose_logs',
            'context_type' => 'preference',
        ]);
        
        AiMemory::create([
            'user_id' => null, // Global
            'key' => 'system_integration_profile',
            'value' => 'SQLite Driver Enabled, Local Mode active',
            'context_type' => 'agent_state',
        ]);
    }
}
