<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Curso;
class CursoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          {
        // Crear productos específicos con los valores proporcionados
  

        Curso::create([
           'descripcion' => 'Presencial y Online',
            'fechaInicio' => '2025-05-01',
            'fechaFin' => '2025-06-01',
            'horaCurso' => '07:00',
  'productoAsociado'=> '2'
        ]);

        Curso::create([
             'descripcion' => 'Presencial y Online',
            'fechaInicio' => '2025-05-01',
            'fechaFin' => '2025-06-01',
            'horaCurso' => '12:00',
            'productoAsociado'=> '4'

        ]);
    }
    }
}
