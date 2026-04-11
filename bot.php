<?php

// Permitir conexión desde frontend (CORS)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");

// Leer JSON correctamente
$data = json_decode(file_get_contents("php://input"), true);

// Validar datos
if (!$data) {
    echo "No data received";
    exit;
}

$nombre = $data['nombre'] ?? 'Sin nombre';
$pasillo = $data['pasillo'] ?? 'Sin pasillo';
$producto = $data['producto'] ?? 'Sin producto';

// Variables de entorno (Render)
$token = getenv("8747542210:AAEYCwJZsJDfPthQaLymx_8QN3lcWSIfQlc");
$chat_id = getenv("8366274105");

// Mensaje
$mensaje = "🛒 Pedido:\n";
$mensaje .= "Nombre: $nombre\n";
$mensaje .= "Pasillo: $pasillo\n";
$mensaje .= "Producto: $producto";

// Enviar a Telegram
$url = "https://api.telegram.org/bot$token/sendMessage";

$result = file_get_contents($url . "?" . http_build_query([
    "chat_id" => $chat_id,
    "text" => $mensaje
]));

// Debug opcional
file_put_contents("debug.txt", $mensaje . "\n", FILE_APPEND);

echo "ok";
