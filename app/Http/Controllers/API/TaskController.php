<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\PutTaskRequest;
use App\Http\Requests\TaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TaskController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $user = Auth::user();
        $tasks = $user->tasks()
            ->select('id', 'title', 'description','is_completed')
            ->paginate(10);

        return TaskResource::collection($tasks)->additional([
            'status' => Response::HTTP_OK,
            'message' => 'タスク一覧の取得に成功',
        ]);
    }

    public function show($id)
    {
        $user = Auth::user();
        $task = $user->tasks()->findOrFail($id);

        return (new TaskResource($task))->additional([
            'status' => Response::HTTP_OK,
            'message' => 'タスクの詳細取得に成功',
        ]);
    }

    public function store(TaskRequest $request)
    {
        $task = $request->user()->tasks()->create($request->validated());

        return (new TaskResource($task))->additional([
            'status' => Response::HTTP_CREATED,
            'message' => 'タスクの作成に成功',
        ]);
    }

    public function update(PutTaskRequest $request, string $id)
    {
        $task = Task::findOrFail($id);

        $this->authorize('update', $task);

        $task->update($request->validated());

        return (new TaskResource($task))->additional([
            'status' => Response::HTTP_OK,
            'message' => 'タスクの更新に成功',
        ]);
    }

    public function destroy(string $id)
    {
        $task = Task::findOrFail($id);
        $this->authorize('delete', $task);

        $task->delete();

        return response()->json([
            'status' => Response::HTTP_OK,
            'message' => 'タスクを削除しました',
        ]);
    }
}
