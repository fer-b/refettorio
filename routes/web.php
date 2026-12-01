
<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\VolunteerController;
use App\Http\Controllers\GuestController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdministrativeStaffController;
use App\Http\Controllers\SocialServiceStudentController;
use App\Http\Controllers\GuestIncidentController;
use App\Http\Controllers\OperationController;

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
                ->except(['show', 'destroy']);

            Route::patch('/users/{user}/status', [UserController::class, 'changeStatus'])
                ->name('users.status');

            Route::patch('/users/{user}/reset-password', [UserController::class, 'resetPassword'])
                ->name('users.reset-password');
        });

        // Gestión de voluntarios: Super Administrador, Administrador y Personal administrativo.
        Route::middleware([
            'role:Super Administrador,Administrador,Personal administrativo'
        ])->group(function () {
            Route::get('/volunteers', [VolunteerController::class, 'index'])
                ->name('volunteers.index');

            Route::post('/volunteers/individuals', [VolunteerController::class, 'storeIndividuals'])
                ->name('volunteers.individuals.store');

            Route::post('/volunteers/organizations', [VolunteerController::class, 'storeOrganization'])
                ->name('volunteers.organizations.store');

            Route::get('/volunteers/history', [VolunteerController::class, 'history'])
                ->name('volunteers.history');
        });

        // Personal administrativo: Super Administrador y Administrador.
        Route::middleware([
            'role:Super Administrador,Administrador'
        ])->group(function () {
            Route::resource('administrative-staff', AdministrativeStaffController::class)
                ->except(['show', 'destroy'])
                ->names('personal.administrative-staff')
                ->parameters(['administrative-staff' => 'administrativeStaff']);
        });

        // Servicio social: Super Administrador, Administrador y Personal administrativo.
        Route::middleware([
            'role:Super Administrador,Administrador,Personal administrativo'
        ])->group(function () {
            Route::resource('social-service', SocialServiceStudentController::class)
                ->except(['show', 'destroy'])
                ->names('personal.social-service')
                ->parameters(['social-service' => 'socialServiceStudent']);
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

            // Catálogo de parentescos
            Route::get('/guests/kinship-types', [GuestController::class, 'kinshipTypes'])
                ->middleware('role:Super Administrador,Consulta')
                ->name('guests.kinship-types');

            Route::post('/guests/kinship-types', [GuestController::class, 'storeKinshipType'])
                ->middleware('role:Super Administrador,Consulta')
                ->name('guests.kinship-types.store');

            Route::patch('/guests/kinship-types/{kinshipType}/status', [GuestController::class, 'changeKinshipTypeStatus'])
                ->middleware('role:Super Administrador,Consulta')
                ->name('guests.kinship-types.change-status');

            Route::get('/guests/{guest}', [GuestController::class, 'show'])
                ->name('guests.show');

            Route::get('/guests/{guest}/edit', [GuestController::class, 'edit'])
                ->name('guests.edit');

            Route::put('/guests/{guest}', [GuestController::class, 'update'])
                ->name('guests.update');

            Route::patch('/guests/{guest}/status', [GuestController::class, 'changeStatus'])
                ->name('guests.change-status');

            Route::post('/guests/{guest}/relationships', [GuestController::class, 'storeRelationship'])
                ->name('guests.relationships.store');
            
            Route::post('/guests/{guest}/attendances', [GuestController::class, 'storeAttendance'])
                ->name('guests.attendances.store');
            
            Route::patch('/guests/{guest}/attendances/{attendance}/cancel', [GuestController::class, 'cancelAttendance'])
                ->name('guests.attendances.cancel');

            Route::patch('/guests/{guest}/attendances/{attendance}', [GuestController::class, 'updateAttendance'])
                ->name('guests.attendances.update');


            //Incidentes de invitados

            //Reportar un incidente para un invitado específico
            Route::get('/guests/{guest}/incidents/create', [GuestIncidentController::class, 'create'])
                ->name('guests.incidents.create');

            Route::post('/guests/{guest}/incidents', [GuestIncidentController::class, 'store'])
                ->name('guests.incidents.store');
        });

        //Métricas y reportes: acceso para Super admin, admin y personal administrativo.
        Route::middleware([
            'role:Super Administrador,Administrador,Personal administrativo'
        ])->group(function () {
            Route::get('/operations', [OperationController::class, 'index'])
                ->name('operations.index');

            Route::get('/operations/incidents', [GuestIncidentController::class, 'index'])
                ->name('operations.incidents.index');

            Route::get('/operations/metrics/export', [OperationController::class, 'exportMetrics'])
                ->name('operations.metrics.export');
        });

    });

});
