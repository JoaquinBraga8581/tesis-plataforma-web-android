<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Modalidad;

class ModalidadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          {
        Modalidad::create([
            'nombre' => 'Presencial',

        ]);

        Modalidad::create([
            'nombre' => 'Virtual',


        ]);
                Modalidad::create([
            'nombre' => 'Presencial y Virtual',


        ]); 
    }
    }
}
