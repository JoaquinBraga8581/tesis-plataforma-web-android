<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite; // ⬅️ CORREGIR ESTA LÍNEA
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        \Log::info('Redirigiendo a Google para autenticación.');
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        \Log::info('Entrando a handleGoogleCallback.');

        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
            \Log::info('Datos recibidos de Google:', [
                'id' => $googleUser->getId(),
                'email' => $googleUser->getEmail(),
                'name' => $googleUser->getName(),
            ]);

            $fullName = $googleUser->getName() ?? $googleUser->getNickname();
            $nameParts = explode(' ', $fullName, 2);
            $name = $nameParts[0] ?? $fullName;
            $surname = $nameParts[1] ?? '';

            $user = User::firstOrCreate(
                ['email' => $googleUser->getEmail()],
                [
                    'name' => $name,
                    'surname' => $surname,
                    'email' => $googleUser->getEmail(),
                    'password' => bcrypt(Str::random(16)),
                    'email_verified_at' => now(), // ⬅️ AGREGAR ESTO
                ]
            );
            
            \Log::info('Usuario encontrado o creado:', ['user_id' => $user->id]);

            Auth::login($user, true);
            \Log::info('Usuario autenticado y logueado.', ['user_id' => $user->id]);

            return redirect('/campus')->with('mensaje', '¡Bienvenido!'); // ⬅️ CAMBIAR RUTA

        } catch (\Exception $e) {
            \Log::error('Error en Google OAuth: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            return redirect('/login')->with('mensaje', 'Error autenticando con Google: ' . $e->getMessage());
        }
    }
}
