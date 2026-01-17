<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    /**
     * Abre o formulário para adicionar um novo utilizador
     */
    public function addUser()
    {
        return view('users.add_user');
    }

    /**
     * Guarda o utilizador na base de dados
     */
    public function storeUser(Request $request)
    {
        // validação básica
        $request->validate([
            'name' => 'required|string|max:50',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8',
            'photo' => 'nullable|image|max:2048',
        ]);

        $photoName = null;

        if ($request->hasFile('photo')) {
            $photoName = time() . '_' . $request->photo->getClientOriginalName();
            $request->photo->move(public_path('photos'), $photoName);
        }


        // inserir utilizador na base de dados
        User::insert([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'user_type' => $request->user_type,
        ]);

        return redirect()
            ->route('users.all')
            ->with('message', 'Utilizador inserido com sucesso!');
    }

    /**
     * Lista todos os utilizadores
     */
    public function allUsers()
    {
        // informação extra
        $cesaeInfo = [
            'email' => 'cesae@gmail.com',
            'address' => 'rua do cesae'
        ];

        // array estático para exemplo
        $students = [
            ['name' => 'Rafael', 'email' => 'rafael@gmail.com'],
            ['name' => 'Mafalda', 'email' => 'mafalda@gmail.com'],
            ['name' => 'Luís', 'email' => 'luis@gmail.com'],
            ['name' => 'Leandro', 'email' => 'leandro@gmail.com'],
        ];

        // users reais da base de dados
        $users = User::get();

        return view('users.all_users', compact('cesaeInfo', 'students', 'users'));
    }

    /**
     * Abre a ficha de um utilizador específico
     */
    public function viewUser($id)
    {
        $user = DB::table('users')
            ->where('id', $id)
            ->first();

        return view('users.view_user', compact('user'));
    }

    /**
     * Atualiza os dados do utilizador
     */
    public function updateUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50',
            'photo' => 'nullable|image|max:2048',
        ]);


        $photo = null;

        if ($request->hasFile('photo')) {
            $photo = Storage::putFile('userPhotos', $request->photo);
        }

        $photoName = $request->old_photo ?? null;

        if ($request->hasFile('photo')) {
            $photoName = time() . '_' . $request->photo->getClientOriginalName();
            $request->photo->move(public_path('photos'), $photoName);
        }


        DB::table('users')
            ->where('id', $request->id)
            ->update([
                'name' => $request->name,
                'address' => $request->address,
                'nif' => $request->nif,
                'user_type' => $request->user_type,
                'photo' => $photoName,
            ]);


        return redirect()
            ->route('users.all')
            ->with('message', 'User atualizado com sucesso');
    }

    /**
     * Apaga um utilizador e as tasks associadas
     */
    public function deleteUser($id)
    {
        // apagar tasks do user
        DB::table('tasks')
            ->where('user_id', $id)
            ->delete();

        // apagar user
        DB::table('users')
            ->where('id', $id)
            ->delete();

        return back()->with('message', 'User apagado com sucesso');
    }
}
