<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Google_Client;
use Google_Service_Calendar;
use Google_Service_Calendar_Event;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class GoogleCalendarController extends Controller
{
    private $client;
    private $service;

    public function __construct()
    {
        $this->client = new Google_Client();
        $this->client->setClientId(env('GOOGLE_CALENDAR_CLIENT_ID'));
        $this->client->setClientSecret(env('GOOGLE_CALENDAR_CLIENT_SECRET'));
        $this->client->setRedirectUri(env('GOOGLE_CALENDAR_REDIRECT_URI'));
        $this->client->addScope(Google_Service_Calendar::CALENDAR);
        $this->client->setAccessType('offline');
        $this->client->setPrompt('select_account consent');
        
        // AGREGAR: Log para debugging
        Log::info('Google Calendar Client configurado', [
            'client_id' => env('GOOGLE_CALENDAR_CLIENT_ID'),
            'redirect_uri' => env('GOOGLE_CALENDAR_REDIRECT_URI')
        ]);
    }

    public function redirectToGoogle()
    {
        Log::info('Redirigiendo a Google para autorización');
        $authUrl = $this->client->createAuthUrl();
        return redirect($authUrl);
    }

    public function handleGoogleCallback(Request $request)
    {
        Log::info('Callback de Google recibido', $request->all());
        
        if ($request->has('code')) {
            try {
                $token = $this->client->fetchAccessTokenWithAuthCode($request->code);
                
                // AGREGAR: Verificar si hay errores en el token
                if (isset($token['error'])) {
                    Log::error('Error en token de Google', $token);
                    return redirect()->route('campus')->with('error', 'Error al obtener token: ' . $token['error']);
                }
                
                // Guardar el token en la sesión del usuario
                $userId = Auth::id();
                session(["google_calendar_token_{$userId}" => $token]);
                
                Log::info('Token guardado exitosamente para usuario: ' . $userId);
                
                return redirect()->route('campus')->with('success', 'Google Calendar conectado exitosamente');
            } catch (\Exception $e) {
                Log::error('Error en callback de Google: ' . $e->getMessage());
                return redirect()->route('campus')->with('error', 'Error al conectar con Google Calendar: ' . $e->getMessage());
            }
        }
        
        Log::warning('No se recibió código de autorización');
        return redirect()->route('campus')->with('error', 'Error al conectar con Google Calendar');
    }

    public function createEvent(Request $request)
    {
        Log::info('Creando evento en Google Calendar', $request->all());
        
        try {
            $userId = Auth::id();
            $token = session("google_calendar_token_{$userId}");
            
            if (!$token) {
                Log::warning('No hay token para usuario: ' . $userId);
                return response()->json([
                    'success' => false,
                    'message' => 'Necesitas autorizar el acceso a tu Google Calendar',
                    'redirect' => route('google.calendar.auth')
                ]);
            }

            $this->client->setAccessToken($token);

            // Verificar si el token ha expirado
            if ($this->client->isAccessTokenExpired()) {
                Log::info('Token expirado, intentando renovar');
                
                if (isset($token['refresh_token'])) {
                    $newToken = $this->client->fetchAccessTokenWithRefreshToken($token['refresh_token']);
                    
                    if (isset($newToken['error'])) {
                        Log::error('Error renovando token', $newToken);
                        return response()->json([
                            'success' => false,
                            'message' => 'Token expirado, necesitas reautorizar',
                            'redirect' => route('google.calendar.auth')
                        ]);
                    }
                    
                    session(["google_calendar_token_{$userId}" => $newToken]);
                    $this->client->setAccessToken($newToken);
                } else {
                    Log::warning('No hay refresh token disponible');
                    return response()->json([
                        'success' => false,
                        'message' => 'Token expirado, necesitas reautorizar',
                        'redirect' => route('google.calendar.auth')
                    ]);
                }
            }

            $this->service = new Google_Service_Calendar($this->client);

            // CORREGIR: Validar fechas
            $fechaInicio = $request->fecha_inicio;
            $fechaFin = $request->fecha_fin;
            
            if (!$fechaInicio || !$fechaFin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Fechas de inicio y fin son requeridas'
                ]);
            }

            // Crear el evento
            $event = new Google_Service_Calendar_Event([
                'summary' => $request->titulo,
                'description' => $request->descripcion,
                'start' => [
                    'dateTime' => Carbon::parse($fechaInicio)->toRfc3339String(),
                    'timeZone' => 'America/Argentina/Buenos_Aires',
                ],
                'end' => [
                    'dateTime' => Carbon::parse($fechaFin)->toRfc3339String(),
                    'timeZone' => 'America/Argentina/Buenos_Aires',
                ],
                'reminders' => [
                    'useDefault' => false,
                    'overrides' => [
                        ['method' => 'email', 'minutes' => 24 * 60],
                        ['method' => 'popup', 'minutes' => 30],
                    ],
                ],
            ]);

            // Si hay link de Zoom, agregarlo
            if ($request->zoom_url) {
                $descripcionCompleta = $request->descripcion . "\n\n🔗 Link de Zoom: " . $request->zoom_url;
                $event->setDescription($descripcionCompleta);
                $event->setLocation($request->zoom_url);
            }

            // Insertar en el calendario principal del usuario
            $createdEvent = $this->service->events->insert('primary', $event);

            Log::info('Evento creado exitosamente', [
                'event_id' => $createdEvent->getId(),
                'user_id' => $userId
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Evento agregado a tu calendario personal',
                'event_id' => $createdEvent->getId(),
                'event_link' => $createdEvent->getHtmlLink()
            ]);

        } catch (\Exception $e) {
            Log::error('Error creando evento en Google Calendar: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Error al crear el evento: ' . $e->getMessage()
            ]);
        }
    }
}