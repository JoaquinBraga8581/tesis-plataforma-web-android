<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('curso_alumno', function (Blueprint $table) {
            $table->id('id'); 
            $table->unsignedBigInteger('idAlumno')->nullable(false);
            $table->unsignedBigInteger('idCurso')->nullable(false);
            $table->dateTime('fechaInscripcion')->nullable(false);
            $table->timestamps(); 
            $table->foreign('idCurso')->references('id')->on('cursos')->onDelete('cascade');
            $table->foreign('idAlumno')->references('id')->on('users')->onDelete('cascade');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('curso_alumno');
        
    }
};