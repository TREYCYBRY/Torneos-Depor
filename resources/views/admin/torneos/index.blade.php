@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Torneos Activos</h1>
    <a href="{{ route('organizador.torneos.create') }}" class="btn btn-secondary mb-3">Nuevo Torneo</a>
    <table class="table table-bordered">
        <thead>
            <tr><th>ID</th><th>Nombre</th><th>Formato</th><th>Estado</th></tr>
        </thead>
        <tbody>
            @foreach($torneos as $t)
            <tr>
                <td>{{ $t['id'] }}</td>
                <td>{{ $t['nombre'] }}</td>
                <td>{{ $t['formato'] }}</td>
                <td>{{ $t['estado'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection