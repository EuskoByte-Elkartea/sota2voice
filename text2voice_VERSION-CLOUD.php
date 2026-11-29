// ESTE CODIGO RECOGE POR ARGUMENTO EL TEXTO (QUIZA TERMINE SIENDO NECESARIO POR POST ¿?) Y LO ENVIA AL SERVICIO DE CONVERSION
// DE TEXTO A VOZ DE GOOGLE CLOUD TEXT-TO-SPEECH. UTILIZA LA SINTESIS CHIRP3.
// DEVUELVE UN WAV CODIFICADO EN BASE64 QUE SE DECODIFICA A ARCHIVO DE SALIDA

<?php
$apiKey  = 'Una clave de Cloud Text to Voice to guapa ahi';
$entrada = $argv[1] ?? die("Uso: php sota2voice.php \"Texto\"\n");
$texto   = $entrada;

$url = "https://texttospeech.googleapis.com/v1/text:synthesize?key={$apiKey}";

// CODIFICA A JSON LA PETICIÓN CON EL TEXTO Y LA CONFIGURACIÓN DE VOZ
$payload = json_encode([
    'input' => ['text' => $texto],
    'voice' => [
        'languageCode' => 'es-ES',
        'name'         => 'es-ES-Chirp3-HD-Charon' // O 'es-ES-Neural2-B'
    ],
    'audioConfig' => [
        'audioEncoding'   => 'LINEAR16',
        'sampleRateHertz' => 24000
    ]
]);

// CONTEXTO PARA ENVIAR UNA PETICIÓN POST EN JSON
$ctx = stream_context_create([
    'http' => [
        'method'  => 'POST',
        'header'  => "Content-Type: application/json\r\n",
        'content' => $payload
    ]
]);

//  PETICIÓN A LA API DE GOOGLE Y DECODIFICA EL JSON
$res = json_decode(file_get_contents($url, false, $ctx), true);

// DECODIFICACION DEL AUDIO EN BASE64 A BINARIO WAV 
$wav = base64_decode($res['audioContent']);

//GUARDA EL ARCHIVO
file_put_contents(__DIR__ . '/salida.wav', $wav);
