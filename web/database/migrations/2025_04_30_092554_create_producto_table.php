<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id('id'); 
            $table->string('nombre'); 
            $table->unsignedBigInteger('categoria_id'); 
            $table->unsignedBigInteger('modalidad_id'); 
            $table->string('imagen'); 
            $table->float('precio'); 
            $table->integer('stock')->default(10); 
            $table->foreign('categoria_id')->references('id')->on('categorias')->onDelete('cascade');
            $table->foreign('modalidad_id')->references('id')->on('modalidades')->onDelete('cascade');
            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};