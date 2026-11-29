<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\VolunteerController;
use App\Http\Controllers\GuestController;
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
        
        // Gestión de voluntarios: Super administrador, administrador y personal administrativo.
        Route::middleware(['role:Super Administrador,Administrador,Personal administrativo'])->group(function () {
            Route::get('/volunteers', [VolunteerController::class, 'index'])
                ->name('volunteers.index');

            Route::post('/volunteers/individuals', [VolunteerController::class, 'storeIndividuals'])
                ->name('volunteers.individuals.store');

            Route::post('/volunteers/organizations', [VolunteerController::class, 'storeOrganization'])
                ->name('volunteers.organizations.store');

            Route::get('/volunteers/history', [VolunteerController::class, 'history'])
                ->name('volunteers.history');
        });

        // Gestión de invitados: acceso para los cuatro roles.
        Route::middleware([
            'role:Super Administrador,Administrador,Personal administrativo,Consulta'
        ])->group(function () {
            Route::get('/guests', [GuestController::class, 'index'])
                ->name('guests.index');
            Route::get('/guests/create', [GuestController::class, 'create'])
                ->name('guests.create');
            Route::post('/guests', [GuestController::class, 'store'])
                ->name('guests.store');
            Route::get('/guests/{guest}', [GuestController::class, 'show'])
                ->name('guests.show');
            Route::get('/guests/{guest}/edit', [GuestController::class, 'edit'])
                ->name('guests.edit');
            Route::put('/guests/{guest}', [GuestController::class, 'update'])
                ->name('guests.update');
            Route::patch('/guests/{guest}/status', [GuestController::class, 'changeStatus'])
                ->name('guests.change-status');
        });

    });

});
