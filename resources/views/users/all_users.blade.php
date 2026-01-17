@extends('layouts.main_layout')

@section('content')
    @if (session('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
    @endif

    <p>
        O email de contacto, caso detecte erros é {{ $cesaeInfo['email'] }},
        na {{ $cesaeInfo['address'] }}
    </p>

    <h5>Lista de todos os utilizadores de forma estática (definido num array sem Base de Dados)</h5>

    <ul>
        @foreach ($students as $student)
            <li>
                {{ $student['name'] }} e o email é {{ $student['email'] }}
            </li>
        @endforeach
    </ul>

    <h5>Utilizadores carregados da Base de Dados (tabela users)</h5>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th scope="col">Foto</th>
                <th>Nome</th>
                <th>Email</th>
                <th>NIF</th>
                <th>Morada</th>
                <th>Tipo</th>
                <th></th>

                @auth
                    @if (auth()->user()->user_type == 1)
                        <th></th>
                    @endif
                @endauth
            </tr>
        </thead>

        <tbody>
            @foreach ($users as $user)
                <tr>
                    <th>{{ $user->id }}</th>
                    <td>
                        <img src="{{ $user->photo ? asset('photos/' . $user->photo) : asset('photos/nophoto.jpg') }}"
                            alt="Foto do utilizador" width="60" class="rounded">
                    </td>

                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->nif }}</td>
                    <td>{{ $user->address }}</td>

                    <td>
                        {{ $user->user_type == 1 ? 'Administrador' : 'Utilizador' }}
                    </td>

                    {{-- Ver user (todos podem) --}}
                    <td>
                        <a href="{{ route('users.view', $user->id) }}" class="btn btn-info">
                            Ver
                        </a>
                    </td>

                    {{-- Apagar user (só admin) --}}
                    @auth
                        @if (auth()->user()->user_type == 1)
                            <td>
                                <a href="{{ route('users.delete', $user->id) }}" class="btn btn-danger">
                                    Apagar
                                </a>
                            </td>
                        @endif
                    @endauth
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
