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
        Schema::create('compras', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('producto_id');
            $table->string('payment_id')->nullable(); // ID de pago de MercadoPago
            $table->string('status')->default('pending')->nullable(); // pending, approved, rejected, cancelled
            $table->decimal('amount', 10, 2)->nullable(); // Monto de la compra
            $table->string('currency', 3)->default('ARS')->nullable(); // Moneda
            $table->text('description')->nullable(); // Descripción de la compra
            $table->json('payment_data')->nullable(); // Datos adicionales del pago
            $table->timestamps();
            
            // Claves foráneas
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('producto_id')->references('id')->on('productos')->onDelete('cascade');
            
            // Índices
            $table->index(['user_id', 'status']);
            $table->index('payment_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('compras');
    }
};
