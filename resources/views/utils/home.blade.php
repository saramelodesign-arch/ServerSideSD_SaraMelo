<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <title>Home</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>

<body>
    @extends('layouts.main_layout')

    @section('title', 'Home')

    @section('content')
        <h1 class="title">Este é o meu primeiro projeto Laravel</h1>
        @php
            $nome = 'Sara';
        @endphp

        <h2 class="subtitle">
            @auth
                Olá, {{ auth()->user()->name }}

                @if (auth()->user()->user_type == 1)
                    <span class="text-danger">(Administrador)</span>
                @else
                    <span class="text-secondary">(Utilizador)</span>
                @endif
            @else
                Olá, visitante
            @endauth
        </h2>

        @auth
            @if (auth()->user()->user_type == 1)
                <div class="alert alert-warning mt-3">
                    Estás autenticada como <strong>Administradora</strong> deste site.
                </div>
            @endif
        @endauth



        <img src="{{ asset('img/LARAVEL.jpg') }}" alt="Imagem da Home" class="hero-img">

        @php
            $temMensagem = true;
        @endphp

        @if ($temMensagem)
            <p>Os meus Links:</p>
        @else
            <p>Não existem Links.</p>
        @endif



        <ul>
            <li><a href="{{ route('utils.hello') }}">Olá mundo!</a></li>
            <li><a href="{{ route('users.add') }}">Adicionar Users</a></li>
            <li><a href="{{ route('users.all') }}">Todos os Users</a></li>
            <li><a href="{{ route('tasks.all') }}">Todas tarefas</a></li>
            <li><a href="{{ route('gifts.all') }}">Lista de prendas de Natal</a></li>
        </ul>
        </ul>

    @endsection


</body>

</html>
