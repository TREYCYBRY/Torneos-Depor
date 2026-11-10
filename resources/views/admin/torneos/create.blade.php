@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Crear Nuevo Torneo</h1>
    <form action="{{ route('organizador.torneos.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nombre del Torneo</label>
            <input type="text" class="form-control @error('nombre') is-invalid @enderror" name="nombre" value="{{ old('nombre') }}">
            @error('nombre')
                <span class="text-danger fw-bold">{{ $message }}</span>
            @enderror
        </div>
        <div class="mb-3">
            <label>Formato</label>
            <select class="form-control @error('formato') is-invalid @enderror" name="formato">
                <option value="">Seleccione un formato</option>
                <option value="Grupos" {{ old('formato') == 'Grupos' ? 'selected' : '' }}>Grupos</option>
                <option value="Eliminación directa" {{ old('formato') == 'Eliminación directa' ? 'selected' : '' }}>Eliminación directa</option>
                <option value="Round-Robin" {{ old('formato') == 'Round-Robin' ? 'selected' : '' }}>Round-Robin</option>
            </select>
            @error('formato')
                <span class="text-danger fw-bold">{{ $message }}</span>
            @enderror
        </div>
        <button type="submit" class="btn btn-secondary">Guardar Torneo</button>
    </form>
</div>
@endsection