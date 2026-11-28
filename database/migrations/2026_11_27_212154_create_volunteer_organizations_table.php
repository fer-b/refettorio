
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
        Schema::create('volunteer_organizations', function (Blueprint $table) {
            $table->id();

            $table->string('nombre_organizacion');
            $table->string('razon_social');

            $table->unsignedInteger('total_voluntarios');
            $table->unsignedInteger('comen_aqui');
            $table->unsignedInteger('para_llevar');

            $table->date('fecha');

            $table->foreignId('registrado_por')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();

            $table->index('fecha');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('volunteer_organizations');
    }
};
