<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function view(User $user, Task $task): bool
    {
        return $user->role === 'manager' || $task->assigned_user_id === $user->id;
    }

    public function update(User $user, Task $task): bool
    {
        if ($user->role === 'manager') return true;
        return $task->assigned_user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->role === 'manager';
    }
}
