<?php

namespace App\Services;

use App\DTOs\TaskData;
use App\Models\Task;
use App\Repositories\TaskRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class TaskService
{
    public function __construct(private TaskRepository $repo) {}

    public function list(array $filters)
    {
        $user = Auth::user();
        if ($user->role !== 'manager') {
            $filters['assigned_user_id'] = $user->id;
        }
        return $this->repo->filter($filters);
    }

    public function create(TaskData $data): Task
    {
        $payload = $data->toArray();
        $payload['created_by'] = Auth::id();
        return $this->repo->create($payload);
    }

    public function update(Task $task, TaskData $data): Task
    {
        $payload = $data->toArray();

        if (isset($payload['status']) && $payload['status'] === 'completed') {
            foreach ($task->dependencies as $dep) {
                if ($dep->status !== 'completed') {
                    throw ValidationException::withMessages([
                        'status' => 'Cannot complete task until all dependencies are completed.'
                    ]);
                }
            }
        }

        $user = Auth::user();
        if ($user->role !== 'manager') {
            $payload = array_intersect_key($payload, array_flip(['status']));
        }

        return $this->repo->update($task, $payload);
    }

    public function addDependency(Task $task, Task $dependsOn): Task
    {
        if ($task->id === $dependsOn->id) {
            throw ValidationException::withMessages(['dependency' => 'Task cannot depend on itself.']);
        }
        if ($dependsOn->dependencies->contains($task->id)) {
            throw ValidationException::withMessages(['dependency' => 'Cyclic dependency detected.']);
        }

        $task->dependencies()->syncWithoutDetaching([$dependsOn->id]);
        return $task->load('dependencies');
    }

    public function removeDependency(Task $task, Task $dependsOn): Task
    {
        $task->dependencies()->detach($dependsOn->id);
        return $task->load('dependencies');
    }
}
