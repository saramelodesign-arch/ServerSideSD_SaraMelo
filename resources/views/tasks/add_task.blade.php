@extends('layouts.main_layout')


@section('content')

@if (session('message'))
    <div class="alert alert-success">
        {{ session('message') }}
    </div>
@endif

<h2>Adicionar Nova Tarefa</h2>

<form method="POST" action="{{ route('tasks.store') }}">
    @csrf


    <div class="mb-3">
        <label class="form-label">Nome</label>
        <input name="name" type="text" class="form-control" required>
    </div>
    @error('name')
        <div class="alert alert-danger">Erro no nome da tarefa</div>
    @enderror


    <div class="mb-3">
        <label class="form-label">Descrição</label>
        <textarea name="description" class="form-control"></textarea>
    </div>


    <div class="mb-3">
        <label class="form-label">Utilizador</label>
        <select name="user_id" class="form-control" required>
            @foreach ($users as $user)
                <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
        </select>
    </div>
    @error('user_id')
        <div class="alert alert-danger">Erro no utilizador</div>
    @enderror

    <button type="submit" class="btn btn-primary">Adicionar Tarefa</button>
</form>

@endsection
