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
        Schema::create('colaboradors', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('nombre', 100);
            $table->string('puesto',100)->nullable();
            $table->string('telefono',10)->nullable();
            $table->string('tipo',15)->nullable();
            $table->string('usuario',30)->nullable();
            $table->string('usuario_contrasena',30)->nullable();
            $table->string('correo_electronico',100 )->nullable();
            $table->string('correo_contrasena',100 )->nullable();
            $table->string('usuarioEK',100)->nullable();
            $table->string('usuarioEK_contrasena',100 )->nullable();
            $table->string('direccion',100)->nullable();
            $table->string('area',100)->nullable();
            $table->integer('validado')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('colaboradors');
    }
};
