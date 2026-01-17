@extends('layouts.main_layout')

@section('content')

<h5>Lista de Prendas de Natal</h5>

<table class="table">
    <thead>
        <tr>
            <th>#</th>
            <th>Prenda</th>
            <th>Destinatário</th>
            <th>Valor Previsto</th>
            <th></th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @foreach ($gifts as $gift)
            <tr>
                <td>{{ $gift->id }}</td>
                <td>{{ $gift->name }}</td>
                <td>{{ $gift->username }}</td>
                <td>{{ $gift->expected_value }} €</td>

                <td>
                    <a href="{{ route('gifts.view', $gift->id) }}" class="btn btn-info">
                        Ver
                    </a>
                </td>

                <td>
                    <a href="{{ route('gifts.delete', $gift->id) }}" class="btn btn-danger">
                        Apagar
                    </a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

@endsection
