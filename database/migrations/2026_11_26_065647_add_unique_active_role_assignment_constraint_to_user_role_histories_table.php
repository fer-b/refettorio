<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('user_role_histories', function (Blueprint $table) {
            $table->unsignedBigInteger('usuario_con_rol_vigente')
                ->nullable()
                ->storedAs('CASE WHEN fecha_fin IS NULL THEN user_id ELSE NULL END');

            $table->unique(
                'usuario_con_rol_vigente',
                'user_role_histories_active_user_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_role_histories', function (Blueprint $table) {
            $table->dropUnique('user_role_histories_active_user_unique');
            $table->dropColumn('usuario_con_rol_vigente');
        });
    }
};