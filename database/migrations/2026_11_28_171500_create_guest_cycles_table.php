<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guest_cycles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('guest_id')
                ->constrained('guests')
                ->restrictOnDelete();

            $table->unsignedInteger('cycle_number');
            $table->date('started_at')->nullable();
            $table->date('completed_at')->nullable();
            $table->date('pause_ends_at')->nullable();
            $table->string('status', 30)->default('active');

            $table->timestamps();

            $table->unique(['guest_id', 'cycle_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guest_cycles');
    }
};