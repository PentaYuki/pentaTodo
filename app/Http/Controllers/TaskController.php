<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Approval;
use App\Models\User;
use Carbon\Carbon;

class TaskController extends Controller
{
    /**
     * Display a listing of tasks with role-based visibility.
     */
    public function index()
    {
        $user = auth()->user();
        
        // Auto-update task status to overdue if due_date is passed and it's not completed
        $this->checkAndSetOverdueTasks();

        $query = Task::with(['assignee', 'creator']);

        if ($user->isBoss()) {
            // Boss sees everything
            $tasks = $query->latest()->get();
        } elseif ($user->isManager()) {
            // Manager sees tasks in their department + tasks they created/are assigned to
            $deptUserIds = User::where('department_id', $user->department_id)->pluck('id');
            $tasks = $query->whereIn('assignee_id', $deptUserIds)
                ->orWhere('creator_id', $user->id)
                ->orWhere('assignee_id', $user->id)
                ->latest()
                ->get();
        } else {
            // Employee sees only their own tasks (assigned or created)
            $tasks = $query->where('assignee_id', $user->id)
                ->orWhere('creator_id', $user->id)
                ->latest()
                ->get();
        }

        return response()->json($tasks);
    }

    /**
     * Store a newly created task.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assignee_id' => 'nullable|exists:users,id',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'nullable|date',
            'metadata' => 'nullable|array',
        ]);

        $user = auth()->user();

        // Enforce that managers can only assign tasks to users within their department or themselves
        if ($user->isManager() && $request->assignee_id) {
            $assignee = User::find($request->assignee_id);
            if ($assignee && $assignee->department_id !== $user->department_id && !$assignee->isBoss()) {
                return response()->json(['error' => 'You can only assign tasks to members of your department.'], 403);
            }
        }

        $task = Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
            'assignee_id' => $request->assignee_id,
            'creator_id' => $user->id,
            'due_date' => $request->due_date ? Carbon::parse($request->due_date) : null,
            'status' => 'pending',
            'metadata' => $request->metadata ?? [],
        ]);

        return response()->json($task, 201);
    }

    /**
     * Update task status (with automatic approval trigger for employees marking tasks as completed).
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,in_progress,completed,overdue',
        ]);

        $user = auth()->user();
        $task = Task::findOrFail($id);

        // Authorization checks
        if (!$user->isBoss() && $task->assignee_id !== $user->id && $task->creator_id !== $user->id) {
            if ($user->isManager()) {
                $assignee = User::find($task->assignee_id);
                if (!$assignee || $assignee->department_id !== $user->department_id) {
                    return response()->json(['error' => 'Unauthorized to modify this task.'], 403);
                }
            } else {
                return response()->json(['error' => 'Unauthorized to modify this task.'], 403);
            }
        }

        $newStatus = $request->status;

        // Smart completion workflow:
        // If an employee marks a task as 'completed', instead of immediate completion,
        // it creates a pending Approval request for their manager/boss and remains 'in_progress' or 'pending'
        // unless they are the creator or they are manager/boss.
        if ($newStatus === 'completed' && $user->isEmployee() && $task->creator_id !== $user->id) {
            
            // Check if approval request already exists for this task to avoid duplicates
            $existingApproval = Approval::where('type', 'task_completion')
                ->where('related_id', $task->id)
                ->where('status', 'pending')
                ->first();

            if ($existingApproval) {
                return response()->json([
                    'message' => 'Completion request has already been submitted and is pending approval.',
                    'task' => $task
                ], 200);
            }

            // Find approver (manager of same department, or boss if no manager exists)
            $approver = User::where('department_id', $user->department_id)
                ->where('role', 'manager')
                ->first();

            if (!$approver) {
                $approver = User::where('role', 'boss')->first();
            }

            Approval::create([
                'title' => 'Duyệt hoàn thành: ' . $task->title,
                'description' => "Nhân viên {$user->name} đã hoàn thành công việc và yêu cầu xác nhận.",
                'status' => 'pending',
                'requester_id' => $user->id,
                'approver_id' => $approver ? $approver->id : null,
                'type' => 'task_completion',
                'related_id' => $task->id,
                'metadata' => ['original_status' => $task->status]
            ]);

            return response()->json([
                'message' => 'Yêu cầu hoàn thành đã được gửi tới Quản lý phê duyệt.',
                'task' => $task
            ]);
        }

        $task->status = $newStatus;
        $task->save();

        return response()->json($task);
    }

    /**
     * Help method to auto-flag overdue tasks.
     */
    private function checkAndSetOverdueTasks()
    {
        Task::where('status', '!=', 'completed')
            ->whereNotNull('due_date')
            ->where('due_date', '<', Carbon::now())
            ->update(['status' => 'overdue']);
    }
}
