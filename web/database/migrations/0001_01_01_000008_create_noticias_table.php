<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('noticias', function (Blueprint $table) {
            $table->id();
           $table->string('titulo');
$table->unsignedBigInteger('categoria')->default(1);
            $table->text('imagen');
            $table->string('descripcion');
            $table->text('url');

            $table->timestamps();
            $table->foreign('categoria')->references('id')->on('categorias');

        });
    }


    public function down(): void
    {
        Schema::dropIfExists('noticias');
    }
};
