<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Mostrar las cuentas autorizadas para el usuario actual.
     */
    public function index()
    {
        Gate::authorize('viewAny', User::class);

        $query = User::with('role')->orderBy('name');

        // Administrador solamente puede consultar cuentas operativas.
        if (auth()->user()->role->nombre === 'Administrador') {
            $query->whereHas('role', function ($roleQuery) {
                $roleQuery->whereIn('nombre', [
                    'Personal administrativo',
                    'Consulta',
                ]);
            });
        }

        $users = $query->get();

        return view('users.index', compact('users'));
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

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role_id' => ['required', 'exists:roles,id'],
        ]);

        $role = Role::findOrFail($validated['role_id']);

        $actorRole = auth()->user()->role->nombre;

        $allowedRoles = $actorRole === 'Super Administrador'
            ? ['Administrador', 'Personal administrativo', 'Consulta']
            : ['Personal administrativo', 'Consulta'];

        abort_unless(
            in_array($role->nombre, $allowedRoles, true),
            403,
            'No tienes permiso para asignar ese rol.'
        );

        $user = new User();
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->password = Hash::make($validated['password']);
        $user->role()->associate($role);
        $user->save();

        return redirect()
            ->route('users.index')
            ->with('success', 'Usuario creado correctamente.');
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

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role_id' => ['required', 'exists:roles,id'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $role = Role::findOrFail($validated['role_id']);

        Gate::authorize('assignRole', [$user, $role->nombre]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->role()->associate($role);
        $user->save();

        return redirect()
            ->route('users.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }

    /**
     * Eliminar una cuenta.
     */
    public function destroy(User $user)
    {
        Gate::authorize('delete', $user);

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'Usuario eliminado correctamente.');
    }
}
