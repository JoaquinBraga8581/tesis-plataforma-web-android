<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Compra;
use App\Models\CursoAlumno;
use Illuminate\Support\Facades\Auth;

class ServicioController extends Controller
{
    public function show($id)
    {
        $producto = \App\Models\Producto::findOrFail($id);
        $user = Auth::user();
        
        // Verificar si el usuario ha comprado este producto
        $isPurchased = false;
        if ($user) {
            // Verificar en tabla de compras
            $compra = Compra::where('user_id', $user->id)
                            ->where('producto_id', $producto->id)
                            ->where('status', 'approved')
                            ->first();
            
            if ($compra) {
                $isPurchased = true;
            } else {
                // Verificar en tabla de curso_alumno (para compatibilidad)
                $cursoAlumno = CursoAlumno::where('idAlumno', $user->id)
                                           ->where('idCurso', $producto->id)
                                           ->first();
                if ($cursoAlumno) {
                    $isPurchased = true;
                }
            }
        }
        
        $cursosAdquiridos = $user ? $user->cursos->pluck('productoAsociado')->toArray() : [];
        return view('producto', compact('producto', 'cursosAdquiridos', 'isPurchased'));
    }
    
    public function servicios() {
        $productos = Producto::all();
        $mitad = ceil($productos->count() / 2);
        $productosIzquierda = $productos->slice(0, $mitad);
        $productosDerecha = $productos->slice($mitad);
        
        $user = Auth::user();
        
        // Obtener productos comprados por el usuario
        $productosComprados = [];
        if ($user) {
            // Verificar en tabla de compras
            $compras = Compra::where('user_id', $user->id)
                             ->where('status', 'approved')
                             ->pluck('producto_id')
                             ->toArray();
            
            // Verificar en tabla de curso_alumno (para compatibilidad)
            $cursosAlumno = CursoAlumno::where('idAlumno', $user->id)
                                       ->pluck('idCurso')
                                       ->toArray();
            
            $productosComprados = array_merge($compras, $cursosAlumno);
        }
        
        $cursosAdquiridos = $user ? $user->cursos->pluck('id')->toArray() : [];
        return view('servicios', compact('productosDerecha','productosIzquierda', 'cursosAdquiridos', 'productosComprados'));
    }

    public function getAllProductos()
    {
        return response()->json(Producto::all());
    }

}   