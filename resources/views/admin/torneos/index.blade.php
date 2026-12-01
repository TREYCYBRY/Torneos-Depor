@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Torneos Activos</h1>
    
    @if(session('success'))
        <div class="alert alert-success fw-bold" style="background-color: var(--accent); color: white; border: none;">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('organizador.torneos.create') }}" class="btn btn-secondary text--text-secondary mb-3">
        Crear Nuevo Torneo
    </a>
    
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Formato</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($torneos as $t)
            <tr>
                <td>{{ $t->id }}</td>
                <td>
                    <a href="{{ route('organizador.torneos.show', $t->id) }}" class="text-decoration-none fw-bold" style="color: var(--primary);">
                        {{ $t->nombre }}
                    </a>
                </td>
                <td>{{ $t->formato }}</td>
                <td>
                    <span class="badge {{ $t->estado == 'Activo' ? 'bg-success' : ($t->estado == 'Finalizado' ? 'bg-dark' : 'bg-secondary') }}">
                        {{ $t->estado }}
                    </span>
                </td>
                <td>
                    @if($t->estado === 'Borrador')
                        <form action="{{ route('organizador.torneos.destroy', $t->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar este torneo?')">
                                Eliminar
                            </button>
                        </form>
                    @else
                        <span class="text-muted small">En curso / Cerrado</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Aún no has creado ningún torneo.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection