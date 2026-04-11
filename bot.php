<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");

$data = json_decode(file_get_contents("php://input"), true);

$nombre = $data['nombre'];
$pasillo = $data['pasillo'];
$producto = $data['producto'];

$token = getenv("8747542210:AAEYCwJZsJDfPthQaLymx_8QN3lcWSIfQlc");
$chat_id = getenv("8366274105");

$mensaje = "🛒 Pedido:\nNombre: $nombre\nPasillo: $pasillo\nProducto: $producto";

$url = "https://api.telegram.org/bot$token/sendMessage";

file_get_contents($url . "?" . http_build_query([
    "chat_id" => $chat_id,
    "text" => $mensaje
]));

echo "ok";
