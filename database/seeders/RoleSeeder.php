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
            ['nombre' => 'Administrador'],
            ['descripcion' => 'Acceso completo a la gestión y configuración del sistema.']
        );

        Role::updateOrCreate(
            ['nombre' => 'Personal administrativo'],
            ['descripcion' => 'Acceso a los módulos de gestión institucional autorizados.']
        );

        Role::updateOrCreate(
            ['nombre' => 'Consulta'],
            ['descripcion' => 'Acceso de solo lectura a la información y los reportes autorizados.']
        );
    }
}
