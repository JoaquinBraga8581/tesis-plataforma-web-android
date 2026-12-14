<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Producto;
use App\Models\Noticia;
use App\Models\Categoria;
use App\Models\Modalidad;
use App\Models\Tipo;
use App\Models\Curso;
use App\Models\Clase; // AGREGAR - faltaba
use Carbon\Carbon; // AGREGAR - faltaba

use Cloudinary\Cloudinary;

class CrearController extends Controller
{
    public function crear($tipo = 'producto')
    {
        // QUITAR 'curso' ya que no quieres formulario para cursos
        if (!in_array($tipo, ['producto', 'noticia'])) {
            abort(404);
        }

        $categorias = Categoria::all();
        $modalidades = Modalidad::all();

        return view('crear', compact('categorias', 'tipo', 'modalidades'));
    }

    public function storeProducto(Request $request)
    {
        $request->validate([
            'titulo'    => 'required|string|max:255',
            'categoria' => 'nullable|integer|exists:categorias,id',
            'imagen'    => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'precio'    => 'nullable|numeric|min:0',
            'modalidad' => 'nullable|integer|exists:modalidades,id',
            'elementos' => 'required|json',
        ]);

        try {
            $elementos = json_decode($request->input('elementos'), true);

            if (!is_array($elementos)) {
                throw new \Exception('El campo elementos no contiene un JSON válido.');
            }

            \Log::info('Elementos recibidos:', $elementos);

            $cloudinary = new Cloudinary([
                'cloud' => [
                    'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
                    'api_key' => env('CLOUDINARY_KEY'),
                    'api_secret' => env('CLOUDINARY_SECRET'),
                ],
                'url' => [
                    'secure' => true
                ]
            ]);

            $result = $cloudinary->uploadApi()->upload($request->file('imagen')->getRealPath(), [
                'folder' => 'productos',
                'resource_type' => 'image'
            ]);

            $uploadedFileUrl = $result['secure_url'];

            $producto = Producto::create([
                'nombre'    => $request->titulo,
                'categoria_id' => $request->categoria,
                'imagen'    => $uploadedFileUrl,
                'precio'    => $request->precio,
                'modalidad_id' => $request->modalidad,
            ]);

            // CORREGIR: Lógica para crear curso automáticamente
            $categoria = Categoria::find($request->categoria);
            if ($categoria && strtolower($categoria->nombre) === 'curso') {
                $this->crearCurso($producto, $uploadedFileUrl);
                
                Noticia::create([
                    'titulo' => 'Nuevo Curso: ' . $request->titulo,
                    'categoria' => $request->categoria,
                    'imagen' => $uploadedFileUrl,
                    'url' => '/campus',
                    'descripcion' => 'Se ha creado un nuevo curso: ' . $request->titulo . '. ¡No te lo pierdas!',
                ]);
            }

            // CORREGIR: Lógica para asesoramiento (categoría ID 3)
            if($request->categoria == 3) {
                Noticia::create([
                    'titulo' => 'Hay un nuevo asesoramiento',
                    'categoria' => $request->categoria,
                    'imagen' => $uploadedFileUrl,
                    'url' => '/producto/' . $producto->id, // URL específica del producto
                    'descripcion' => 'Hemos publicado un nuevo asesoramiento: ' . $request->titulo . ', no te lo pierdas!',
                ]);
            }

            // CORREGIR: Agregar llaves faltantes para categoría 1
            if($request->categoria == 1) {
                // Lógica para Red Social si es necesario
            }

            $tipoMap = [
                'titulo'    => 1,
                'parrafo'   => 2,
                'seccion'   => 3,
                'espaciado' => 4,
            ];

            foreach ($elementos as $i => $elemento) {
                if (!is_array($elemento)) {
                    throw new \Exception("Elemento no es array en índice $i");
                }
                if (!array_key_exists('type', $elemento)) {
                    throw new \Exception("Falta key 'type' en elemento índice $i");
                }
                if (!array_key_exists('content', $elemento)) {
                    throw new \Exception("Falta key 'content' en elemento índice $i");
                }
                if (!array_key_exists('sectionContent', $elemento)) {
                    $elemento['sectionContent'] = null;
                }
                
                Tipo::create([
                    'tipo'    => $tipoMap[$elemento['type']] ?? 1,
                    'contenido'    => $elemento['content'],
                    'contenidoSeccion'  => $elemento['sectionContent'],
                    'producto_id'    => $producto->id,
                    'orden'    => $elemento['order'] ?? 0,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Producto guardado con éxito.' . ($categoria && strtolower($categoria->nombre) === 'curso' ? ' Se creó automáticamente el curso y la noticia.' : ''),
                'redirect' => route('servicios'),
            ]);
        } catch (\Exception $e) {
            \Log::error('Error guardando producto: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar producto: ' . $e->getMessage(),
            ], 500);
        }
    }

    // CORREGIR: Método crearCurso con parámetros correctos
    private function crearCurso($producto, $imagenUrl)
    {
        try {
            $curso = Curso::create([
                'nombre' => $producto->nombre, // CORREGIR: usar $producto
                'imagen' => $imagenUrl,
                'descripcion' => 'Curso: ' . $producto->nombre, // CORREGIR: usar $producto
                'fechaInicio' => now()->addDays(7), // CORREGIR: fechas por defecto
                'fechaFin' => now()->addDays(37), // CORREGIR: fechas por defecto (30 días después)
                'productoAsociado' => $producto->id, // CORREGIR: hora por defecto
                'horaCurso' => '19:00:00', // CORREGIR: hora por defecto
                'estado' => 1, 
            ]);

            // CORREGIR: Crear 8 clases semanales (no diarias)
            for ($i = 1; $i <= 8; $i++) {
                $fechaClase = Carbon::parse($curso->fechaInicio)->addWeeks($i - 1); // CORREGIR: semanas, no días
                
                Clase::create([
                    'nombre' => $i,
                    'descripcion' => "Clase " . $i . " de " . $curso->nombre, // CORREGIR: descripción dinámica
                    'idCurso' => $curso->id,
                    'fechaClase' => $fechaClase,
                    'horaClase' => $curso->horaCurso,
                    'estado' => 1,
                    'pdf_url' => "https://drive.google.com/file/d/1vkayV8gOshhYrT4fB4dEBw7Nm1VsACvG/preview",
                    'zoom_url' => "https://zoom.us/es/signin#/login", 
                ]);
            }

            \Log::info('Curso y clases creados automáticamente para producto: ' . $producto->nombre);
        } catch (\Exception $e) {
            \Log::error('Error creando curso automáticamente: ' . $e->getMessage());
        }
    }

    public function storeNoticia(Request $request)
    {
        $request->validate([
            'titulo'    => 'required|string|max:255',
            'categoria'    => 'nullable|integer|exists:categorias,id',
            'imagen'    => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'descripcion'  => 'required|string|max:1000',
            'url' => 'nullable|string|max:255',
        ]);

        try {
            $cloudinary = new Cloudinary([
                'cloud' => [
                    'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
                    'api_key' => env('CLOUDINARY_KEY'),
                    'api_secret' => env('CLOUDINARY_SECRET'),
                ],
                'url' => [
                    'secure' => true
                ]
            ]);

            $result = $cloudinary->uploadApi()->upload($request->file('imagen')->getRealPath(), [
                'folder' => 'noticias',
                'resource_type' => 'image'
            ]);

            $uploadedFileUrl = $result['secure_url'];

            Noticia::create([
                'titulo'    => $request->titulo,
                'categoria'   => $request->categoria,
                'imagen'    => $uploadedFileUrl,
                'url'    => $request->input('url', '/noticia'),
                'descripcion' => $request->descripcion,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Noticia guardada con éxito.',
                'redirect' => route('noticia'),
            ]);
        } catch (\Exception $e) {
            \Log::error('Error guardando noticia: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar noticia: ' . $e->getMessage(),
            ]);
        }
    }
}