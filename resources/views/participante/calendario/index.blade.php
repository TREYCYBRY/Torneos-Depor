@extends('layouts.app')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Calendario de Partidos y Resultados</h1>
        <span class="badge bg-primary fs-6">Total: {{ $partidos->count() }} encuentros</span>
    </div>

    @if(session('success'))
        <div class="alert alert-success fw-bold">{{ session('success') }}</div>
    @endif

    @if($notificaciones->count() > 0)
    <div class="card shadow-sm mb-4 border-warning">
        <div class="card-header bg-warning text-dark fw-bold">
            Notificaciones y Recordatorios ({{ $notificaciones->where('leida', false)->count() }} sin leer)
        </div>
        <ul class="list-group list-group-flush">
            @foreach($notificaciones as $notif)
            <li class="list-group-item d-flex justify-content-between align-items-center {{ $notif->leida ? 'text-muted' : 'fw-bold' }}">
                <span>{{ $notif->mensaje }} <small class="text-muted">({{ $notif->created_at->diffForHumans() }})</small></span>
                @if(!$notif->leida)
                    <form action="{{ route('participante.notificaciones.leer', $notif->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-primary">Marcar leída</button>
                    </form>
                @else
                    <span class="badge bg-secondary">Leída</span>
                @endif
            </li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="GET" action="{{ route('participante.calendario') }}" class="row g-2 mb-3 align-items-center">
        <div class="col-auto"><label class="fw-bold">Filtrar por Torneo:</label></div>
        <div class="col-md-4">
            <select name="torneo_id" class="form-select" onchange="this.form.submit()">
                <option value="">-- Todos los torneos --</option>
                @foreach($torneosDisponibles as $t)
                    <option value="{{ $t->id }}" {{ $torneoSeleccionado == $t->id ? 'selected' : '' }}>{{ $t->nombre }}</option>
                @endforeach
            </select>
        </div>
    </form>

    <div class="card shadow-sm mb-5">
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

    <h2 class="mb-3">Tablas de Posiciones en Tiempo Real</h2>
    @forelse($tablasPosiciones as $tabla)
    <div class="card shadow-sm mb-4">
        <div class="card-header d-flex justify-content-between align-items-center" style="background-color: var(--primary); color: white;">
            <h5 class="mb-0">{{ $tabla['torneo'] }}</h5>
            <span class="badge bg-light text-dark">{{ $tabla['formato'] }}</span>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped table-bordered mb-0 text-center align-middle">
                <thead>
                    <tr>
                        <th>Pos</th>
                        <th class="text-start">Equipo</th>
                        <th>PJ</th>
                        <th>PG</th>
                        <th>PE</th>
                        <th>PP</th>
                        <th>GF</th>
                        <th>GC</th>
                        <th>DG</th>
                        <th>PTS</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tabla['posiciones'] as $index => $fila)
                    <tr>
                        <td class="fw-bold">{{ $index + 1 }}</td>
                        <td class="text-start fw-bold">{{ $fila['nombre'] }}</td>
                        <td>{{ $fila['pj'] }}</td>
                        <td>{{ $fila['pg'] }}</td>
                        <td>{{ $fila['pe'] }}</td>
                        <td>{{ $fila['pp'] }}</td>
                        <td>{{ $fila['gf'] }}</td>
                        <td>{{ $fila['gc'] }}</td>
                        <td>{{ $fila['dg'] }}</td>
                        <td class="fw-bold bg-light">{{ $fila['puntos'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @empty
    <div class="alert alert-info">Aún no hay torneos activos con tabla de posiciones disponible.</div>
    @endforelse
</div>
@endsection