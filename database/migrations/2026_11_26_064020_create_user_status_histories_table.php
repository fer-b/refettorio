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
        Schema::create('user_status_histories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('estado_anterior', 20)->nullable();
            $table->string('estado_nuevo', 20);

            $table->text('motivo');

            $table->foreignId('realizado_por')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->dateTime('fecha_hora');

            $table->date('fecha_inicio_anterior')->nullable();
            $table->date('fecha_fin_anterior')->nullable();

            $table->date('fecha_inicio_nueva')->nullable();
            $table->date('fecha_fin_nueva')->nullable();

            $table->timestamp('created_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_status_histories');
    }
};