<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guest_relationships', function (Blueprint $table) {
            $table->id();

            $table->foreignId('guest_id')
                ->constrained('guests')
                ->cascadeOnDelete();

            $table->foreignId('related_guest_id')
                ->constrained('guests')
                ->cascadeOnDelete();

            $table->foreignId('kinship_type_id')
                ->constrained('kinship_types')
                ->restrictOnDelete();

            $table->timestamps();

            $table->unique(
                ['guest_id', 'related_guest_id', 'kinship_type_id'],
                'guest_relationships_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guest_relationships');
    }
};