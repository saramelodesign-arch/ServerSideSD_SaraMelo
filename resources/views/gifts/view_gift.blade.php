@extends('layouts.main_layout')

@section('content')

<h6>Detalhes da Prenda</h6>

<p>Nome da prenda: {{ $gift->name }}</p>
<p>Pessoa que recebe: {{ $gift->username }}</p>
<p>Valor previsto: {{ $gift->expected_value }} €</p>

@if ($gift->spent_value)
    <p>Valor gasto: {{ $gift->spent_value }} €</p>
@else
    <p>Valor gasto: ainda não definido</p>
@endif

@endsection
