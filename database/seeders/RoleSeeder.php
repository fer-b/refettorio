<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::updateOrCreate(
            ['nombre' => 'Super Administrador'],
            ['descripcion' => 'Administración general del sistema y control de todas sus funciones y cuentas de usuario.']
        );

        Role::updateOrCreate(
            ['nombre' => 'Administrador'],
            ['descripcion' => 'Administración de usuarios y acceso a las funciones de gestión institucional autorizadas.']
        );

        Role::updateOrCreate(
            ['nombre' => 'Personal administrativo'],
            ['descripcion' => 'Acceso a las funciones operativas y de gestión institucional autorizadas.']
        );

        Role::updateOrCreate(
            ['nombre' => 'Consulta'],
            ['descripcion' => 'Acceso a la consulta de información y a las funciones autorizadas, incluyendo el registro de invitados.']
        );
    }
}
