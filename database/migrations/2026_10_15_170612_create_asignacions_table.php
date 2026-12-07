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
        Schema::create('asignacions', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('colaborador_id')->constrained('colaboradors');
            $table->foreignId('equipo_id')->constrained('equipos');
            $table->date('fecha_asignacion')->nullable();
            $table->date('fecha_devolucion')->nullable();
            $table->text('observaciones')->nullable();
            $table->string('estado', 50)->default('Asignado');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asignacions');
    }
};
