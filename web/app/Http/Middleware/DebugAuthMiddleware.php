<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DebugAuthMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        Log::info('DebugAuthMiddleware - URL: ' . $request->url());
        Log::info('DebugAuthMiddleware - Método: ' . $request->method());
        Log::info('DebugAuthMiddleware - Headers: ' . json_encode($request->headers->all()));
        Log::info('DebugAuthMiddleware - Usuario autenticado: ' . (auth()->check() ? 'SÍ' : 'NO'));
        Log::info('DebugAuthMiddleware - Token: ' . $request->bearerToken());
        
        return $next($request);
    }
}