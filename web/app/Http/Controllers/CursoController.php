<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Curso; 
use Illuminate\Support\Facades\Auth;

class CursoController extends Controller
{
    public function cursos() {
        $user = Auth::user();
        $cursos = $user->cursos()->with(['clases' => function($query) {
            $query->orderBy('nro', 'asc'); // Ordenar por número de clase
        }, 'producto'])->get();
        
        // Agregar el nombre del curso a cada clase
        foreach($cursos as $curso) {
            foreach($curso->clases as $clase) {
                $clase->curso_nombre = $curso->producto->nombre; // CORREGIR: usar producto->nombre
            }
        }
        
        return view('campus', compact('cursos'));
    }
    
    public function getAllProductos()
    {
        return response()->json(Curso::with('producto')->get());
    }
}