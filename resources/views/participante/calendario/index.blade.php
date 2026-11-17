@extends('layouts.app')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Calendario de Partidos y Resultados</h1>
        <span class="badge bg-primary fs-6">Total: {{ $partidos->count() }} encuentros</span>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-striped table-bordered mb-0 text-center align-middle">
                <thead>
                    <tr>
                        <th>Fecha y Hora</th>
                        <th>Torneo</th>
                        <th>Equipo Local</th>
                        <th>Marcador</th>
                        <th>Equipo Visitante</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($partidos as $partido)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($partido->fecha_hora)->format('d/m/Y H:i') }}</td>
                        <td class="fw-bold">{{ $partido->torneo->nombre }}</td>
                        <td class="fw-bold">{{ $partido->local->nombre }}</td>
                        <td>
                            @if($partido->estado === 'Jugado')
                                <span class="badge bg-dark fs-6">{{ $partido->goles_local }} - {{ $partido->goles_visitante }}</span>
                            @else
                                <span class="text-muted fw-bold">VS</span>
                            @endif
                        </td>
                        <td class="fw-bold">{{ $partido->visitante->nombre }}</td>
                        <td>
                            @if($partido->estado === 'Jugado')
                                <span class="badge bg-success">Jugado</span>
                            @else
                                <span class="badge bg-warning text-dark">Pendiente</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">No hay partidos programados por el momento.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection