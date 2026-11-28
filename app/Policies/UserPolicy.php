<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Determinar si el usuario puede consultar la lista de cuentas.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role->nombre, [
            'Super Administrador',
            'Administrador',
        ], true);
    }

    /**
     * Determinar si puede consultar una cuenta específica.
     */
    public function view(User $user, User $target): bool
    {
        $role = $user->role->nombre;
        $targetRole = $target->role->nombre;

        if ($user->is($target)) {
            return true;
        }

        if ($role === 'Super Administrador') {
            return true;
        }

        if ($role === 'Administrador') {
            return in_array($targetRole, [
                'Personal administrativo',
                'Consulta',
            ], true);
        }

        return false;
    }

    /**
     * Determinar si puede crear cuentas.
     */
    public function create(User $user): bool
    {
        return in_array($user->role->nombre, [
            'Super Administrador',
            'Administrador',
        ], true);
    }

    /**
     * Determinar si puede modificar una cuenta.
     */
    public function update(User $user, User $target): bool
    {
        // Nadie puede modificar la cuenta del Super Administrador.
        if ($target->role->nombre === 'Super Administrador') {
            return false;
        }

        // Nadie puede modificar su propia cuenta desde la gestión de usuarios.
        if ($user->is($target)) {
            return false;
        }

        // El Super Administrador puede modificar las demás cuentas.
        if ($user->role->nombre === 'Super Administrador') {
            return true;
        }

        // El Administrador solo puede modificar roles operativos.
        if ($user->role->nombre === 'Administrador') {
            return in_array($target->role->nombre, [
                'Personal administrativo',
                'Consulta',
            ], true);
        }

        return false;
    }

    /**
     * Determinar si puede cambiar el estado de una cuenta.
     */
    public function changeStatus(User $user, User $target): bool
    {
        // Nadie puede cambiar el estado del Super Administrador.
        if ($target->role->nombre === 'Super Administrador') {
            return false;
        }

        // Nadie puede cambiar su propio estado.
        if ($user->is($target)) {
            return false;
        }

        // El Super Administrador puede cambiar las demás cuentas.
        if ($user->role->nombre === 'Super Administrador') {
            return true;
        }

        // El Administrador solo puede cambiar cuentas operativas.
        if ($user->role->nombre === 'Administrador') {
            return in_array($target->role->nombre, [
                'Personal administrativo',
                'Consulta',
            ], true);
        }

        return false;
    }

    /**
     * Determinar si puede asignar un rol a otra cuenta.
     */
    public function assignRole(User $user, User $target, string $roleName): bool
    {
        // Nadie puede modificar el rol del Super Administrador.
        if ($target->role->nombre === 'Super Administrador') {
            return false;
        }

        // Nadie puede cambiar su propio rol desde la gestión de usuarios.
        if ($user->is($target)) {
            return false;
        }

        // No se puede crear otro Super Administrador.
        if ($roleName === 'Super Administrador') {
            return false;
        }

        // El Super Administrador puede asignar los demás roles.
        if ($user->role->nombre === 'Super Administrador') {
            return in_array($roleName, [
                'Administrador',
                'Personal administrativo',
                'Consulta',
            ], true);
        }

        // El Administrador solo puede asignar roles operativos.
        if ($user->role->nombre === 'Administrador') {
            return in_array($target->role->nombre, [
                'Personal administrativo',
                'Consulta',
            ], true) && in_array($roleName, [
                'Personal administrativo',
                'Consulta',
            ], true);
        }

        return false;
    }

        /**
     * Determinar si puede restablecer la contraseña de una cuenta.
     */
    public function resetPassword(User $user, User $target): bool
    {
        // Nadie puede restablecer la contraseña del Super Administrador.
        if ($target->role->nombre === 'Super Administrador') {
            return false;
        }

        // Nadie puede restablecer su propia contraseña desde la gestión de usuarios.
        if ($user->is($target)) {
            return false;
        }

        // El Super Administrador puede restablecer las demás cuentas.
        if ($user->role->nombre === 'Super Administrador') {
            return true;
        }

        // El Administrador solo puede restablecer cuentas operativas.
        if ($user->role->nombre === 'Administrador') {
            return in_array($target->role->nombre, [
                'Personal administrativo',
                'Consulta',
            ], true);
        }

        return false;
    }
}
