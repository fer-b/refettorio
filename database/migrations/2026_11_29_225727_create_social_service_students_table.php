<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('social_service_students', function (Blueprint $table) {
            $table->id();
            $table->string('paternal_surname', 100);
            $table->string('maternal_surname', 100)->nullable();
            $table->string('first_names', 150);
            $table->string('phone', 20)->nullable();
            $table->string('email')->nullable();
            $table->string('institution');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('task');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('social_service_students');
    }
};