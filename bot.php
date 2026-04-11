<?php

// Recibir datos de Telegram
$update = json_decode(file_get_contents("php://input"), true);

$chat_id = $update["message"]["chat"]["id"];
$texto = strtolower($update["message"]["text"] ?? "");

// Lista del supermercado
$productos = [
    "arroz","fideos","lentejas","porotos",
    "leche","queso","yogurt","mantequilla",
    "manzana","plátano","naranja","pera",
    "pollo","carne","pescado","jamón",
    "agua","jugo","bebida","energética"
];

// Respuesta base
$respuesta = "❌ No tenemos información sobre ese producto.";

// Buscar coincidencia
foreach ($productos as $producto) {
    if (strpos($texto, $producto) !== false) {
        $respuesta = "✅ Sí, tenemos $producto en el supermercado.";
        break;
    }
}

// Enviar respuesta a Telegram
$token = getenv("8747542210:AAEYCwJZsJDfPthQaLymx_8QN3lcWSIfQlc");
$chat_id = getenv("8366274105");

file_get_contents("https://api.telegram.org/bot$token/sendMessage?" . http_build_query([
    "chat_id" => $chat_id,
    "text" => $respuesta
]));

?>
