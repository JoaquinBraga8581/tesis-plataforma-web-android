<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Cloudinary\Cloudinary;

// (optional) If Cloudinary SDK not available, this will throw; ensure composer package is installed

class PerfilController extends Controller
{
    
    public function perfil()
    {
        $user = Auth::user();
        return view('perfil', compact('user'));
    }

    public function edit()
    {
        $user = Auth::user();
        $nacionalidades = \App\Models\Nacionalidad::orderBy('nombre')->get();
        return view('perfil.edit', compact('user', 'nacionalidades'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'surname' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:50',
            'nacionalidad' => 'nullable|integer|exists:nacionalidades,id',
            'imagen' => 'sometimes|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $user->name = $request->input('name');
        $user->surname = $request->input('surname');
        $user->telefono = $request->input('telefono');
        $user->nacionalidad = $request->input('nacionalidad') ?: null;

        // Si se envió una imagen, subir a Cloudinary (igual que updatePhoto)
        if ($request->hasFile('imagen')) {
            try {
                $cloudinary = new Cloudinary([
                    'cloud' => [
                        'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
                        'api_key' => env('CLOUDINARY_KEY'),
                        'api_secret' => env('CLOUDINARY_SECRET'),
                    ],
                    'url' => ['secure' => true]
                ]);

                $result = $cloudinary->uploadApi()->upload($request->file('imagen')->getRealPath(), [
                    'folder' => 'usuarios',
                    'resource_type' => 'image'
                ]);

                $uploadedFileUrl = $result['secure_url'] ?? null;
                if ($uploadedFileUrl) {
                    $user->imagen = $uploadedFileUrl;
                }
            } catch (\Exception $e) {
                \Log::error('Error subiendo imagen en update perfil: ' . $e->getMessage());
                // no interrumpir la actualización por el error de la imagen
            }
        }

        $user->save();

        return redirect()->route('perfil')->with('mensaje', 'Perfil actualizado correctamente.');
    }

    /**
     * Update the authenticated user's profile photo using Cloudinary
     */
    public function updatePhoto(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'imagen' => 'required|image|mimes:jpeg,png,jpg,webp|max:4096',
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
                'folder' => 'usuarios',
                'resource_type' => 'image'
            ]);

            $uploadedFileUrl = $result['secure_url'] ?? null;
            if ($uploadedFileUrl) {
                $user->imagen = $uploadedFileUrl;
                $user->save();

                return response()->json([ 'success' => true, 'url' => $uploadedFileUrl ]);
            }

            return response()->json([ 'success' => false, 'message' => 'No se pudo obtener la URL de Cloudinary' ], 500);
        } catch (\Exception $e) {
            \Log::error('Error subiendo foto de perfil: ' . $e->getMessage());
            return response()->json([ 'success' => false, 'message' => $e->getMessage() ], 500);
        }
    }
}