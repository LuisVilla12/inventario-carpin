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
        Schema::create('equipos', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('nombre', 50)->unique()->nullable();
            $table->string('numero_serie', 50)->nullable();
            $table->string('marca', 100);
            $table->string('modelo', 100);
            $table->integer('tipo');
            $table->string('procesador', 100);
            $table->integer('ram');
            $table->integer('tipo_ram')->nullable();
            $table->string('almacenamiento', 100)->nullable();
            $table->integer('almacenamiento_tipo')->nullable();
            $table->text('observaciones')->nullable();
            $table->year('fecha_compra')->nullable();
            $table->date('fecha_baja')->nullable();
            $table->string('proveedor', 100)->nullable();
            $table->string('factura', 100)->nullable();
            $table->integer('validado')->default(0);
            $table->integer('so')->default(11);
            $table->string('so_version', 100)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipos');
    }
};
