<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use App\Models\Compra;
use App\Models\CursoAlumno;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductoController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Obtener productos con información de compra
        $productos = Producto::select('id', 'nombre', 'imagen', 'precio', 'stock', 'categoria_id', 'modalidad_id')
                           ->get()
                           ->map(function ($producto) use ($user) {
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
                               
                               $producto->is_purchased = $isPurchased;
                               return $producto;
                           });

        return response()->json([
            'success' => true,
            'products' => [
                'data' => $productos,
                'total' => $productos->count(),
                'current_page' => 1,
                'per_page' => $productos->count(),
                'last_page' => 1
            ]
        ]);
    }

    public function purchase(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);

        // Aquí implementarías la lógica de compra
        // Por ejemplo, crear un registro en una tabla de purchases

        return response()->json([
            'success' => true,
            'message' => 'Purchase successful',
            'product' => $producto
        ]);
    }
}