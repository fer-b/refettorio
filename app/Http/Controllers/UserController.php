<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\ActivityLog;
use App\Models\UserRoleHistory;
use App\Models\UserStatusHistory;
use Illuminate\Validation\ValidationException;
use App\Models\PasswordResetHistory;

class UserController extends Controller
{
    /**
     * Mostrar las cuentas autorizadas para el usuario actual.
     */
    public function index(Request $request)
    {
        Gate::authorize('viewAny', User::class);

        $query = User::with('role')->orderBy('name');

        // Administrador solamente puede consultar cuentas operativas.
        if (auth()->user()->role->nombre === 'Administrador') {
            $query->where(function ($userQuery) {
                $userQuery->where('id', auth()->id())
                    ->orWhereHas('role', function ($roleQuery) {
                        $roleQuery->whereIn('nombre', [
                            'Personal administrativo',
                            'Consulta',
                        ]);
                    });
            });
        }

        // Buscar por nombre, nombre de usuario o correo electrónico.
        $search = trim((string) $request->query('search', ''));

        if ($search !== '') {
            $query->where(function ($searchQuery) use ($search) {
                $searchQuery->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->get();

        return view('users.index', compact('users', 'search'));
    }

    /**
     * Mostrar el formulario de creación.
     */
    public function create()
    {
        Gate::authorize('create', User::class);

        $actorRole = auth()->user()->role->nombre;

        $allowedRoles = $actorRole === 'Super Administrador'
            ? ['Administrador', 'Personal administrativo', 'Consulta']
            : ['Personal administrativo', 'Consulta'];

        $roles = Role::whereIn('nombre', $allowedRoles)
            ->orderBy('id')
            ->get();

        return view('users.create', compact('roles'));
    }

    /**
     * Guardar una nueva cuenta.
     */
    public function store(Request $request)
{
    Gate::authorize('create', User::class);

    $request->merge([
        'username' => Str::lower(trim((string) $request->input('username'))),
    ]);

    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'username' => ['required', 'string', 'max:50', 'unique:users,username'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'role_id' => ['required', 'exists:roles,id'],
        'fecha_inicio_vigencia' => ['required', 'date'],
        'fecha_fin_vigencia' => [
            'nullable',
            'date',
            'after_or_equal:fecha_inicio_vigencia',
        ],
    ]);

    $role = Role::findOrFail($validated['role_id']);

    $actor = auth()->user();
    $actorRole = $actor->role->nombre;

    $allowedRoles = $actorRole === 'Super Administrador'
        ? ['Administrador', 'Personal administrativo', 'Consulta']
        : ['Personal administrativo', 'Consulta'];

    abort_unless(
        in_array($role->nombre, $allowedRoles, true),
        403,
        'No tienes permiso para asignar ese rol.'
    );

    if (
        in_array($role->nombre, ['Personal administrativo', 'Consulta'], true)
        && empty($validated['fecha_fin_vigencia'])
    ) {
        throw ValidationException::withMessages([
            'fecha_fin_vigencia' => 'La fecha de fin de vigencia es obligatoria para este rol.',
        ]);
    }

    do {
        $temporaryPassword = Str::password(16);
    } while (
        ! preg_match('/[a-z]/', $temporaryPassword)
        || ! preg_match('/[A-Z]/', $temporaryPassword)
    );
    $now = now();

    DB::transaction(function () use (
        $validated,
        $role,
        $actor,
        $temporaryPassword,
        $now,
        $request
    ) {
        $user = new User();

        $user->name = $validated['name'];
        $user->username = $validated['username'];
        $user->email = $validated['email'];
        $user->password = Hash::make($temporaryPassword);
        $user->estado = 'Activa';
        $user->fecha_inicio_vigencia = $validated['fecha_inicio_vigencia'];
        $user->fecha_fin_vigencia = $validated['fecha_fin_vigencia'] ?? null;
        $user->debe_cambiar_password = true;
        $user->password_temporal_expira_at = $now->copy()->addHours(24);

        $user->role()->associate($role);
        $user->save();

        UserRoleHistory::create([
            'user_id' => $user->id,
            'role_id' => $role->id,
            'realizado_por' => $actor->id,
            'fecha_inicio' => $now,
            'fecha_fin' => null,
            'motivo' => 'Asignación inicial al crear la cuenta.',
        ]);

        UserStatusHistory::create([
            'user_id' => $user->id,
            'estado_anterior' => null,
            'estado_nuevo' => 'Activa',
            'motivo' => 'Estado inicial al crear la cuenta.',
            'realizado_por' => $actor->id,
            'fecha_hora' => $now,
            'fecha_inicio_anterior' => null,
            'fecha_fin_anterior' => null,
            'fecha_inicio_nueva' => $validated['fecha_inicio_vigencia'],
            'fecha_fin_nueva' => $validated['fecha_fin_vigencia'] ?? null,
        ]);

        ActivityLog::create([
            'user_id' => $actor->id,
            'accion' => 'crear_usuario',
            'descripcion' => "Se creó la cuenta {$user->username} con el rol {$role->nombre}.",
            'modulo' => 'Usuarios',
            'resultado' => 'Exitoso',
            'fecha_hora' => $now,
            'ip_address' => $request->ip(),
        ]);
    });

    return redirect()
        ->route('users.index')
        ->with('success', 'Usuario creado correctamente.')
        ->with('temporary_password', $temporaryPassword);
}

    /**
     * Mostrar el formulario de edición.
     */
    public function edit(User $user)
    {
        Gate::authorize('update', $user);

        $actorRole = auth()->user()->role->nombre;

        $allowedRoles = $actorRole === 'Super Administrador'
            ? ['Administrador', 'Personal administrativo', 'Consulta']
            : ['Personal administrativo', 'Consulta'];

        $roles = Role::whereIn('nombre', $allowedRoles)
            ->orderBy('id')
            ->get();

        return view('users.edit', compact('user', 'roles'));
    }

    /**
     * Actualizar una cuenta.
     */
    public function update(Request $request, User $user)
    {
        Gate::authorize('update', $user);

        $request->merge([
            'username' => Str::lower(trim((string) $request->input('username'))),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'required',
                'string',
                'max:50',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role_id' => ['required', 'exists:roles,id'],
            'fecha_inicio_vigencia' => ['required', 'date'],
            'fecha_fin_vigencia' => [
                'nullable',
                'date',
                'after_or_equal:fecha_inicio_vigencia',
            ],
        ]);

        $role = Role::findOrFail($validated['role_id']);

        $roleChanged = (int) $user->role_id !== (int) $role->id;

        if ($roleChanged) {
            Gate::authorize('assignRole', [$user, $role->nombre]);
        }

        if (
            in_array($role->nombre, [
                'Personal administrativo',
                'Consulta',
            ], true)
            && empty($validated['fecha_fin_vigencia'])
        ) {
            throw ValidationException::withMessages([
                'fecha_fin_vigencia' => 'La fecha de fin de vigencia es obligatoria para este rol.',
            ]);
        }

        $oldStartDate = $user->fecha_inicio_vigencia?->format('Y-m-d');
        $oldEndDate = $user->fecha_fin_vigencia?->format('Y-m-d');

        $newStartDate = $validated['fecha_inicio_vigencia'];
        $newEndDate = $validated['fecha_fin_vigencia'] ?? null;

        $validityChanged =
            $oldStartDate !== $newStartDate
            || $oldEndDate !== $newEndDate;

        $actor = auth()->user();
        $now = now();

        DB::transaction(function () use (
            $user,
            $validated,
            $role,
            $roleChanged,
            $validityChanged,
            $oldStartDate,
            $oldEndDate,
            $newStartDate,
            $newEndDate,
            $actor,
            $now,
            $request
        ) {
            $user->name = $validated['name'];
            $user->username = $validated['username'];
            $user->email = $validated['email'];
            $user->fecha_inicio_vigencia = $newStartDate;
            $user->fecha_fin_vigencia = $newEndDate;

            if ($roleChanged) {
                $user->role()->associate($role);
            }

            $user->save();

            if ($roleChanged) {
                $currentHistory = UserRoleHistory::where('user_id', $user->id)
                    ->whereNull('fecha_fin')
                    ->latest('fecha_inicio')
                    ->first();

                if ($currentHistory) {
                    $currentHistory->update([
                        'fecha_fin' => $now,
                    ]);
                }

                UserRoleHistory::create([
                    'user_id' => $user->id,
                    'role_id' => $role->id,
                    'realizado_por' => $actor->id,
                    'fecha_inicio' => $now,
                    'fecha_fin' => null,
                    'motivo' => 'Cambio de rol desde la gestión de usuarios.',
                ]);
            }

            if ($validityChanged) {
                UserStatusHistory::create([
                    'user_id' => $user->id,
                    'estado_anterior' => $user->estado,
                    'estado_nuevo' => $user->estado,
                    'motivo' => 'Modificación de la vigencia de la cuenta.',
                    'realizado_por' => $actor->id,
                    'fecha_hora' => $now,
                    'fecha_inicio_anterior' => $oldStartDate,
                    'fecha_fin_anterior' => $oldEndDate,
                    'fecha_inicio_nueva' => $newStartDate,
                    'fecha_fin_nueva' => $newEndDate,
                ]);
            }

            ActivityLog::create([
                'user_id' => $actor->id,
                'accion' => 'actualizar_usuario',
                'descripcion' => "Se actualizó la cuenta {$user->username}.",
                'modulo' => 'Usuarios',
                'resultado' => 'Exitoso',
                'fecha_hora' => $now,
                'ip_address' => $request->ip(),
            ]);
        });

        return redirect()
            ->route('users.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }

    /**
     * Activar o inactivar una cuenta de usuario.
     */
    public function changeStatus(Request $request, User $user)
    {
        Gate::authorize('changeStatus', $user);

        $newStatus = $user->estado === 'Activa'
            ? 'Inactiva'
            : 'Activa';

        if (
            $newStatus === 'Activa'
            && $user->fecha_fin_vigencia
            && $user->fecha_fin_vigencia->isBefore(today())
        ) {
            throw ValidationException::withMessages([
                'estado' => 'No se puede activar una cuenta cuya vigencia ha terminado.',
            ]);
        }

        $actor = auth()->user();
        $now = now();

        DB::transaction(function () use ($user, $newStatus, $actor, $now, $request) {
            $oldStatus = $user->estado;

            $user->estado = $newStatus;
            $user->save();

            UserStatusHistory::create([
                'user_id' => $user->id,
                'estado_anterior' => $oldStatus,
                'estado_nuevo' => $newStatus,
                'motivo' => 'Cambio de estado desde la gestión de usuarios.',
                'realizado_por' => $actor->id,
                'fecha_hora' => $now,
                'fecha_inicio_anterior' => $user->fecha_inicio_vigencia,
                'fecha_fin_anterior' => $user->fecha_fin_vigencia,
                'fecha_inicio_nueva' => $user->fecha_inicio_vigencia,
                'fecha_fin_nueva' => $user->fecha_fin_vigencia,
            ]);

            ActivityLog::create([
                'user_id' => $actor->id,
                'accion' => 'cambiar_estado_usuario',
                'descripcion' => "Se cambió el estado de {$user->username} a {$newStatus}.",
                'modulo' => 'Usuarios',
                'resultado' => 'Exitoso',
                'fecha_hora' => $now,
                'ip_address' => $request->ip(),
            ]);
        });

        return redirect()
            ->route('users.index')
            ->with('success', "La cuenta {$user->username} ahora está {$newStatus}.");
    }

        /**
     * Restablecer la contraseña de una cuenta de usuario.
     */
    public function resetPassword(Request $request, User $user)
    {
        Gate::authorize('resetPassword', $user);

        do {
            $temporaryPassword = Str::password(16);
        } while (
            ! preg_match('/[a-z]/', $temporaryPassword)
            || ! preg_match('/[A-Z]/', $temporaryPassword)
        );

        $actor = auth()->user();
        $now = now();

        DB::transaction(function () use (
            $user,
            $actor,
            $now,
            $temporaryPassword,
            $request
        ) {
            $user->password = Hash::make($temporaryPassword);
            $user->debe_cambiar_password = true;
            $user->password_temporal_expira_at = $now->copy()->addHours(24);
            $user->save();

            PasswordResetHistory::create([
                'user_id' => $user->id,
                'realizado_por' => $actor->id,
                'fecha_hora' => $now,
                'resultado' => 'Exitoso',
                'contraseña_temporal_generada' => true,
            ]);

            ActivityLog::create([
                'user_id' => $actor->id,
                'accion' => 'restablecer_password_usuario',
                'descripcion' => "Se restableció la contraseña de {$user->username}.",
                'modulo' => 'Usuarios',
                'resultado' => 'Exitoso',
                'fecha_hora' => $now,
                'ip_address' => $request->ip(),
            ]);
        });

        return redirect()
            ->route('users.index')
            ->with('success', "Se restableció la contraseña de {$user->username}.")
            ->with('temporary_password', $temporaryPassword);
    }
}
