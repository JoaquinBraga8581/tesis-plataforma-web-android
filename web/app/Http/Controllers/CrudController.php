<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Rol;
use App\Models\Nacionalidad;
use App\Models\Curso;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Clase;
use Illuminate\Support\Facades\Hash;
use Cloudinary\Cloudinary;  

class CrudController extends Controller
{
    public function index()
    {
        $usuarios = User::with('rolNombre')->get();
        $roles = Rol::all();
        $nacionalidades = Nacionalidad::all();
        $cursos = Curso::with(['clases', 'users'])->get();
        $productos = Producto::all();
        $categorias = Categoria::all();
        
        return view('abm', compact('usuarios', 'roles', 'nacionalidades', 'cursos', 'productos', 'categorias'));
    }

    // ==== MÉTODOS AJAX PARA GESTIÓN DE CLASES Y USUARIOS ====
    
    /**
     * Get classes for a specific course (AJAX)
     */
public function getClasesCurso($cursoId)
{
    try {
        $curso = Curso::with(['clases' => function($query) {
            $query->orderBy('nro', 'asc');
        }])->findOrFail($cursoId);
        
        return response()->json([
            'success' => true,
            'clases' => $curso->clases
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error al cargar las clases'
        ]);
    }
}

    /**
     * Get users for a specific course (AJAX)
     */
    public function getUsuariosCurso($cursoId)
    {
        try {
            $curso = Curso::with('users')->findOrFail($cursoId);
            return response()->json([
                'success' => true,
                'usuarios' => $curso->users
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar los usuarios'
            ]);
        }
    }

    /**
     * Store a newly created class (AJAX)
     */


    public function storeClase(Request $request)
    {
        try {
            $request->validate([
        'nombre' => 'required|string',
        'nro' => 'integer',
        'descripcion' => 'nullable|string',
        'fechaClase' => 'required|date',
        'horaClase' => 'required|date_format:H:i', // Validar formato de hora
        'zoom_url' => 'nullable|url',
        'pdf_url' => 'nullable|url',
        'idCurso' => 'required|exists:cursos,id',
            ]);
            $clase = new Clase();
            $clase->nombre = $request->nombre;
                        $clase->nro = $request->nro;
            $clase->descripcion = $request->descripcion;
            $clase->fechaClase = $request->fechaClase;
           $clase->horaClase = $request->horaClase;
            $clase->zoom_url = $request->zoom_url;
            $clase->pdf_url = $request->pdf_url;
            $clase->idCurso = $request->idCurso;
            $clase->estado = '1';
            $clase->save();

            return response()->json([
                'success' => true,
                'message' => 'Clase creada exitosamente',
                'clase' => $clase
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear la clase: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Update the specified class (AJAX)
     */
    public function updateClase(Request $request, $id)
    {
        try {
            $request->validate([
                'nombre' => 'required|string|min:1',
                'nro' => 'integer',
                'descripcion' => 'nullable|string',
                'fechaClase' => 'nullable|date',
                'zoom_url' => 'nullable|url',
                'pdf_url' => 'nullable|url'
            ]);

            $clase = Clase::findOrFail($id);
            $clase->nombre = $request->nombre;
                        $clase->nro = $request->nro;

            $clase->descripcion = $request->descripcion;
            $clase->fechaClase = $request->fechaClase;
            $clase->zoom_url = $request->zoom_url;
            $clase->pdf_url = $request->pdf_url;
            $clase->save();

            

return response()->json([
                'success' => true,
                'message' => 'Clase actualizada exitosamente',
                'clase' => $clase
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar la clase: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Remove the specified class (AJAX)
     */
    public function destroyClase($id)
    {
        try {
            $clase = Clase::findOrFail($id);
            $clase->delete();

            return response()->json([
                'success' => true,
                'message' => 'Clase eliminada exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar la clase: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Assign user to course (AJAX)
     */


    public function asignarUsuarioACurso(Request $request)
    {
        try {
            $request->validate([
                'usuario_id' => 'required|exists:users,id',
                'idCurso' => 'required|exists:cursos,id'
            ]);

            $usuario = User::findOrFail($request->usuario_id);
            $curso = Curso::findOrFail($request->idCurso);

            // Verificar si ya está asignado
            if ($usuario->cursos()->where('idCurso', $request->idCurso)->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'El usuario ya está asignado a este curso.'
                ]);
            }

            $usuario->cursos()->attach($request->idCurso);

            return response()->json([
                'success' => true,
                'message' => 'Usuario asignado al curso exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                

'success' => false,
                'message' => 'Error al asignar usuario: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Remove user from course (AJAX)
     */
    public function removerUsuarioDeCurso(Request $request)
    {
        try {
            $request->validate([
                'usuario_id' => 'required|exists:users,id',
                'idCurso' => 'required|exists:cursos,id'
            ]);

            $usuario = User::findOrFail($request->usuario_id);
            $usuario->cursos()->detach($request->idCurso);

            return response()->json([
                'success' => true,
                'message' => 'Usuario removido del curso exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al remover usuario: ' . $e->getMessage()
            ]);
        }
    }

    // ==== MÉTODOS TRADICIONALES (mantener los existentes) ====


    
    public function updateCurso(Request $request, $id)
{
    try {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
$curso = Curso::findOrFail($id);
$curso->nombre = $request->nombre;
$curso->descripcion = $request->descripcion;

if ($request->hasFile('imagen')) {
    // Configurar Cloudinary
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

    // Si el curso ya tiene una imagen en Cloudinary, eliminarla
    if ($producto->imagen) {

        preg_match('/\/cursos\/([^\/]+)\.(jpg|jpeg|png|gif|webp)/', $producto->imagen, $matches);
        if (isset($matches[1])) {
            $publicId = 'cursos/' . $matches[1];
            try {
                $cloudinary->uploadApi()->destroy($publicId);
            } catch (\Exception $e) {
            }
        }
    }

    // Subir nueva imagen a Cloudinary
    $result = $cloudinary->uploadApi()->upload($request->file('imagen')->getRealPath(), [
        'folder' => 'cursos',
        'resource_type' => 'image'
    ]);

    // Guardar la URL segura de Cloudinary
    $producto->imagen = $result['secure_url'];
}

$curso->save();
        
        // CAMBIO: Devolver JSON en lugar de redirect
        return response()->json([
            'success' => true,
            'message' => 'Curso actualizado exitosamente'
        ], 200);
        
    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error de validación',
            'errors' => $e->errors()
        ], 422);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error al actualizar: ' . $e->getMessage()
        ], 500);
    }
}

public function destroyCurso($id)
{
    try {
        $curso = Curso::findOrFail($id);
        
        // Desasociar usuarios de la tabla pivot
        $curso->users()->detach();

        // Eliminar imagen si existe
        if ($curso->imagen) {
            $ruta = public_path($curso->imagen);
            if (file_exists($ruta)) {
                @unlink($ruta);
            }
        }

        // Eliminar curso (las clases se eliminan automáticamente por CASCADE)
        $curso->delete();
        
        return redirect()->route('abm')->with('success', 'Curso eliminado exitosamente');

    } catch (\Exception $e) {
        \Log::error('Error al eliminar curso: ' . $e->getMessage());
        return redirect()->route('abm')->with('error', 'Error al eliminar el curso: ' . $e->getMessage());
    }
}

    public function updateProducto(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $producto = Producto::findOrFail($id);
        $producto->nombre = $request->nombre;
        $producto->precio = $request->precio;

        if ($request->hasFile('imagen')) {
            if ($producto->imagen && file_exists(public_path($producto->imagen))) {
                unlink(public_path($producto->imagen));
            }

            $imagen = $request->file('imagen');
            $nombreImagen = time() . '_' . $imagen->getClientOriginalName();
            $rutaImagen = $imagen->storeAs('productos', $nombreImagen, 'public');
            $producto->imagen = 'storage/' . $rutaImagen;
        }

        $producto->save();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Producto actualizado exitosamente',
                'producto' => $producto
            ], 200);
        }

        return redirect()->back()->with('success', 'Producto actualizado exitosamente');
    }

    public function destroyProducto($id)
    {


        try {
            $producto = Producto::findOrFail($id);
            
            if ($producto->imagen && file_exists(public_path($producto->imagen))) {
                unlink(public_path($producto->imagen));
            }

            $producto->delete();
            return redirect()->route('abm')->with('success', 'Producto eliminado exitosamente');

        } catch (\Exception $e) {
            return redirect()->route('abm')->with('error', 'Error al eliminar el producto: ' . $e->getMessage());
        }
    }

public function updateUsuario(Request $request, $id)
{
    try {
        $request->validate([
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'telefono' => 'required|string|max:20',
            'rol' => 'required|exists:roles,id',
            'nacionalidad' => 'nullable|exists:nacionalidades,id',
            'password' => 'nullable|string|min:8',
            'imagen' => 'nullable|image|max:2048'  // Añadir validación de imagen
        ]);

        $usuario = User::findOrFail($id);
        $usuario->name = $request->name;
        $usuario->surname = $request->surname;
        $usuario->email = $request->email;
        $usuario->telefono = $request->telefono;
        $usuario->rol = $request->rol;  // Asegúrate que el campo en BD sea idRol
        $usuario->nacionalidad = $request->nacionalidad;  // Asegúrate que el campo en BD sea idNacionalidad

        if ($request->filled('password')) {
            $usuario->password = Hash::make($request->password);
        }

        // Manejar la imagen si se subió
        if ($request->hasFile('imagen')) {
            $imagen = $request->file('imagen');
            $nombreImagen = time() . '_' . $imagen->getClientOriginalName();
            $ruta = $imagen->storeAs('usuarios', $nombreImagen, 'public');
            $usuario->imagen = $ruta;
        }

        $usuario->save();

        // SIEMPRE devolver JSON (ya que ahora detectará AJAX correctamente)
        return response()->json([
            'success' => true,
            'message' => 'Usuario actualizado exitosamente',
            'usuario' => $usuario
        ], 200);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error de validación',
            'errors' => $e->errors()
        ], 422);
    } catch (\Exception $e) {
        \Log::error('Error actualizando usuario: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'message' => 'Error al actualizar usuario: ' . $e->getMessage()
        ], 500);
    }
}

    public function destroyUsuario($id)
    {
        try {
            $usuario = User::findOrFail($id);
            
            if (auth()->id() == $id) {
                return redirect()->route('abm')->with('error', 'No puedes eliminar tu propio usuario.');
            }

            $usuario->cursos()->detach();
            $usuario->delete();

            return redirect()->route('abm')->with('success', 'Usuario eliminado exitosamente');

        } catch (\Exception $e) {
            return redirect()->route('abm')->with('error', 'Error al eliminar el usuario: ' . $e->getMessage());
        }
    }
}