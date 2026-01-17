<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Resources\TaskResource;
use App\Models\Task;


class TaskAPIController extends Controller
{
    public function index()
    {
        return TaskResource::collection(Task::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'user_id' => 'required',
        ]);

        $task = Task::create($request->all());

        return new TaskResource($task);
    }

    public function show(Task $task)
    {
        return new TaskResource($task);
    }

    public function update(Request $request, Task $task)
    {
        $task->update($request->all());

        return response()->json('atualização bem sucedida');
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return response()->json('tarefa apagada com sucesso');
    }
}
