@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Mi Calendario de Partidos</h1>
    <table class="table table-striped">
        <thead>
            <tr><th>Fecha y Hora</th><th>Rival</th><th>Torneo</th></tr>
        </thead>
        <tbody>
            @foreach($partidos as $p)
            <tr>
                <td>{{ $p['fecha'] }}</td>
                <td>{{ $p['rival'] }}</td>
                <td>{{ $p['torneo'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection