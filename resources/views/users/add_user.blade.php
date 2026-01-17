@extends('layouts.main_layout')
@section('content')
    <h1>Registar novo utilizador</h1>

    <h6>Se ainda não estiver registado, pode fazer o registo aqui</h6>

    <form method="POST" action="{{ route('users.store') }}" enctype="multipart/form-data">
        @csrf
        {{-- Formulário de adicionar utilizadores --}}
        {{-- Nome --}}
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Nome</label>
            <input name="name" type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
        </div>
        @error('name')
            Nome inválido
        @enderror
        {{-- Email --}}
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Email</label>
            <input name="email" type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
        </div>
        @error('email')
            Email inválido
        @enderror
        {{-- Password --}}
        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Password</label>
            <input name="password" type="password" class="form-control" id="exampleInputPassword1">
        </div>
        @error('password')
            password inválido
        @enderror
        {{-- Tipo de utilizador --}}
        <div>
            <select name="user_type">
                <option value="0">Utilizador</option>
                <option value="1">Administrador</option>
            </select>
        </div>
        {{-- Add foto --}}
            <div class="mb-3">
                <label class="form-label">Foto</label>
                <input type="hidden" name="old_photo" value="{{ $user->photo }}">
            </div>
        {{-- Checkbox de concordância --}}
        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="exampleCheck1">
            <label class="form-check-label" for="exampleCheck1">Concordo com as políticas de privacidade</label>
            @error('checkbox')
                Deve concordar com as políticas de privacidade
            @enderror
            {{-- Submeter formulário --}}
        </div>
        <button type="submit" class="btn btn-primary">Submeter</button>
    </form>
@endsection
