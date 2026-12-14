<?php
// Script de prueba para verificar el endpoint de Google login
$url = 'http://localhost:8000/api/google-login';

$data = [
    'google_id' => 'test_google_id_123',
    'email' => 'test@example.com',
    'name' => 'Test User'
];

$options = [
    'http' => [
        'header' => "Content-type: application/json\r\n",
        'method' => 'POST',
        'content' => json_encode($data)
    ]
];

$context = stream_context_create($options);
$result = file_get_contents($url, false, $context);

if ($result === FALSE) {
    echo "Error: No se pudo conectar al servidor\n";
    echo "URL probada: " . $url . "\n";
} else {
    echo "Respuesta del servidor:\n";
    echo $result . "\n";
}
?> 