<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('compras', function (Blueprint $table) {
            // Eliminar la clave foránea si existe
            $table->dropForeign(['producto_id']);
        });

        Schema::table('compras', function (Blueprint $table) {
            // Ahora sí podemos modificar producto_id a varchar
            $table->string('producto_id')->change();
            
            // Agregar columna payment_data si no existe
            if (!Schema::hasColumn('compras', 'payment_data')) {
                $table->json('payment_data')->nullable();
            }
            
            // Agregar índices útiles
            $table->index('producto_id');
            $table->index('user_id');
        });
    }

    public function down()
    {
        Schema::table('compras', function (Blueprint $table) {
            $table->dropColumn('payment_data');
            $table->bigInteger('producto_id')->unsigned()->change();
        });
    }
};
