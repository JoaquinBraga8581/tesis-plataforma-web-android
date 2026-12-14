<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Estado;

class EstadoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          {
        Estado::create([
            'nombre' => 'Sin Empezar',

        ]);

        Estado::create([
            'nombre' => 'En Progreso',


        ]);

        Estado::create([
            'nombre' => 'Finalizado',


        ]);
    }
    }
}
