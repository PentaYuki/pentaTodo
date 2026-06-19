<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'department_id', 'api_code'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'assignee_id');
    }

    public function createdTasks()
    {
        return $this->hasMany(Task::class, 'creator_id');
    }

    public function approvals()
    {
        return $this->hasMany(Approval::class, 'requester_id');
    }

    public function assignedApprovals()
    {
        return $this->hasMany(Approval::class, 'approver_id');
    }

    public function aiMemories()
    {
        return $this->hasMany(AiMemory::class);
    }

    public function mcpLogs()
    {
        return $this->hasMany(McpLog::class);
    }

    // Role checks
    public function isBoss(): bool
    {
        return $this->role === 'boss';
    }

    public function isManager(): bool
    {
        return $this->role === 'manager';
    }

    public function isEmployee(): bool
    {
        return $this->role === 'employee';
    }

    // Check if this user is manager of another user
    public function isManagerOf(User $user): bool
    {
        if ($this->isBoss()) {
            return true; // Boss manages everyone
        }
        if ($this->isManager() && $user->isEmployee() && $this->department_id === $user->department_id) {
            return true; // Manager of the same department
        }
        return false;
    }
}
