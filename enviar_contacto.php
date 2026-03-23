<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'status' => 'error',
        'message' => 'Acceso no permitido.'
    ]);
    exit;
}

$secret_key ="6LfVQIgsAAAAAINBgl1aW7_4nRGAVLDozo0dwuKJ";
$recaptcha_response = $_POST['g-recaptcha-response'] ?? '';

if (empty($recaptcha_response)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'El servidor no recibió el código de Google.'
    ]);
    exit;
}

$ch = curl_init('https://www.google.com/recaptcha/api/siteverify');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    'secret'   => $secret_key,
    'response' => $recaptcha_response,
    'remoteip' => $_SERVER['REMOTE_ADDR'] ?? ''
]));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);

$google_response = curl_exec($ch);

if ($google_response === false) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Error cURL: ' . curl_error($ch)
    ]);
    curl_close($ch);
    exit;
}

curl_close($ch);

$response_data = json_decode($google_response, true);

if (empty($response_data['success'])) {
    $err = isset($response_data['error-codes'])
        ? implode(', ', $response_data['error-codes'])
        : 'error-desconocido';

    echo json_encode([
        'status' => 'error',
        'message' => 'ERROR GOOGLE: [' . $err . ']'
    ]);
    exit;
}

// Honeypot
if (!empty($_POST['honeypot'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Solicitud inválida.'
    ]);
    exit;
}

$nombre  = htmlspecialchars($_POST['nombre'] ?? '');
$email   = htmlspecialchars($_POST['email'] ?? '');
$asunto  = htmlspecialchars($_POST['asunto'] ?? '');
$mensaje = htmlspecialchars($_POST['mensaje'] ?? '');

$to = "grafico@cumbrecolombia.com";
$subject = "Nuevo mensaje de contacto: $asunto";
$body = "Nombre: $nombre\nCorreo Electrónico: $email\nAsunto: $asunto\nMensaje:\n$mensaje\n";

// Mejor usar un correo del dominio como From
$headers = "From: no-reply@cumbrecolombia.com\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

if (mail($to, $subject, $body, $headers)) {
    echo json_encode([
        'status' => 'success',
        'message' => '¡Gracias! El formulario se envió correctamente.'
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'La validación fue exitosa, pero el servidor falló al enviar el correo.'
    ]);
}
?>