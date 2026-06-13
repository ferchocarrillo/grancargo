<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\VehiculoController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\ConductorController;
use App\Http\Controllers\PropietarioController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::middleware(['auth'])->group(function () {

    Route::get(
        '/usuarios',
        [UserController::class, 'index']
    )->name('usuarios.index');

    Route::get(
        '/usuarios/create',
        [UserController::class, 'create']
    )->name('usuarios.create');

    Route::post(
        '/usuarios',
        [UserController::class, 'store']
    )->name('usuarios.store');
    Route::get(
        '/usuarios/{user}/edit',
        [UserController::class, 'edit']
    )->name('usuarios.edit');

    Route::put(
        '/usuarios/{user}',
        [UserController::class, 'update']
    )->name('usuarios.update');

    Route::delete(
        '/usuarios/{user}',
        [UserController::class, 'destroy']
    )->name('usuarios.destroy');

    Route::get(
        '/roles',
        [RoleController::class, 'index']
    )->name('roles.index');
    Route::get(
        '/roles/{role}/edit',
        [RoleController::class, 'edit']
    )->name('roles.edit');

    Route::put(
        '/roles/{role}',
        [RoleController::class, 'update']
    )->name('roles.update');

    Route::get(
        '/usuarios/exportar',
        [ReporteController::class, 'exportarUsuarios']
    )->name('usuarios.exportar');
});




Route::get(
    '/dashboard',
    [DashboardController::class, 'index']
)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');




Route::get('/formularios', function () {
    return Inertia::render('Admin/Formularios');
})->middleware(['auth']);
Route::get('/formularios/nuevo', function () {
    return Inertia::render('Admin/NuevoFormulario');
})->middleware(['auth']);
Route::get('/reportes', function () {
    return Inertia::render('Admin/Reportes');
})->middleware(['auth']);
Route::get('/configuracion', function () {
    return Inertia::render('Admin/Configuracion');
})->middleware(['auth']);

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



Route::middleware(['auth'])->group(function () {






    Route::get('/vehiculos', [VehiculoController::class, 'index'])
        ->name('vehiculos.index');

    Route::get('/vehiculos/create', function () {

        return Inertia::render('Admin/Vehiculos/Create');
    })->name('vehiculos.create');

    Route::post('/vehiculos', [VehiculoController::class, 'store'])
        ->name('vehiculos.store');

    Route::get('/vehiculos/{vehiculo}', [VehiculoController::class, 'show'])
        ->name('vehiculos.show');

    Route::get('/vehiculos/{vehiculo}/edit', [VehiculoController::class, 'edit'])
        ->name('vehiculos.edit');




});
Route::post(
    '/renovar-documento/{documento}',
    [DocumentoController::class, 'renovar']
)->name('documentos.renovar.nuevo');
Route::post(
    '/conductores/{conductor}/actualizar',
    [ConductorController::class, 'actualizar']
)->name('conductores.actualizar');

Route::post(
    '/propietarios/{propietario}/actualizar',
    [PropietarioController::class, 'actualizar']
)->name('propietarios.actualizar');

Route::get(
    '/reportes/exportar',
    [ReporteController::class, 'exportar']
)->name('reportes.exportar');

Route::get(
    '/auditorias',
    [DashboardController::class, 'auditorias']
)
    ->middleware(['auth'])
    ->name('auditorias.index');
require __DIR__ . '/auth.php';
