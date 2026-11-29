<?php

namespace App\Http\Controllers;

use App\Events\TaskCreated;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::with(['project', 'author', 'assignee']);

        // Підтримка ?include=comments
        if ($request->has('include') && str_contains($request->include, 'comments')) {
            $query->with('comments.user');
        }

        $tasks = $query->paginate(10);

        return TaskResource::collection($tasks);
    }

    public function store(StoreTaskRequest $request)
    {
        $task = Task::create($request->validated());

        TaskCreated::dispatch($task);

        return new TaskResource($task->load(['project', 'author', 'assignee']));
    }

    public function show(Request $request, Task $task)
    {
        $relations = ['project', 'author', 'assignee'];

        if ($request->has('include') && str_contains($request->include, 'comments')) {
            $relations[] = 'comments.user';
        }

        $task->load($relations);

        return new TaskResource($task);
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $task->update($request->validated());

        return new TaskResource($task->load(['project', 'author', 'assignee']));
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return response()->json(null, 204);
    }
}