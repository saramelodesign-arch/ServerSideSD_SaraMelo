@extends('layouts.main_layout')

@section('content')
    <h6>Informações do Utilizador</h6>

    <form method="POST" action="{{ route('users.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- id do user --}}
        <input type="hidden" name="id" value="{{ $user->id }}">

        {{-- Nome --}}
        <div class="mb-3">
            <label class="form-label">Nome</label>
            <input value="{{ $user->name }}" name="name" type="text" class="form-control"
                {{ auth()->user()->user_type != 1 ? 'disabled' : '' }}>
        </div>

        {{-- Email (não editável) --}}
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input value="{{ $user->email }}" disabled type="email" class="form-control">
        </div>

        {{-- NIF --}}
        <div class="mb-3">
            <label class="form-label">NIF</label>
            <input value="{{ $user->nif }}" name="nif" type="text" class="form-control"
                {{ auth()->user()->user_type != 1 ? 'disabled' : '' }}>
        </div>

        {{-- Morada --}}
        <div class="mb-3">
            <label class="form-label">Morada</label>
            <input value="{{ $user->address ?? '' }}" name="address" type="text" class="form-control"
                {{ auth()->user()->user_type != 1 ? 'disabled' : '' }}>
        </div>



        {{-- Tipo de utilizador (só admin vê) --}}
        @if (auth()->user()->user_type == 1)
            <div class="mb-3">
                <label class="form-label">Tipo de utilizador</label>

                <select name="user_type" class="form-control">
                    <option value="0" {{ $user->user_type == 0 ? 'selected' : '' }}>
                        Utilizador
                    </option>
                    <option value="1" {{ $user->user_type == 1 ? 'selected' : '' }}>
                        Administrador
                    </option>
                </select>
            </div>
        @endif

        <div class="mb-3">
            <label class="form-label">Foto atual</label><br>

            <img src="{{ $user->photo ? asset('photos/' . $user->photo) : asset('photos/nophoto.jpg') }}" width="80"
                class="rounded mb-2">

            <input type="file" name="photo" class="form-control mt-2">
        </div>


        {{-- Botão atualizar só para admin --}}
        @if (auth()->user()->user_type == 1)
            <button type="submit" class="btn btn-primary">
                Atualizar
            </button>
        @endif

    </form>
@endsection
