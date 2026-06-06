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
    Schema::create('logs', function (Blueprint $table) {
        $table->id();
        $table->string('user_name');   // Quién lo hizo
        $table->string('user_role');   // Qué rol tenía
        $table->string('action');      // Qué acción hizo (ej: "Subió un documento")
        $table->text('description');   // Detalle (ej: "Nombre del archivo: planificacion.pdf")
        $table->timestamps();          // Esto nos da la fecha y hora exacta de forma automática
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('logs');
    }
};
