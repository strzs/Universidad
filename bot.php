<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");

// Leer JSON desde la web
$data = json_decode(file_get_contents("php://input"), true);

$mensaje_usuario = strtolower($data['mensaje'] ?? "");

// Lista de productos
$productos = [
    "arroz","fideos","lentejas","porotos",
    "leche","queso","yogurt","mantequilla",
    "manzana","plátano","naranja","pera",
    "pollo","carne","pescado","jamón",
    "agua","jugo","bebida","energética"
];

// Buscar producto
$encontrado = false;

foreach ($productos as $producto) {
    if (strpos($mensaje_usuario, $producto) !== false) {
        $respuesta = "✅ Sí, el supermercado tiene $producto.";
        $encontrado = true;
        break;
    }
}

if (!$encontrado) {
    $respuesta = "❌ No se tiene información sobre ese producto.";
}

// Enviar a Telegram
$token = getenv("8747542210:AAEYCwJZsJDfPthQaLymx_8QN3lcWSIfQlc");
$chat_id = getenv("8366274105");

file_get_contents("https://api.telegram.org/bot$token/sendMessage?" . http_build_query([
    "chat_id" => $chat_id,
    "text" => "Consulta web: " . $mensaje_usuario
]));

// Respuesta a la web
echo $respuesta;
