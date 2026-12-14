<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clase', function (Blueprint $table) {
            $table->id('id'); 
            $table->string('nombre'); 
            $table->unsignedBigInteger('nro'); 
            $table->string('descripcion'); 
                        $table->string('pdf_url')->default(''); // Optional PDF URL
                        $table->string('zoom_url')->default(''); // Optional PDF URL
            $table->dateTime('fechaClase');
           $table->time('horaClase');
            $table->boolean('estado');
            $table->unsignedBigInteger('idCurso')->nullable(false);
            $table->timestamps(); 
            $table->foreign('idCurso')->references('id')->on('cursos')->onDelete('cascade');
            $table->string('grabacion')->nullable(); // URL o referencia a la grabación
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clase');
    }
};