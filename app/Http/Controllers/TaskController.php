<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    // lista todas as tasks
    public function allTasks()
    {
        $tasks = DB::table('tasks')
            ->join('users', 'users.id', '=', 'tasks.user_id')
            ->select('tasks.*', 'users.name as usname')
            ->get();

        return view('tasks.all_tasks', compact('tasks'));
    }

    // abre o formulário para adicionar task
    public function addTask()
    {
        $users = DB::table('users')->get();

        return view('tasks.add_task', compact('users'));
    }

    // guarda a task na base de dados
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'user_id' => 'required'
        ]);

        DB::table('tasks')->insert([
            'name' => $request->name,
            'description' => $request->description,
            'user_id' => $request->user_id,
            'status' => 0, // 0 = pendente
            'created_at' => now(),
            'updated_at' => now(),
        ]);


        return redirect()->route('tasks.all')
            ->with('message', 'Task inserida com sucesso');
    }

    // abre uma task específica (view / editar)
    public function viewTask($id)
    {
        $task = DB::table('tasks')
            ->where('id', $id)
            ->first();

        $users = DB::table('users')->get();

        return view('tasks.view_task', compact('task', 'users'));
    }

    // atualiza a task
    public function updateTask(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'user_id' => 'required'
        ]);

        DB::table('tasks')
            ->where('id', $request->id)
            ->update([
                'name' => $request->name,
                'description' => $request->description,
                'user_id' => $request->user_id,
                'updated_at' => now(),
            ]);

        return redirect()->route('tasks.all')
            ->with('message', 'Task atualizada com sucesso');
    }

    // apaga a task
    public function deleteTask($id)
    {
        DB::table('tasks')
            ->where('id', $id)
            ->delete();

        return redirect()->route('tasks.all')
            ->with('message', 'Task apagada com sucesso');
    }
}
