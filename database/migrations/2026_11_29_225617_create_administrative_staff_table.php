<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('administrative_staff', function (Blueprint $table) {
            $table->id();
            $table->string('paternal_surname', 100);
            $table->string('maternal_surname', 100)->nullable();
            $table->string('first_names', 150);
            $table->string('phone', 20)->nullable();
            $table->string('email')->nullable();
            $table->string('task');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('administrative_staff');
    }
};