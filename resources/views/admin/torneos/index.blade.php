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
            </tr>
        </thead>
        <tbody>
            @forelse($torneos as $t)
            <tr>
                <td>{{ $t->id }}</td>
                <td><a href="{{ route('organizador.torneos.show', $t->id) }}" class="text-decoration-none fw-bold" style="color: var(--primary);">{{ $t->nombre }}</a></td>
                <td>{{ $t->formato }}</td>
                <td><span class="badge bg-primary">{{ $t->estado }}</span></td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">Aun no hay torneos creados.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection