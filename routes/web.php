<?php

use App\Http\Controllers\EquipoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrganizadorController;
use App\Http\Controllers\ParticipanteController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();
Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'role:Organizador'])->prefix('organizador')->group(function () {
    Route::get('/torneos', [OrganizadorController::class, 'index'])->name('organizador.torneos');
    Route::get('/torneos/crear', [OrganizadorController::class, 'create'])->name('organizador.torneos.create');
    Route::post('/torneos/guardar', [OrganizadorController::class, 'store'])->name('organizador.torneos.store');
    Route::delete('/torneos/{id}', [OrganizadorController::class, 'destroy'])->name('organizador.torneos.destroy'); 

    Route::get('/torneos/{id}', [EquipoController::class, 'show'])->name('organizador.torneos.show');
    Route::post('/torneos/{id}/equipos', [EquipoController::class, 'store'])->name('organizador.equipos.store');
    Route::delete('/equipos/{id}', [EquipoController::class, 'destroyEquipo'])->name('organizador.equipos.destroy'); 
    Route::post('/torneos/{id}/fixture', [EquipoController::class, 'generarFixture'])->name('organizador.fixture.generar');
    Route::post('/partidos/{id}/resultado', [EquipoController::class, 'registrarResultado'])->name('organizador.partidos.resultado'); 
    Route::post('/torneos/{id}/finalizar', [EquipoController::class, 'finalizarTorneo'])->name('organizador.torneos.finalizar'); 
    Route::post('/torneos/{id}/recordatorio', [EquipoController::class, 'enviarRecordatorio'])->name('organizador.torneos.recordatorio'); 
});

Route::middleware(['auth', 'role:Participante'])->prefix('participante')->group(function () {
    Route::get('/calendario', [ParticipanteController::class, 'index'])->name('participante.calendario');
    Route::post('/notificaciones/{id}/leer', [ParticipanteController::class, 'marcarLeida'])->name('participante.notificaciones.leer');
});

require __DIR__.'/settings.php';
