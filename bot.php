<?php

$raw = file_get_contents("php://input");

// LOG seguro (NO archivos)
error_log("BOT INPUT: " . $raw);

$update = json_decode($raw, true);

if (!$update || !isset($update["message"])) {
    exit;
}

$chat_id = $update["message"]["chat"]["id"] ?? null;
$text = strtolower($update["message"]["text"] ?? "");

if (!$chat_id) exit;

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

$token = getenv("8747542210:AAEYCwJZsJDfPthQaLymx_8QN3lcWSIfQlc");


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

// log de error si existe
if ($error) {
    error_log("CURL ERROR: " . $error);
}

error_log("TELEGRAM RESPONSE: " . $result);

http_response_code(200);
echo "OK";
exit;

?>
