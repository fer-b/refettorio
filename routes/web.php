<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {

    // Cambio obligatorio de contraseña.
    Route::get('/cambiar-password', function () {
        if (! auth()->user()->debe_cambiar_password) {
            return redirect()->route('dashboard');
        }

        return view('auth.change-password');
    })->name('password.change');

    // Rutas disponibles después de cambiar la contraseña.
    Route::middleware(['password.changed'])->group(function () {

        // Dashboard: acceso para los cuatro roles.
        Route::middleware([
            'role:Super Administrador,Administrador,Personal administrativo,Consulta'
        ])->group(function () {
            Route::get('/dashboard', function () {
                return view('dashboard');
            })->name('dashboard');
        });

        // Gestión de usuarios: Super Administrador y Administrador.
        Route::middleware([
            'role:Super Administrador,Administrador'
        ])->group(function () {
            Route::resource('users', UserController::class)
                ->except(['show','destroy']);
            Route::patch('/users/{user}/status', [UserController::class, 'changeStatus'])
                ->name('users.status');
            Route::patch('/users/{user}/reset-password', [UserController::class, 'resetPassword'])
                ->name('users.reset-password');
        });

    });

});
