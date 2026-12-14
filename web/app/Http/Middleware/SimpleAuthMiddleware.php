<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Laravel\Sanctum\PersonalAccessToken;

class SimpleAuthMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        Log::info('SimpleAuthMiddleware - Iniciando');
        
        // Verificar si hay token
        $token = $request->bearerToken();
        Log::info('SimpleAuthMiddleware - Token: ' . ($token ? 'PRESENTE' : 'AUSENTE'));
        
        if (!$token) {
            Log::info('SimpleAuthMiddleware - No hay token, continuando sin autenticación');
            return $next($request);
        }
        
        // Intentar autenticar con Sanctum
        try {
            // Buscar el token en la base de datos
            $accessToken = PersonalAccessToken::findToken($token);
            
            if ($accessToken) {
                $user = $accessToken->tokenable;
                
                // Establecer el usuario autenticado en el request
                $request->setUserResolver(function () use ($user) {
                    return $user;
                });
                
                Log::info('SimpleAuthMiddleware - Usuario autenticado: ' . $user->email);
            } else {
                Log::warning('SimpleAuthMiddleware - Token inválido o expirado');
            }
        } catch (\Exception $e) {
            Log::error('SimpleAuthMiddleware - Error de autenticación: ' . $e->getMessage());
        }
        
        return $next($request);
    }
}
