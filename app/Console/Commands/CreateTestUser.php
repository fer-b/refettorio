<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateTestUser extends Command
{
    protected $signature = 'app:create-test-user';

    protected $description = 'Create a test user with an institutional role';

    public function handle(): int
    {
        $roles = Role::whereIn('nombre', [
            'Personal administrativo',
            'Consulta',
        ])->pluck('nombre')->toArray();

        if (count($roles) !== 2) {
            $this->error('No se encontraron todos los roles necesarios.');

            return self::FAILURE;
        }

        $name = $this->ask('Nombre del usuario');
        $email = $this->ask('Correo electrónico');

        $roleName = $this->choice(
            'Selecciona el rol del usuario',
            $roles
        );

        $password = $this->secret('Contraseña');
        $passwordConfirmation = $this->secret('Confirma la contraseña');

        if ($password !== $passwordConfirmation) {
            $this->error('Las contraseñas no coinciden.');

            return self::FAILURE;
        }

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $passwordConfirmation,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'same:password_confirmation'],
            'password_confirmation' => ['required'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $role = Role::where('nombre', $roleName)->firstOrFail();

        $user = new User();
        $user->name = $name;
        $user->email = $email;
        $user->password = Hash::make($password);
        $user->role()->associate($role);
        $user->save();

        $this->newLine();
        $this->info('Usuario de prueba creado correctamente.');
        $this->line('Rol asignado: ' . $role->nombre);

        return self::SUCCESS;
    }
}
