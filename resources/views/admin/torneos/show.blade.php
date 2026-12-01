@extends('layouts.app')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="mb-0">Gestión: {{ $torneo->nombre }}</h1>
            <small class="text-muted fw-bold">Formato: {{ $torneo->formato }}</small>
        </div>
        <div class="d-flex align-items-center gap-2">
            @if($torneo->estado === 'Activo')
                <form action="{{ route('organizador.torneos.recordatorio', $torneo->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-warning fw-bold">Enviar Recordatorio</button>
                </form>
                <form action="{{ route('organizador.torneos.finalizar', $torneo->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-dark fw-bold" onclick="return confirm('¿Finalizar el torneo?')">Finalizar Torneo</button>
                </form>
            @endif
            <span class="badge {{ $torneo->estado == 'Activo' ? 'bg-success' : ($torneo->estado == 'Finalizado' ? 'bg-dark' : 'bg-secondary') }} fs-5">{{ $torneo->estado }}</span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success fw-bold">{{ session('success') }}</div>
    @endif
    
    @error('fixture')
        <div class="alert alert-danger fw-bold">{{ $message }}</div>
    @enderror

    @if($errors->has('goles_local') || $errors->has('goles_visitante'))
        <div class="alert alert-danger fw-bold">
            {{ $errors->first('goles_local') ?: $errors->first('goles_visitante') }}
        </div>
    @endif

    <div class="row">
        <div class="col-md-5">
            <div class="card shadow-sm mb-4">
                <div class="card-header" style="background-color: var(--primary); color: white;">
                    <h5 class="mb-0">Registrar Equipo</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('organizador.equipos.store', $torneo->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="fw-bold">Nombre del Equipo o Participante</label>
                            <input type="text" class="form-control @error('nombre') is-invalid @enderror" name="nombre">
                            @error('nombre')
                                <span class="text-danger fw-bold">{{ $message }}</span>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary w-100" {{ $torneo->estado != 'Borrador' ? 'disabled' : '' }}>
                            Inscribir
                        </button>
                    </form>
                </div>
            </div>
            
            <form action="{{ route('organizador.fixture.generar', $torneo->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn w-100 fw-bold p-3" style="background-color: var(--secondary); color: black;" {{ $torneo->estado != 'Borrador' ? 'disabled' : '' }}>
                    Generar Fixture
                </button>
            </form>
        </div>

        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0" style="color: var(--primary);">Equipos Inscritos ({{ $torneo->equipos->count() }})</h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre del Equipo</th>
                                <th>Fecha Inscripción</th>
                                @if($torneo->estado === 'Borrador')
                                    <th>Acciones</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($torneo->equipos as $equipo)
                                <tr>
                                    <td>{{ $equipo->id }}</td>
                                    <td class="fw-bold">{{ $equipo->nombre }}</td>
                                    <td>{{ $equipo->created_at?->format('d/m/Y H:i') ?? 'Sin fecha' }}</td>
                                    @if($torneo->estado === 'Borrador')
                                        <td>
                                            <form action="{{ route('organizador.equipos.destroy', $equipo->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Retirar este equipo del torneo?')">
                                                    Retirar
                                                </button>
                                            </form>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $torneo->estado === 'Borrador' ? 4 : 3 }}" class="text-center py-4">
                                        No hay equipos registrados aún.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @if($torneo->partidos->count() > 0)
    <div class="card shadow-sm mt-4">
        <div class="card-header" style="background-color: var(--primary); color: white;">
            <h5 class="mb-0">Fixture Generado ({{ $torneo->partidos->count() }} Partidos)</h5>
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered mb-0 text-center align-middle">
                <thead>
                    <tr>
                        <th>Ronda / Fase</th>
                        <th>Fecha y Hora</th>
                        <th>Equipo Local</th>
                        <th>Marcador</th>
                        <th>Equipo Visitante</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($torneo->partidos as $partido)
                    <tr>
                        <td class="fw-bold">{{ $partido->ronda ?? 'General' }}</td>
                        <td>{{ \Carbon\Carbon::parse($partido->fecha_hora)->format('d/m/Y H:i') }}</td>
                        <td class="fw-bold">{{ $partido->local->nombre }}</td>
                        <td>
                            <form action="{{ route('organizador.partidos.resultado', $partido->id) }}" method="POST" class="d-flex justify-content-center align-items-center gap-1">
                                @csrf
                                <input type="number" name="goles_local" min="0" value="{{ $partido->goles_local }}" class="form-control form-control-sm text-center" style="width: 65px;" placeholder="0">
                                <span class="fw-bold">-</span>
                                <input type="number" name="goles_visitante" min="0" value="{{ $partido->goles_visitante }}" class="form-control form-control-sm text-center" style="width: 65px;" placeholder="0">
                        </td>
                        <td class="fw-bold">{{ $partido->visitante->nombre }}</td>
                        <td>
                            @if($partido->estado === 'Jugado')
                                <span class="badge bg-success">Jugado</span>
                            @else
                                <span class="badge bg-warning text-dark">Pendiente</span>
                            @endif
                        </td>
                        <td>
                                <button type="submit" class="btn btn-sm btn-primary">
                                    {{ $partido->estado === 'Jugado' ? 'Actualizar' : 'Guardar' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
    
    @if($torneo->equipos->count() > 0)
    <div class="card shadow-sm mt-4">
        <div class="card-header" style="background-color: var(--primary); color: white;">
            <h5 class="mb-0">Tabla de Posiciones - {{ $torneo->nombre }}</h5>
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
                    @foreach($tablaPosiciones as $index => $fila)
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
    @endif
    
    <div class="mt-4">
        <a href="{{ route('organizador.torneos') }}" class="btn btn-outline-secondary">Volver al listado</a>
    </div>
</div>
@endsection