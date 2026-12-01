<?php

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
    Route::get('/torneos/{id}', [App\Http\Controllers\EquipoController::class, 'show'])->name('organizador.torneos.show');
    Route::post('/torneos/{id}/equipos', [App\Http\Controllers\EquipoController::class, 'store'])->name('organizador.equipos.store');
    Route::post('/torneos/{id}/fixture', [App\Http\Controllers\EquipoController::class, 'generarFixture'])->name('organizador.fixture.generar');
    Route::post('/partidos/{id}/resultado', [App\Http\Controllers\EquipoController::class, 'registrarResultado'])->name('organizador.partidos.resultado');
});

Route::middleware(['auth', 'role:Participante'])->prefix('participante')->group(function () {
    Route::get('/calendario', [ParticipanteController::class, 'index'])->name('participante.calendario');
    Route::post('/notificaciones/{id}/leer', [ParticipanteController::class, 'marcarLeida'])->name('participante.notificaciones.leer');
    });

require __DIR__.'/settings.php';
