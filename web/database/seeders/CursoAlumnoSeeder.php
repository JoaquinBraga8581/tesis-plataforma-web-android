<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CursoAlumno;
use App\Models\User;
use App\Models\Curso;

class CursoAlumnoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buscar el usuario a@a
        $user = User::where('email', 'a@a')->first();
        
        $curso = Curso::first();
        
        if ($user && $curso) {
            CursoAlumno::create([
                'idAlumno' => $user->id,
                'idCurso' => $curso->id,
                'fechaInscripcion' => now(),
            ]);
        }
    }
}