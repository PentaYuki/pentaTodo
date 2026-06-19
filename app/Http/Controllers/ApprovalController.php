<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Approval;
use App\Models\Task;
use App\Models\User;

class ApprovalController extends Controller
{
    /**
     * Display a list of approvals based on role access.
     */
    public function index()
    {
        $user = auth()->user();
        $query = Approval::with(['requester', 'approver']);

        if ($user->isBoss()) {
            $approvals = $query->latest()->get();
        } elseif ($user->isManager()) {
            $deptUserIds = User::where('department_id', $user->department_id)->pluck('id');
            $approvals = $query->where('approver_id', $user->id)
                ->orWhereIn('requester_id', $deptUserIds)
                ->latest()
                ->get();
        } else {
            $approvals = $query->where('requester_id', $user->id)
                ->latest()
                ->get();
        }

        return response()->json($approvals);
    }

    /**
     * Submit a new approval request manually.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|string',
            'related_id' => 'nullable|integer',
            'metadata' => 'nullable|array',
        ]);

        $user = auth()->user();

        // Auto-assign approver to department manager or boss
        $approverId = $request->approver_id;
        if (!$approverId) {
            $manager = User::where('department_id', $user->department_id)
                ->where('role', 'manager')
                ->first();
            $approverId = $manager ? $manager->id : User::where('role', 'boss')->first()->id ?? null;
        }

        $approval = Approval::create([
            'title' => $request->title,
            'description' => $request->description,
            'status' => 'pending',
            'requester_id' => $user->id,
            'approver_id' => $approverId,
            'type' => $request->type,
            'related_id' => $request->related_id,
            'metadata' => $request->metadata ?? [],
        ]);

        return response()->json($approval, 201);
    }

    /**
     * Process (Approve/Reject) an approval request.
     */
    public function action(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        $user = auth()->user();
        $approval = Approval::findOrFail($id);

        // Ensure current user is authorized to approve this request (must be the assigned approver, a boss, or manager in same department)
        if ($approval->approver_id !== $user->id && !$user->isBoss()) {
            return response()->json(['error' => 'You are not authorized to approve/reject this request.'], 403);
        }

        $approval->status = $request->status;
        $approval->save();

        // Workflow action triggers:
        // If approval is for a task completion, update the associated task's status
        if ($approval->type === 'task_completion' && $approval->related_id) {
            $task = Task::find($approval->related_id);
            if ($task) {
                if ($request->status === 'approved') {
                    $task->status = 'completed';
                } else {
                    // Revert to original or in_progress if rejected
                    $origStatus = $approval->metadata['original_status'] ?? 'in_progress';
                    $task->status = $origStatus;
                }
                $task->save();
            }
        }

        return response()->json([
            'message' => 'Yêu cầu phê duyệt đã được xử lý.',
            'approval' => $approval
        ]);
    }
}
