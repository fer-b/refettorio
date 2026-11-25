
<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas públicas
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Rutas del sistema
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Dashboard: acceso para los cuatro roles.
    Route::middleware([
        'role:Super Administrador,Administrador,Personal administrativo,Consulta'
    ])->group(function () {

        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');

    });

    // Gestión de usuarios: exclusiva de Super Administrador y Administrador.
    Route::middleware([
        'role:Super Administrador,Administrador'
    ])->group(function () {

        Route::resource('users', UserController::class)
            ->except(['show']);

    });

});
