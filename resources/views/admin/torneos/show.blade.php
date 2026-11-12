@extends('layouts.app')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Gestión: {{ $torneo->nombre }}</h1>
        <span class="badge {{ $torneo->estado == 'Activo' ? 'bg-success' : 'bg-secondary' }} fs-5">{{ $torneo->estado }}</span>
    </div>

    @if(session('success'))
        <div class="alert alert-success fw-bold">{{ session('success') }}</div>
    @endif
    
    @error('fixture')
        <div class="alert alert-danger fw-bold">{{ $message }}</div>
    @enderror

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
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr><th>ID</th><th>Nombre del Equipo</th><th>Fecha Inscripción</th></tr>
                        </thead>
                        <tbody>
                            @forelse($torneo->equipos as $equipo)
                                <tr>
                                    <td>{{ $equipo->id }}</td>
                                    <td class="fw-bold">{{ $equipo->nombre }}</td>
                                    <td>{{ $equipo->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center py-4">No hay equipos registrados aún.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="mt-4">
        <a href="{{ route('organizador.torneos') }}" class="btn btn-outline-secondary">Volver al listado</a>
    </div>
</div>
@endsection