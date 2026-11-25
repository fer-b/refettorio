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
            ['descripcion' => 'Control absoluto del sistema, incluyendo la administración de usuarios, roles, permisos y módulos institucionales.']
        );

        Role::updateOrCreate(
            ['nombre' => 'Administrador'],
            ['descripcion' => 'Acceso completo a la gestión y configuración del sistema.']
        );

        Role::updateOrCreate(
            ['nombre' => 'Personal administrativo'],
            ['descripcion' => 'Acceso a los módulos de gestión institucional autorizados.']
        );

        Role::updateOrCreate(
            ['nombre' => 'Consulta'],
            ['descripcion' => 'Acceso a los módulos de consulta autorizados, incluyendo el registro de invitados y comensales.']
        );
    }
}
