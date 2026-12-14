<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Models\User;
use App\Models\CursoAlumno;
use App\Models\Curso;
use App\Models\Compra;
class MercadoPagoController extends Controller
{
    public function createPaymentPreference(Request $request)
    {
        Log::info('creando preferencia de pago (API REST)');
        Log::info('Usuario autenticado: ' . (auth()->check() ? 'SÍ' : 'NO'));
        Log::info('Token de autorización: ' . $request->header('Authorization'));
        Log::info('Bearer token: ' . $request->bearerToken());
        Log::info('Datos de la request: ' . json_encode($request->all()));
        
        // Verificar si el token es válido
if ($request->bearerToken()) {
    try {
        $token = $request->bearerToken();
        Log::info('Token recibido: ' . $token);

        // Buscar el token en la base de datos
        $personalAccessToken = \Laravel\Sanctum\PersonalAccessToken::findToken($token);
        if ($personalAccessToken) {
            $user = $personalAccessToken->tokenable;
            Log::info('Token válido para usuario: ' . $user->email);

            // ✅ Establecer el usuario autenticado correctamente
            $request->setUserResolver(function () use ($user) {
                return $user;
            });
        } else {
            Log::error('Token no encontrado en la base de datos');
        }
    } catch (\Exception $e) {
        Log::error('Error validando token: ' . $e->getMessage());
    }
}        
        // Verificar si el usuario está autenticado después de procesar el token
        Log::info('Usuario autenticado después de procesar token: ' . (auth()->check() ? 'SÍ' : 'NO'));
        
        $accessToken = config('services.mercado_pago.access_token');
        if (empty($accessToken)) {
            return response()->json(['error' => 'Mercado Pago no está configurado correctamente'], 500);
        }

        $products = $request->input('product');
        if (empty($products) || !is_array($products)) {
            return response()->json(['error' => 'Invalid product data'], 400);
        }

        $payer = [
            "name"    => $request->input('payer.name'),
            "surname" => $request->input('payer.surname'),
            "email"   => $request->input('payer.email')
        ];

        $items = [];
        foreach ($products as $prod) {
            $items[] = [
                'title'       => $prod['title'] ?? 'Producto',
                'quantity'    => $prod['quantity'] ?? 1,
                'unit_price'  => 1.0, 
                'description' => $prod['description'] ?? 'Compra de producto desde app',
                'picture_url' => $prod['picture_url'] ?? '',
                'currency_id' => $prod['currency_id'] ?? 'ARS',
            ];
        }
        // Guarda ambos IDs en external_reference separados por guion
        $externalReference = auth()->id() . '-' . $request->input('curso_id');

        // Determinar si es una llamada API o web
        $isApiCall = $request->expectsJson() || str_contains($request->path(), 'api/');
        
        $preferenceData = [
            'items' => $items,
            'payer' => $payer,
'back_urls' => [
    'success' => 'https://perfectaimagen.com/mercadopago/success',
    'failure' => 'https://perfectaimagen.com/mercadopago/failure',
    'pending' => 'https://perfectaimagen.com/mercadopago/pending',
],
'auto_return' => 'approved',
'notification_url' => 'https://perfectaimagen.com/api/mercadopago/notification',            'external_reference' => $externalReference,
        ];

        try {
            $response = Http::withToken($accessToken)
                ->post('https://api.mercadopago.com/checkout/preferences', $preferenceData);

            if ($response->failed()) {
                return response()->json([
                    'error' => 'Error al crear la preferencia de pago2: ' . $response->body()
                ], 500);
            }

            $data = $response->json();

            return response()->json([
                'id'         => $data['id'] ?? null,
                'init_point' => $data['init_point'] ?? null,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al crear la preferencia de pago: ' . $e->getMessage()
            ], 500);
        }
    }

public function notification(Request $request)
{
    \Log::info('Webhook Mercado Pago recibido', $request->all());

    $accessToken = config('services.mercado_pago.access_token');
    $paymentId = $request->input('data.id') ?? $request->input('id');

    if (!$paymentId) {
        \Log::error('No se recibió ID de pago en webhook');
        return response()->json(['error' => 'No payment id'], 400);
    }

    try {
        $response = Http::withToken($accessToken)
            ->get("https://api.mercadopago.com/v1/payments/{$paymentId}");

        if ($response->failed()) {
            \Log::error('Error al obtener el pago: ' . $response->body());
            return response()->json(['error' => 'Error fetching payment'], 500);
        }

        $payment = $response->json();

        \Log::info("Estado del pago {$paymentId}: " . ($payment['status'] ?? 'desconocido'));

        // Registrar la compra sin importar el estado
        $externalReference = $payment['external_reference'] ?? null;
        if ($externalReference && strpos($externalReference, '-') !== false) {
            [$userId, $productoId] = explode('-', $externalReference);
            $user = User::find($userId);

            if ($user) {
                // Registrar/actualizar la compra
                $compra = Compra::updateOrCreate(
                    ['payment_id' => $paymentId],
                    [
                        'user_id' => $user->id,
                        'producto_id' => $productoId,
                        'status' => $payment['status'],
                        'amount' => $payment['transaction_amount'] ?? 0,
                        'currency' => $payment['currency_id'] ?? 'ARS',
                        'description' => $payment['description'] ?? 'Compra de producto',
                        'payment_data' => $payment,
                    ]
                );

                \Log::info('Compra actualizada desde webhook: ' . $compra->id);

                // Solo inscribir si el pago está aprobado
                if (isset($payment['status']) && $payment['status'] === 'approved') {
                    \Log::info("Pago aprobado: {$paymentId}");

                    $curso = Curso::where('productoAsociado', $productoId)->first();
                    if ($curso) {
                        \Log::info('Inscribiendo en curso: ' . $curso->id);
                        CursoAlumno::firstOrCreate(
                            [
                                'idAlumno' => $user->id,
                                'idCurso' => $curso->id,
                            ],
                            [
                                'fechaInscripcion' => now(),
                            ]
                        );
                        \Log::info('Alumno inscrito exitosamente');
                    }
                }
            } else {
                \Log::warning('No se encontró usuario con ID: ' . $userId);
            }
        } else {
            \Log::warning('external_reference no tiene el formato esperado: ' . $externalReference);
        }

        return response()->json(['success' => true]);

    } catch (\Exception $e) {
        \Log::error('Error en webhook Mercado Pago: ' . $e->getMessage());
        return response()->json(['error' => $e->getMessage()], 500);
    }
}
// Reemplaza tus métodos success, failure y pending con estos:

public function success(Request $request)
{
    $paymentId = $request->query('payment_id');
    $status = $request->query('status');
    $merchantOrderId = $request->query('merchant_order_id');

    $accessToken = config('services.mercado_pago.access_token');
    try {
        $response = \Http::withToken($accessToken)
            ->get("https://api.mercadopago.com/v1/payments/{$paymentId}");

        if ($response->ok()) {
            $payment = $response->json();
            $externalReference = $payment['external_reference'] ?? null;

            \Log::info('externalReference: ' . $externalReference);
            \Log::info('Payment data: ' . json_encode($payment));

            if ($externalReference && strpos($externalReference, '-') !== false) {
                [$userId, $productoId] = explode('-', $externalReference);
                $user = User::find($userId);

                if (!$user) {
                    \Log::error('Usuario no encontrado con ID: ' . $userId);
                    // Redirigir al frontend con error
                    return redirect()->away(config('app.frontend_url') . '/pago/error?mensaje=usuario-no-encontrado');
                }

                // Registrar la compra
                $compra = Compra::updateOrCreate(
                    ['payment_id' => $paymentId],
                    [
                        'user_id' => $user->id,
                        'producto_id' => $productoId,
                        'status' => $payment['status'],
                        'amount' => $payment['transaction_amount'] ?? 0,
                        'currency' => $payment['currency_id'] ?? 'ARS',
                        'description' => $payment['description'] ?? 'Compra de producto',
                        'payment_data' => $payment,
                    ]
                );

                \Log::info('Compra registrada: ' . $compra->id . ' con status: ' . $compra->status);

                // Si el producto tiene curso asociado, inscribir al alumno
                $curso = Curso::where('productoAsociado', $productoId)->first();

                if ($curso) {
                    \Log::info('Inscribiendo en curso: ' . $curso->id);
                    CursoAlumno::firstOrCreate(
                        [
                            'idAlumno' => $user->id,
                            'idCurso' => $curso->id,
                        ],
                        [
                            'fechaInscripcion' => now(),
                        ]
                    );
                    \Log::info('Alumno inscrito en curso exitosamente');
                }

                // REDIRIGIR AL FRONTEND CON ÉXITO
                return redirect()->away('https://perfectaimagen.com/servicios?pago=exitoso&compra_id=' . $compra->id . '&curso_id=' . ($curso->id ?? ''));
            }

            // Si no hay external_reference, redirigir con error
            return redirect()->away('https://perfectaimagen.com/servicios?pago=error&mensaje=datos-invalidos');

        } else {
            \Log::error('Error al obtener pago de MercadoPago: ' . $response->body());
            return redirect()->away('https://perfectaimagen.com/servicios?pago=error&mensaje=error-mercadopago');
        }

    } catch (\Exception $e) {
        \Log::error('Error en success: ' . $e->getMessage());
        \Log::error('Stack trace: ' . $e->getTraceAsString());
        return redirect()->away('https://perfectaimagen.com/servicios?pago=error&mensaje=' . urlencode($e->getMessage()));
    }
}

public function failure(Request $request)
{
    $paymentId = $request->query('payment_id');
    $status = $request->query('status');
    
    \Log::info('Pago fallido - Payment ID: ' . $paymentId . ', Status: ' . $status);
    
    // Redirigir al frontend con la página de error
    return redirect()->away('https://perfectaimagen.com/servicios?pago=fallido&payment_id=' . $paymentId . '&status=' . $status);
}

public function pending(Request $request)
{
    $paymentId = $request->query('payment_id');
    $status = $request->query('status');
    
    \Log::info('Pago pendiente - Payment ID: ' . $paymentId . ', Status: ' . $status);
    
    // Redirigir al frontend con la página de pendiente
    return redirect()->away('https://perfectaimagen.com/servicios?pago=pendiente&payment_id=' . $paymentId . '&status=' . $status);
}
}
