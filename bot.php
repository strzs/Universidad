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
    "arroz","fideos","lentejas","porotos",
    "leche","queso","yogurt","mantequilla",
    "manzana","plátano","naranja","pera",
    "pollo","carne","pescado","jamón",
    "agua","jugo","bebida","energética"
];

$respuesta = "❌ No tenemos información sobre ese producto.";

foreach ($productos as $p) {
    if (strpos($text, $p) !== false) {
        $respuesta = "✅ Sí, tenemos $p en el supermercado.";
        break;
    }
}

// 4. Enviar con cURL
$token = trim(getenv(("8747542210:AAEYCwJZsJDfPthQaLymx_8QN3lcWSIfQlc"));
$chat_id = getenv("8366274105");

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
