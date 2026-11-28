<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guest_attendances', function (Blueprint $table) {
            $table->id();

            $table->foreignId('guest_id')
                ->constrained('guests')
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('guest_cycle_id')
                ->constrained('guest_cycles')
                ->restrictOnDelete();

            $table->dateTime('attended_at');
            $table->string('status', 20)->default('valid');

            $table->foreignId('modified_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->dateTime('cancelled_at')->nullable();
            $table->text('cancellation_reason')->nullable();

            $table->timestamps();

            $table->index(['guest_id', 'attended_at']);
            $table->index(['guest_cycle_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guest_attendances');
    }
};