<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Curso;
use Illuminate\Http\Request;

class CourseController extends Controller
{
public function index(Request $request)
{
    $user = $request->user();

    $courses = $user->cursos()
        ->with(['clases' => function($q) {
            $q->select('id', 'nombre', 'fechaClase as fecha', 'horaClase as hora', 'descripcion', 'idCurso','pdf_url','zoom_url', 'grabacion')
              ->orderBy('nro', 'asc');
        }, 'producto'])
        ->paginate(20);

    // Transformar los datos para la respuesta JSON
    $courses->getCollection()->transform(function($curso) {
        return [
            'id' => $curso->id,
            'name' => $curso->nombre,
            'description' => $curso->descripcion,
            'image_url' => $curso->imagen,
            'price' => 1,
            'startDate' => $curso->fechaInicio,
            'endDate' => $curso->fechaFin,
            'schedule' => $curso->horaCurso,
            'status' => $curso->estado,
            'associatedProduct' => $curso->productoAsociado,
            'created_at' => $curso->created_at,
            'updated_at' => $curso->updated_at,
            'clases' => $curso->clases,
            'producto' => $curso->producto
        ];
    });

    return response()->json([
        'success' => true,
        'data' => $courses
    ]);
}

    public function show($id)
    {
        $course = Curso::findOrFail($id);

        return response()->json([
            'success' => true,
            'course' => $course
        ]);
    }

    public function getVideos($id)
    {
        $course = Curso::findOrFail($id);
        $videos = $course->videos ?? [];

        return response()->json([
            'success' => true,
            'videos' => $videos
        ]);
    }

    public function getPdfs($id)
    {
        $course = Curso::findOrFail($id);
        $pdfs = $course->pdfs ?? [];

        return response()->json([
            'success' => true,
            'pdfs' => $pdfs
        ]);
    }
} 
