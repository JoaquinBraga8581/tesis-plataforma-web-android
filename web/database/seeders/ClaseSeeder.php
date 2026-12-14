<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Curso;
use App\Models\Clase;
use Carbon\Carbon;

class ClaseSeeder extends Seeder
{
    public function run(): void
    {
        $cursos = Curso::all();
        
        foreach ($cursos as $index => $curso) {
            // Determinar el nombre según el índice del curso
            if ($index == 0) {
                $nombreClase = "Colorimetria";
                $descripcionBase = "Clase de colorimetría";
            } elseif ($index == 1) {
                $nombreClase = "Cuerpo y estilo";
                $descripcionBase = "Clase de cuerpo y estilo";
            } else {
                $nombreClase = "Clase General";
                $descripcionBase = "Clase";
            }
            
            // Por ejemplo, 8 clases por curso
            for ($i = 1; $i <= 8; $i++) {
                // La fecha de la clase es la fecha de inicio + $i días
                $fechaClase = Carbon::parse($curso->fechaInicio)->addDays($i);
                
                $clase = Clase::create([
                    'nombre' => $nombreClase,
                    'nro' => $i,
                    'descripcion' => $descripcionBase . " " . $i . " del curso " . $curso->nombre,
                    'idCurso' => $curso->id,
                    'fechaClase' => $fechaClase,
                    'horaClase' => $curso->horaCurso,
                    'estado' => 1,
                    'pdf_url' => "https://drive.google.com/file/d/1vkayV8gOshhYrT4fB4dEBw7Nm1VsACvG/preview",
                    'zoom_url' => "https://zoom.us/es/signin#/login", 
                    'grabacion' => "https://drive.google.com/file/d/1z88L-hHNCdobKiL1kxmB5jVoL9rd7FXX/view?t=3"
                ]);
            }
        }
    }
}