<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Approval;
use App\Models\Activity;
use App\Models\User;
use App\Models\Department;
use App\Models\AiMemory;
use App\Models\McpLog;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Get statistics and options for the authenticated user's workspace.
     */
    public function stats()
    {
        $user = auth()->user();
        
        // Base counts
        $tasksQuery = Task::query();
        $approvalsQuery = Approval::query();

        if ($user->isBoss()) {
            $tasksCount = [
                'pending' => $tasksQuery->clone()->where('status', 'pending')->count(),
                'in_progress' => $tasksQuery->clone()->where('status', 'in_progress')->count(),
                'completed' => $tasksQuery->clone()->where('status', 'completed')->count(),
                'overdue' => $tasksQuery->clone()->where('status', 'overdue')->count(),
            ];
            $pendingApprovals = $approvalsQuery->where('status', 'pending')->count();
            $totalEmployees = User::where('role', '!=', 'boss')->count();
        } elseif ($user->isManager()) {
            $deptUserIds = User::where('department_id', $user->department_id)->pluck('id');
            $tasksCount = [
                'pending' => $tasksQuery->clone()->whereIn('assignee_id', $deptUserIds)->where('status', 'pending')->count(),
                'in_progress' => $tasksQuery->clone()->whereIn('assignee_id', $deptUserIds)->where('status', 'in_progress')->count(),
                'completed' => $tasksQuery->clone()->whereIn('assignee_id', $deptUserIds)->where('status', 'completed')->count(),
                'overdue' => $tasksQuery->clone()->whereIn('assignee_id', $deptUserIds)->where('status', 'overdue')->count(),
            ];
            $pendingApprovals = $approvalsQuery->where('approver_id', $user->id)->where('status', 'pending')->count();
            $totalEmployees = User::where('department_id', $user->department_id)->where('role', 'employee')->count();
        } else {
            $tasksCount = [
                'pending' => $tasksQuery->clone()->where('assignee_id', $user->id)->where('status', 'pending')->count(),
                'in_progress' => $tasksQuery->clone()->where('assignee_id', $user->id)->where('status', 'in_progress')->count(),
                'completed' => $tasksQuery->clone()->where('assignee_id', $user->id)->where('status', 'completed')->count(),
                'overdue' => $tasksQuery->clone()->where('assignee_id', $user->id)->where('status', 'overdue')->count(),
            ];
            $pendingApprovals = $approvalsQuery->where('requester_id', $user->id)->where('status', 'pending')->count();
            $totalEmployees = 0;
        }

        // Dropdown data: get users they can assign tasks to
        if ($user->isBoss()) {
            $assignableUsers = User::with('department')->where('role', '!=', 'boss')->get();
        } elseif ($user->isManager()) {
            $assignableUsers = User::with('department')->where('department_id', $user->department_id)->get();
        } else {
            $assignableUsers = collect([$user]);
        }

        // Recent activity feed
        $recentTasks = Task::latest()->take(5)->get();
        
        return response()->json([
            'tasks_count' => $tasksCount,
            'pending_approvals' => $pendingApprovals,
            'total_employees' => $totalEmployees,
            'assignable_users' => $assignableUsers,
            'department_info' => $user->department,
        ]);
    }

    /**
     * Get real-time notifications emulation feed.
     */
    public function notifications()
    {
        $user = auth()->user();
        $notifications = [];

        // Fetch recent tasks, approvals, meetings to formulate simple text notifications
        $recentTasks = Task::with('creator', 'assignee')->latest()->take(3)->get();
        foreach ($recentTasks as $task) {
            if ($user->isBoss() || 
                ($user->isManager() && ($task->assignee?->department_id === $user->department_id || $task->creator_id === $user->id)) ||
                ($user->isEmployee() && $task->assignee_id === $user->id)
            ) {
                $notifications[] = [
                    'id' => 'task_' . $task->id,
                    'text' => "Công việc mới: \"{$task->title}\" đã được giao cho " . ($task->assignee?->name ?? 'Không rõ'),
                    'time' => $task->created_at->diffForHumans(),
                    'type' => 'task',
                ];
            }
        }

        $recentApprovals = Approval::with('requester', 'approver')->latest()->take(3)->get();
        foreach ($recentApprovals as $app) {
            if ($user->isBoss() || $app->approver_id === $user->id || $app->requester_id === $user->id) {
                $statusText = $app->status === 'pending' ? 'đang chờ duyệt' : ($app->status === 'approved' ? 'đã duyệt' : 'bị từ chối');
                $notifications[] = [
                    'id' => 'approval_' . $app->id,
                    'text' => "Yêu cầu: \"{$app->title}\" từ {$app->requester->name} {$statusText}",
                    'time' => $app->created_at->diffForHumans(),
                    'type' => 'approval',
                ];
            }
        }

        // Sort by time (just keep original since database handles latest order, and tasks + approvals are interleaved)
        return response()->json(array_slice($notifications, 0, 5));
    }

    /**
     * Get AI memories
     */
    public function getAiMemory()
    {
        $user = auth()->user();
        $memories = AiMemory::where('user_id', $user->id)->orWhereNull('user_id')->latest()->get();
        return response()->json($memories);
    }

    /**
     * Save/Create an AI Memory
     */
    public function saveAiMemory(Request $request)
    {
        $request->validate([
            'key' => 'required|string|max:255',
            'value' => 'required|string',
            'context_type' => 'required|string|in:preference,conversation,agent_state'
        ]);

        $user = auth()->user();

        $memory = AiMemory::updateOrCreate(
            ['user_id' => $user->id, 'key' => $request->key],
            ['value' => $request->value, 'context_type' => $request->context_type]
        );

        return response()->json($memory);
    }

    /**
     * Delete an AI Memory
     */
    public function clearAiMemory($id)
    {
        $user = auth()->user();
        $memory = AiMemory::where('user_id', $user->id)->findOrFail($id);
        $memory->delete();

        return response()->json(['message' => 'Memory cleared']);
    }

    /**
     * Get AI actions / MCP logs
     */
    public function getAiLogs()
    {
        $user = auth()->user();
        
        if ($user->isBoss()) {
            $logs = McpLog::with('user')->latest()->take(20)->get();
        } else {
            $logs = McpLog::with('user')->where('user_id', $user->id)->latest()->take(20)->get();
        }

        return response()->json($logs);
    }

    /**
     * Simulate an AI Agent doing background operations.
     */
    public function simulateAiAgent(Request $request)
    {
        $user = auth()->user();

        // Let's create some dummy AI workflows:
        // 1. Scan overdue tasks and mark them
        $overdueCount = Task::where('status', '!=', 'completed')
            ->whereNotNull('due_date')
            ->where('due_date', '<', Carbon::now())
            ->where('status', '!=', 'overdue')
            ->count();

        if ($overdueCount > 0) {
            Task::where('status', '!=', 'completed')
                ->whereNotNull('due_date')
                ->where('due_date', '<', Carbon::now())
                ->update(['status' => 'overdue']);
        }

        // 2. Automate a task auto-approval or schedule checklist review
        // Create an MCP log representing the action
        $actions = [
            'scan_overdue_tasks' => "Đã quét và cập nhật {$overdueCount} công việc quá hạn.",
            'auto_approve_routine' => "Hệ thống tự động duyệt các yêu cầu hoàn thành công việc thường nhật có độ ưu tiên thấp.",
            'optimize_workload' => "Agent phân tích lịch biểu và đề xuất dời cuộc họp trùng lịch đối tác.",
        ];

        $randomKey = array_rand($actions);
        $logMessage = $actions[$randomKey];

        $log = McpLog::create([
            'user_id' => $user->id,
            'action' => $randomKey,
            'details' => [
                'execution_time' => microtime(true),
                'summary' => $logMessage,
                'target_database' => env('DB_CONNECTION'),
                'scanned_overdue_count' => $overdueCount
            ],
            'status' => 'success'
        ]);

        // Save a memory entry indicating AI preferences or state
        AiMemory::updateOrCreate(
            ['user_id' => $user->id, 'key' => 'last_ai_agent_check'],
            ['value' => Carbon::now()->toIso8601String(), 'context_type' => 'agent_state']
        );

        return response()->json([
            'message' => 'AI Agent đã hoàn thành quy trình tự động hóa.',
            'log' => $log,
            'overdue_found' => $overdueCount
        ]);
    }
}
