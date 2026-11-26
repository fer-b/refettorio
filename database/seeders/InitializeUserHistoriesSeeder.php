<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class InitializeUserHistoriesSeeder extends Seeder
{
    /**
     * Initialize the role and status histories of existing users.
     */
    public function run(): void
    {
        DB::transaction(function () {
            // Prevent duplicate initialization.
            if (
                DB::table('user_role_histories')->exists() ||
                DB::table('user_status_histories')->exists()
            ) {
                throw new RuntimeException(
                    'Los historiales ya contienen registros. Se cancela la inicialización.'
                );
            }

            // Lock users while their initial histories are created.
            $usuarios = DB::table('users')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($usuarios->isEmpty()) {
                throw new RuntimeException(
                    'No existen usuarios para inicializar.'
                );
            }

            foreach ($usuarios as $usuario) {
                if ($usuario->role_id === null) {
                    throw new RuntimeException(
                        "El usuario ID {$usuario->id} no tiene un rol asignado."
                    );
                }
            }

            // Use one timestamp for the entire initialization.
            $fechaHora = now();

            foreach ($usuarios as $usuario) {
                DB::table('user_role_histories')->insert([
                    'user_id' => $usuario->id,
                    'role_id' => $usuario->role_id,
                    'realizado_por' => null,
                    'fecha_inicio' => $fechaHora,
                    'fecha_fin' => null,
                    'motivo' => 'Asignación inicial registrada durante la puesta en funcionamiento del módulo de usuarios.',
                    'created_at' => $fechaHora,
                ]);

                DB::table('user_status_histories')->insert([
                    'user_id' => $usuario->id,
                    'estado_anterior' => null,
                    'estado_nuevo' => $usuario->estado,
                    'motivo' => 'Estado inicial registrado durante la puesta en funcionamiento del módulo de usuarios.',
                    'realizado_por' => null,
                    'fecha_hora' => $fechaHora,
                    'fecha_inicio_anterior' => null,
                    'fecha_fin_anterior' => null,
                    'fecha_inicio_nueva' => $usuario->fecha_inicio_vigencia,
                    'fecha_fin_nueva' => $usuario->fecha_fin_vigencia,
                    'created_at' => $fechaHora,
                ]);
            }
        });
    }
}