<?php

// 1. Leer datos
$raw = file_get_contents("php://input");
error_log("INPUT: " . $raw);

$update = json_decode($raw, true);

// 2. Validar
if (!$update || !isset($update["message"])) {
    http_response_code(200);
    exit;
}

$chat_id = $update["message"]["chat"]["id"] ?? null;
$text = strtolower($update["message"]["text"] ?? "");

if (!$chat_id) {
    http_response_code(200);
    exit;
}

// 3. Lógica supermercado
$productos = [
    "Carne","Queso","Jamon","Leche",
    "Yogurth","Cereal","Bebidas","Jugos",
    "Pan","Pasteles","Tortas","Detergente",
    "Lavaloza"
];

$respuesta = "❌ No tenemos información sobre ese producto.";

$inventario = [
    "Carne" => "Pasillo 1",
    "Queso" => "Pasillo 1",
    "Jamon" => "Pasillo 1",

    "Leche" => "Pasillo 2",
    "Yogurth" => "Pasillo 2",
    "Cereal" => "Pasillo 2",
    
    "Bebidas" => "Pasillo 3",
    "Jugos" => "Pasillo 3",

    "Pan" => "Pasillo 4",
    "Pasteles" => "Pasillo 4",
    "Tortas" => "Pasillo 4",
    
    "Detergente" => "Pasillo 5",

    "Lavaloza" => "Pasillo 5"
];

foreach ($inventario as $producto => $pasillo) {
    if (strpos($text, $producto) !== false) {
        $respuesta = "✅ Sí, tenemos $producto y se encuentra en el $pasillo.";
        break;
    }
}



// 4. Enviar con cURL
$token = "8747542210:AAEYCwJZsJDfPthQaLymx_8QN3lcWSIfQlc";

$url = "https://api.telegram.org/bot$token/sendMessage";

$data = [
    "chat_id" => $chat_id,
    "text" => $respuesta
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

$result = curl_exec($ch);
$error = curl_error($ch);

curl_close($ch);

error_log("TELEGRAM: " . $result);

// 5. RESPUESTA A TELEGRAM (CRÍTICO)
http_response_code(200);
echo "OK";
exit;

?>
