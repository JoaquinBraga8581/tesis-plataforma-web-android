<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Compra;
use App\Models\User;
use App\Models\Producto;
use App\Models\Curso;

class CompraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buscar el usuario a@a
        $user = User::where('email', 'a@a')->first();
        
        // Buscar el primer curso disponible (no el primer producto que es asesoramiento)
        $curso = Curso::first();
        
        if ($user && $curso) {
            // Buscar el producto asociado al curso
            $producto = Producto::where('id', $curso->productoAsociado)->first();
            
            if ($producto) {
                Compra::create([
                    'user_id' => $user->id,
                    'producto_id' => $producto->id,
                    'payment_id' => 'TEST_PAYMENT_001',
                    'status' => 'approved',
                    'amount' => 1.00,
                    'currency' => 'ARS',
                    'description' => 'Compra de prueba para usuario a@a - Curso: ' . $curso->nombre,
                    'payment_data' => [
                        'payment_method' => 'test',
                        'external_reference' => $user->id . '-' . $producto->id
                    ]
                ]);
            }
        }
    }
} 