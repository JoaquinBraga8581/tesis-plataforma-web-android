<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Nacionalidad;
use App\Models\Rol;

class UsuarioController extends Controller
{
    // Mostrar todos los usuarios
public function index()
{
$usuarios = \App\Models\User::with(['rolNombre', 'nacionalidad'])->get();
    $roles = \App\Models\Rol::all();
    $nacionalidades = \App\Models\Nacionalidad::all();
    return view('abm', compact('usuarios', 'roles', 'nacionalidades'));
}

    // Mostrar formulario de creación
    public function create()
    {
        return view('usuarios.create');
    }

    // Guardar nuevo usuario
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'surname' => 'required|string|max:255',
                'email' => 'required|email|unique:users',
                'telefono' => 'nullable',
                'password' => 'required|string|min:6|confirmed',
                'rol' => 'required|integer',
                'nacionalidad' => 'nullable|integer',
            ]);

            $usuario = User::create([
                'name' => $validated['name'],
                'surname' => $validated['surname'],
                'email' => $validated['email'],
                'telefono' => $validated['telefono'] ?? null,
                'password' => bcrypt($validated['password']),
                'rol' => $validated['rol'],
                'nacionalidad' => $validated['nacionalidad'] ?? null,
            ]);

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Usuario creado correctamente',
                    'usuario' => $usuario
                ], 201);
            }

            return redirect()->route('usuarios.index')->with('success', 'Usuario creado correctamente');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error de validación',
                    'errors' => $e->errors()
                ], 422);
            }

            throw $e;
        }
    }

    // Mostrar formulario de edición
    public function edit($id)
    {
        $usuario = User::findOrFail($id);
        return view('usuarios.edit', compact('usuario'));
    }

    // Actualizar usuario
    public function update(Request $request, $id)
    {
        $usuario = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$usuario->id,
            'telefono' => 'required',
            'rol' => 'required|integer',
            'nacionalidad' => 'nullable|integer',
        ]);

        $usuario->update([
            'name' => $request->name,
            'surname' => $request->surname,
            'email' => $request->email,
            'telefono' => $request->telefono,
            'rol' => $request->rol,
            'nacionalidad' => $request->nacionalidad,
        ]);

        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado correctamente');
    }

    // Eliminar usuario
    public function destroy($id)
    {
        $usuario = User::findOrFail($id);
        $usuario->delete();

        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado correctamente');
    }
}