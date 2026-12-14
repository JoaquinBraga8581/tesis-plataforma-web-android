<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cursos', function (Blueprint $table) {
            $table->id('id'); 
            $table->string('descripcion'); 
            $table->dateTime('fechaInicio');
            $table->dateTime('fechaFin');
            $table->time('horaCurso');
            $table->Integer('productoAsociado');
            $table->unsignedBigInteger('estado')->default(0); 
            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cursos');
    }
};