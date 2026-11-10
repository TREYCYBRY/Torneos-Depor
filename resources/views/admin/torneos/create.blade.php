@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Crear Nuevo Torneo</h1>
    <form action="#" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nombre del Torneo</label>
            <input type="text" class="form-control" name="nombre">
        </div>
        <div class="mb-3">
            <label>Formato</label>
            <select class="form-control" name="formato">
                <option>Grupos</option>
                <option>Eliminación directa</option>
                <option>Round-Robin</option>
            </select>
        </div>
        <button type="button" class="btn btn-primary">Guardar Torneo</button>
    </form>
</div>
@endsection