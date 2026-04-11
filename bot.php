<?php

$update = json_decode(file_get_contents("php://input"), true);

// DEBUG opcional
file_put_contents("log.txt", json_encode($update) . PHP_EOL, FILE_APPEND);

// Validar que exista mensaje
if (!isset($update["message"])) {
    exit; // evita errores
}

$chat_id = $update["message"]["chat"]["id"] ?? null;
$texto = strtolower($update["message"]["text"] ?? "");

// Si no hay chat_id, salir
if (!$chat_id) {
    exit;
}

// Inventario supermercado
$productos = [
    "arroz","fideos","lentejas","porotos",
    "leche","queso","yogurt","mantequilla",
    "manzana","plátano","naranja","pera",
    "pollo","carne","pescado","jamón",
    "agua","jugo","bebida","energética"
];

$respuesta = "❌ No tenemos información sobre ese producto.";

foreach ($productos as $producto) {
    if (strpos($texto, $producto) !== false) {
        $respuesta = "✅ Sí, tenemos $producto en el supermercado.";
        break;
    }
}

// Enviar respuesta
$token = getenv("8747542210:AAEYCwJZsJDfPthQaLymx_8QN3lcWSIfQlc");
$chat_id = getenv("8366274105");

file_get_contents("https://api.telegram.org/bot$token/sendMessage?" . http_build_query([
    "chat_id" => $chat_id,
    "text" => $respuesta
]));

?>
