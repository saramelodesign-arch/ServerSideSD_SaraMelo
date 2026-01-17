@extends('layouts.main_layout')

@section('content')

<h5>Aqui vamos carregar todas as tasks vindas da Base de Dados</h5>

{{-- Botão só para administrador --}}
@auth
    @if (auth()->user()->user_type == 1)
        <a href="{{ route('tasks.add') }}" class="btn btn-success mb-3">
            Adicionar Nova Tarefa
        </a>
    @endif
@endauth

<table class="table">
    <thead>
        <tr>
            <th>#</th>
            <th>Nome</th>
            <th>Descrição</th>
            <th>Status</th>
            <th>User</th>
            <th></th>
        </tr>
    </thead>

    <tbody>
        @foreach ($tasks as $task)
            <tr>
                <td>{{ $task->id }}</td>
                <td>{{ $task->name }}</td>
                <td>{{ $task->description }}</td>

                <td>
                    {{ $task->status == 0 ? 'Pendente' : 'Concluída' }}
                </td>

                <td>{{ $task->usname }}</td>

                {{-- Ver task (todos podem) --}}
                <td>
                    <a href="{{ route('tasks.view', $task->id) }}" class="btn btn-info btn-sm">
                        Ver
                    </a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

@endsection
