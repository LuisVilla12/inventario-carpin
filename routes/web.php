<?php

use App\Http\Controllers\ArrendamientoAsignacionController;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\ColaboradorController;
use App\Http\Controllers\AsignacionController;
use App\Http\Controllers\LicenciaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ArrendamientoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/equipos',[EquipoController::class,'index'])->name('equipos.index');
Route::get('/equipos/create',[EquipoController::class,'create'])->name('equipos.create');
Route::post('/equipos',[EquipoController::class,'store'])->name('equipos.store');
Route::get('/equipos/{equipo}',[EquipoController::class,'show'])->name('equipos.show');
Route::get('/equipos/{equipo}/edit',[EquipoController::class,'edit'])->name('equipos.edit');
Route::put('/equipos/{equipo}',[EquipoController::class,'update'])->name('equipos.update');
Route::delete('/equipos/{equipo}',[EquipoController::class,'destroy'])->name('equipos.destroy');


Route::get('/colaboradores',[ColaboradorController::class,'index'])->name('colaboradores.index');
Route::get('/colaboradores/create',[ColaboradorController::class,'create'])->name('colaboradores.create');
Route::post('/colaboradores',[ColaboradorController::class,'store'])->name('colaboradores.store');
Route::get('/colaboradores/{colaborador}',[ColaboradorController::class,'show'])->name('colaboradores.show');
Route::get('/colaboradores/{colaborador}/edit',[ColaboradorController::class,'edit'])->name('colaboradores.edit');
Route::put('/colaboradores/{colaborador}',[ColaboradorController::class,'update'])->name('colaboradores.update');
Route::delete('/colaboradores/{colaborador}',[ColaboradorController::class,'destroy'])->name('colaboradores.destroy');

Route::get('/asignaciones',[AsignacionController::class,'index'])->name('asignaciones.index');
Route::get('/asignaciones/create',[AsignacionController::class,'create'])->name('asignaciones.create');
Route::post('/asignaciones',[AsignacionController::class,'store'])->name('asignaciones.store');
Route::get('/asignaciones/{asignacion}',[AsignacionController::class,'show'])->name('asignaciones.show');
Route::get('/asignaciones/{asignacion}/edit',[AsignacionController::class,'edit'])->name('asignaciones.edit');
Route::put('/asignaciones/{asignacion}',[AsignacionController::class,'update'])->name('asignaciones.update');
Route::delete('/asignaciones/{asignacion}',[AsignacionController::class,'destroy'])->name('asignaciones.destroy');


Route::get('/arrendamientos',[ArrendamientoController::class,'index'])->name('arrendamientos.index');
Route::get('/arrendamientos/create',[ArrendamientoController::class,'create'])->name('arrendamientos.create');
Route::post('/arrendamientos',[ArrendamientoController::class,'store'])->name('arrendamientos.store');
Route::get('/arrendamientos/{arrendamiento}',[ArrendamientoController::class,'show'])->name('arrendamientos.show');
Route::get('/arrendamientos/{arrendamiento}/edit',[ArrendamientoController::class,'edit'])->name('arrendamientos.edit');
Route::put('/arrendamientos/{arrendamiento}',[ArrendamientoController::class,'update'])->name('arrendamientos.update');
Route::delete('/arrendamientos/{arrendamiento}',[ArrendamientoController::class,'destroy'])->name('arrendamientos.destroy');

Route::get('/arrendamientos/{arrendamiento}/asignacion',[ArrendamientoAsignacionController::class,'create'])->name('arrendamientos.asignacion');
Route::post('/arrendamientos/{arrendamiento}/asignacion',[ArrendamientoAsignacionController::class,'store'])->name('arrendamientosAsignacion.store');
Route::put('/arrendamientos/{arrendamiento}/asignacion/{asignacion}',[ArrendamientoAsignacionController::class,'update'])->name('arrendamientosAsignacion.update');
Route::delete('/arrendamientos/{arrendamiento}/asignacion/{asignacion}',[ArrendamientoAsignacionController::class,'destroy'])->name('arrendamientosAsignacion.destroy');


Route::get('/licencias',[LicenciaController::class,'index'])->name('licencias.index');
Route::get('/licencias/create/{equipo_id}',[LicenciaController::class,'create'])->name('licencias.create');
Route::post('/licencias',[LicenciaController::class,'store'])->name('licencias.store');
Route::get('/licencias/{licencia}',[LicenciaController::class,'show'])->name('licencias.show');
Route::get('/licencias/{licencia}/edit',[LicenciaController::class,'edit'])->name('licencias.edit');
Route::put('/licencias/{licencia}',[LicenciaController::class,'update'])->name('licencias.update');
Route::delete('/licencias/{licencia}',[LicenciaController::class,'destroy'])->name('licencias.destroy');


