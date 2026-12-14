<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Nacionalidad;

class NacionalidadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          {
        // Crear productos específicos con los valores proporcionados
        Nacionalidad::create([
            'nombre' => 'Argentina',

        ]);

        Nacionalidad::create([
            'nombre' => 'Uruguay',


        ]);
                Nacionalidad::create([
            'nombre' => 'Chile',


        ]);

 
    }
    }
}
