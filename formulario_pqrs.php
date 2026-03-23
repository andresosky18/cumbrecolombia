<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'status' => 'error',
        'message' => 'Acceso no permitido.'
    ]);
    exit;
}

// Usa la misma secret key que te funciona en contacto
$secret_key = '6LfVQIgsAAAAAINBgl1aW7_4nRGAVLDozo0dwuKJ';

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
// CORRECCIÓN: Se añade el remoteip para igualar al formulario de contacto
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    'secret'   => $secret_key,
    'response' => $recaptcha_response,
    'remoteip' => $_SERVER['REMOTE_ADDR'] ?? ''
]));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);

$google_response = curl_exec($ch);

if ($google_response === false) {
    $error = curl_error($ch);
    curl_close($ch);

    echo json_encode([
        'status' => 'error',
        'message' => 'Error cURL: ' . $error
    ]);
    exit;
}

curl_close($ch);

$response_data = json_decode($google_response, true);

if (!is_array($response_data)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Google devolvió una respuesta inválida.'
    ]);
    exit;
}

if (empty($response_data['success'])) {
    $errors = $response_data['error-codes'] ?? ['error-desconocido'];

    $mensajes = [
        'missing-input-secret'   => 'Falta la clave secreta.',
        'invalid-input-secret'   => 'La clave secreta es inválida.',
        'missing-input-response' => 'Falta el token enviado por el navegador.',
        'invalid-input-response' => 'El token de reCAPTCHA es inválido.',
        'bad-request'            => 'La solicitud enviada a Google es inválida.',
        'timeout-or-duplicate'   => 'El reCAPTCHA expiró o ya fue usado. Marca la casilla nuevamente.'
    ];

    $detalle = [];
    foreach ($errors as $error) {
        $detalle[] = $mensajes[$error] ?? $error;
    }

    echo json_encode([
        'status' => 'error',
        'message' => implode(' ', $detalle),
        'debug' => [
            'google_errors' => $errors,
            'google_response' => $response_data
        ]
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

// Captura de datos
$tipoPQRS    = htmlspecialchars(trim($_POST['tipoPQRS'] ?? ''));
$nombre      = htmlspecialchars(trim($_POST['nombre'] ?? ''));
$telefono    = htmlspecialchars(trim($_POST['telefono'] ?? ''));
$email       = htmlspecialchars(trim($_POST['email'] ?? ''));
$fechaPQRS   = htmlspecialchars(trim($_POST['fechaPQRS'] ?? ''));
$empresa     = htmlspecialchars(trim($_POST['empresa'] ?? ''));
$nombreCargo = htmlspecialchars(trim($_POST['nombreCargo'] ?? ''));
$descripcion = htmlspecialchars(trim($_POST['descripcion'] ?? ''));

// Validaciones básicas
if ($tipoPQRS === '' || $nombre === '' || $telefono === '' || $email === '' || $fechaPQRS === '' || $empresa === '' || $descripcion === '') {
    echo json_encode([
        'status' => 'error',
        'message' => 'Por favor, completa todos los campos obligatorios.'
    ]);
    exit;
}

if ($empresa === 'Otros' && $nombreCargo === '') {
    echo json_encode([
        'status' => 'error',
        'message' => 'Debes especificar el nombre o cargo cuando eliges "Otros".'
    ]);
    exit;
}

$to = "grafico@cumbrecolombia.com";
$subject = "Nueva " . strtoupper($tipoPQRS) . " de " . $nombre;

$body = "Se ha recibido una nueva solicitud PQRSyF desde el sitio web:\n\n";
$body .= "Tipo de solicitud: $tipoPQRS\n";
$body .= "Nombre: $nombre\n";
$body .= "Teléfono: $telefono\n";
$body .= "Email: $email\n";
$body .= "Fecha de la solicitud: $fechaPQRS\n";
$body .= "Empresa o individuo: $empresa\n";

if (!empty($nombreCargo)) {
    $body .= "Nombre o Cargo especificado: $nombreCargo\n";
}

$body .= "\nDescripción:\n$descripcion\n";

$headers = "From: no-reply@cumbrecolombia.com\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

if (mail($to, $subject, $body, $headers)) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Vamos a darle respuesta a tu solicitud pronto. ¡Gracias por escribirnos! 🧡'
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'La validación fue exitosa, pero el servidor falló al enviar el correo.'
    ]);
}
?>