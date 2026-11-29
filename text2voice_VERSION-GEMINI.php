// ESTE CODIGO RECOGE POR ARGUMENTO EL TEXTO (QUIZA TERMINE SIENDO NECESARIO POR POST ¿?) Y LO ENVIA AL MODELO GENERATIVO
// DE GOOGLE AI, MODELO GEMINI FLASH 2.5 (PROBABLEMENTE DEJE DE ESTAR DISPONIBLE EN DEC-2026 Y HAYA QUE CAMBIAR)
// ES GENERATIVO, NO DETERMINISTA, CON LO QUE CADA PETICION CONSIDERA DEVOLVER EL TEXTO CON UNA ENTONACION LIGERAMENTE DIFERENTE,
// POR ESO SE PROPONE LA VERSION DE GOOGLE CLOUD, CON EL SERVICIO GOOGLE TEXT-TO-SPEECH (text2voice_VERSION-CLOUD.php)
//
// GOOGLE AI DEVUELVE EL AUDIO EN FORMATO PCM, AMBE PODRIA REQUERIR WAV ¿? SE HA INCLUIDO AL FINAL LA FORMA DE CONVERTIRLO A WAV
// SE PREPARA LA CABECERA PARA EL WAV Y SE LE ANEXA EL PCM DEVUELTO

<?php
$apiKey = 'UNA CLAVE API TO GUAPA AHI';

$entrada =$argv[1] ?? die("Uso: php sota2voice.php \"Texto\"\n");

$texto = "[Voz de España, acento castellano peninsular, tono natural y pausado]: " . rtrim($entrada, '.') . ".";

$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-preview-tts:generateContent?key={$apiKey}";

// CODIFICA A JSON LA PETICIÓN CON EL TEXTO Y LA CONFIGURACIÓN DE VOZ
$payload = json_encode([
    'contents' => [
        [
            'parts' => [
                ['text' => $texto]
            ]
        ]
    ],
    'generationConfig' => [
        'responseModalities' => ['AUDIO'],
        'speechConfig' => [
            'voiceConfig' => [
                'prebuiltVoiceConfig' => ['voiceName' => 'Charon']
            ]
        ]
    ]
]);

// CONTEXTO  PARA ENVIAR UNA PETICIÓN POST EN JSON
$ctx = stream_context_create([
    'http' => [
        'method'  => 'POST',
        'header'  => "Content-Type: application/json\r\n",
        'content' => $payload
    ]
]);

//  PETICIÓN A LA API DE GOOGLE Y DECODIFICA EL JSON
$res = json_decode(file_get_contents($url, false,$ctx), true);

// EXTRACCION DEL AUDIO EN BASE64 PASO A BINARIO PCM 
$pcm = base64_decode($res['candidates'][0]['content']['parts'][0]['inlineData']['data']);

// CABECERA WAV
$wav = pack(
    'a4Va4a4VvvVVvva4V',	// TAMAÑO DE LA CABECERA
    'RIFF', 			// CONTENEDOR
    36 + strlen($pcm), 		// TAMAÑO
    'WAVE', 			// WAV
    'fmt ', 			// MARCADOR
    16, 			// TAMAÑO DEL SUBBLOQUE PCM
    1, 				// FORMATO
    1, 				// MONO
    24000, 			// MUESTREO
    48000, 			// FREQ
    2, 				// BLOQUE
    16, 			// BITS
    'data', 			// MARCA DE INICIO
    strlen($pcm) 		// TAMAÑO AUDIO
) . $pcm; // SE AÑADE EL AUDIO

// GUARDA EL ARCHIVO
file_put_contents(__DIR__ . '/salida.wav', $wav);
