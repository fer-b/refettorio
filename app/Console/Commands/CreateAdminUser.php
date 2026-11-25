<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'app:create-admin';

    /**
     * The console command description.
     */
    protected $description = 'Create the initial administrator account';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $role = Role::where('nombre', 'Administrador')->first();

        if (! $role) {
            $this->error('El rol Administrador no existe. Ejecuta primero el seeder de roles.');

            return self::FAILURE;
        }

        $name = $this->ask('Nombre del administrador');
        $email = $this->ask('Correo electrónico');
        $password = $this->secret('Contraseña');
        $passwordConfirmation = $this->secret('Confirma la contraseña');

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
        ], [
            'password.same' => 'Las contraseñas no coinciden.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
        ]);

        if ($password !== $passwordConfirmation) {
            $this->error('Las contraseñas no coinciden.');

            return self::FAILURE;
        }

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = new User();
        $user->name = $name;
        $user->email = $email;
        $user->password = Hash::make($password);
        $user->role()->associate($role);
        $user->save();

        $this->newLine();
        $this->info('La cuenta de administrador se creó correctamente.');

        return self::SUCCESS;
    }
}
