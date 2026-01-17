<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\GiftController;

// Rotas públicas


Route::get('/', function () {
    return redirect('/home');
});

Route::get('/home', function () {
    return view('utils.home');
})->name('home');

Route::get('/welcome', function () {
    return view('welcome');
})->name('utils.welcome');

Route::get('/hello', function () {
    return "<h1>Olá Mundo</h1>";
})->name('utils.hello');

Route::get('/turma/{name}', function ($name) {
    return "<h1>Turma: $name</h1>";
});

//Rotas acessíveis a utilizadores autenticados (ADMIN + USER)


Route::middleware('auth')->group(function () {

    // USERS (apenas leitura)
    Route::get('/allusers', [UserController::class, 'allUsers'])->name('users.all');
    Route::get('/viewuser/{id}', [UserController::class, 'viewUser'])->name('users.view');

    // TASKS (apenas leitura)
    Route::get('/alltasks', [TaskController::class, 'allTasks'])->name('tasks.all');
    Route::get('/viewtask/{id}', [TaskController::class, 'viewTask'])->name('tasks.view');
});

//Rotas exclusivas de ADMINISTRADOR


Route::middleware(['auth', 'admin'])->group(function () {

    // USERS (CRUD)
    Route::get('/adicionarusers', [UserController::class, 'addUser'])->name('users.add');
    Route::post('/store-user', [UserController::class, 'storeUser'])->name('users.store');
    Route::put('/updateUser', [UserController::class, 'updateUser'])->name('users.update');
    Route::get('/deleteuser/{id}', [UserController::class, 'deleteUser'])->name('users.delete');

    // TASKS (CRUD)
    Route::get('/addtask', [TaskController::class, 'addTask'])->name('tasks.add');
    Route::post('/addtask', [TaskController::class, 'store'])->name('tasks.store');
    Route::put('/updatetask', [TaskController::class, 'updateTask'])->name('tasks.update');
    Route::get('/deletetask/{id}', [TaskController::class, 'deleteTask'])->name('tasks.delete');

    // GIFTS
    Route::get('/allgifts', [GiftController::class, 'allGifts'])->name('gifts.all');
    Route::get('/viewgift/{id}', [GiftController::class, 'viewGift'])->name('gifts.view');
    Route::get('/deletegift/{id}', [GiftController::class, 'deleteGift'])->name('gifts.delete');

    // DASHBOARD
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

//Fallback
Route::fallback(function () {
    return view('utils.fallbackV');
});
