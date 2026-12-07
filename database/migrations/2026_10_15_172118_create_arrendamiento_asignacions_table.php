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
        Schema::create('arrendamiento_asignacions', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('arrendamiento_id')->constrained('arrendamientos');
            $table->foreignId('equipo_id')->constrained('equipos');
            $table->string('observaciones', 100);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('arrendamiento_asignacions');
    }
};
