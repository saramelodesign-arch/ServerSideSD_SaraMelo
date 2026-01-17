@extends('layouts.main_layout')

@section('content')

<h4>Detalhes da Task</h4>

<form method="POST" action="{{ route('tasks.update') }}">
    @csrf
    @method('PUT')

    <input type="hidden" name="id" value="{{ $task->id }}">

    {{-- Nome --}}
    <div class="mb-3">
        <label class="form-label">Nome</label>
        <input
            name="name"
            value="{{ $task->name }}"
            type="text"
            class="form-control"
            {{ auth()->user()->user_type != 1 ? 'disabled' : '' }}
        >
    </div>

    {{-- Descrição --}}
    <div class="mb-3">
        <label class="form-label">Descrição</label>
        <textarea
            name="description"
            class="form-control"
            {{ auth()->user()->user_type != 1 ? 'disabled' : '' }}
        >{{ $task->description }}</textarea>
    </div>

    {{-- Utilizador --}}
    <div class="mb-3">
        <label class="form-label">Utilizador</label>
        <select
            name="user_id"
            class="form-control"
            {{ auth()->user()->user_type != 1 ? 'disabled' : '' }}
        >
            @foreach ($users as $user)
                <option value="{{ $user->id }}"
                    {{ $task->user_id == $user->id ? 'selected' : '' }}>
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Botão só para administrador --}}
    @if (auth()->user()->user_type == 1)
        <button type="submit" class="btn btn-primary">
            Atualizar Task
        </button>
    @endif

</form>

@endsection
