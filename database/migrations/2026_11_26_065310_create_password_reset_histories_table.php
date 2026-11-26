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
        Schema::create('password_reset_histories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('realizado_por')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->dateTime('fecha_hora');

            $table->string('resultado', 20);

            $table->boolean('contraseña_temporal_generada');

            $table->timestamp('created_at')->nullable();

            $table->index(['user_id', 'fecha_hora']);
            $table->index('resultado');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('password_reset_histories');
    }
};