<?php

namespace App\Http\Controllers\Api;

use App\DTOs\TaskData;
use App\Http\Controllers\Controller;
use App\Http\Requests\TaskStoreRequest;
use App\Http\Requests\TaskUpdateRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function __construct(private TaskService $service) {}

    public function index(Request $request)
    {
        $tasks = $this->service->list($request->only(['status','due_from','due_to','assigned_user_id']));
        return TaskResource::collection($tasks);
    }

    public function store(TaskStoreRequest $request)
    {
        $task = $this->service->create(TaskData::fromArray($request->validated()));
        return (new TaskResource($task))->response()->setStatusCode(201);
    }

    public function show(Task $task)
    {
        $this->authorize('view', $task);
        return new TaskResource($task->load('dependencies','assignedUser','creator'));
    }

    public function update(TaskUpdateRequest $request, Task $task)
    {
        $task = $this->service->update($task, TaskData::fromArray($request->validated()));
        return new TaskResource($task->load('dependencies','assignedUser','creator'));
    }

    public function addDependency(Request $request, Task $task)
    {
        $this->authorize('update', $task);
        $data = $request->validate(['depends_on_id' => 'required|integer|exists:tasks,id']);
        $dependsOn = Task::findOrFail($data['depends_on_id']);
        $task = $this->service->addDependency($task, $dependsOn);
        return new TaskResource($task);
    }

    public function removeDependency(Task $task, Task $dependsOn)
    {
        $this->authorize('update', $task);
        $task = $this->service->removeDependency($task, $dependsOn);
        return response()->json(['message' => 'Dependency removed', 'task' => new TaskResource($task)]);
    }
}
