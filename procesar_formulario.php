<?php
// Le decimos al navegador que vamos a responder con datos (JSON)
header('Content-Type: application/json');

// CONFIGURACIÓN DE SEGURIDAD (Con tu Clave Secreta)
$recaptcha_secret = "6LfMVIUsAAAAAB65vxmhjibvLlJKfhpqzYmkzhli"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Protección Honeypot
    if (!empty($_POST['honeypot'])) {
        echo json_encode(['status' => 'error', 'message' => 'Acción bloqueada.']);
        exit;
    }

    // Validar reCAPTCHA v3
    if(isset($_POST['g-recaptcha-response']) && !empty($_POST['g-recaptcha-response'])) {
        $recaptcha_response = $_POST['g-recaptcha-response'];
        $recaptcha_verify = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$recaptcha_secret}&response={$recaptcha_response}");
        $recaptcha_data = json_decode($recaptcha_verify);

        if (!$recaptcha_data->success || $recaptcha_data->score < 0.5) {
            echo json_encode(['status' => 'error', 'message' => 'El sistema detectó actividad inusual (reCAPTCHA).']);
            exit;
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Falta el token de seguridad.']);
        exit;
    }

    // Conexión segura a la base de datos
    $servername = "127.0.0.1";
    $username = "cumbreco_certificados";
    $password = "CumbreColombia.com";
    $dbname = "cumbreco_certificados";

    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        echo json_encode(['status' => 'error', 'message' => 'Error conectando a la base de datos.']);
        exit;
    }

    // Sanitización de entrada
    function limpiarDato($dato) {
        return htmlspecialchars(strip_tags(trim($dato)));
    }

    $tipo_pqrs = limpiarDato($_POST['tipoPQRS']);
    $nombre = limpiarDato($_POST['nombre']);
    $telefono = limpiarDato($_POST['telefono']);
    $email = limpiarDato($_POST['email']);
    $fecha_pqrs = limpiarDato($_POST['fechaPQRS']);
    $empresa = limpiarDato($_POST['empresa']);
    $nombre_cargo = isset($_POST['nombreCargo']) ? limpiarDato($_POST['nombreCargo']) : NULL;
    $descripcion = limpiarDato($_POST['descripcion']);

    // Insertar en la base de datos
    $stmt = $conn->prepare("INSERT INTO pqrs (tipo_pqrs, nombre, telefono, email, fecha_pqrs, empresa, nombre_cargo, descripcion) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $tipo_pqrs, $nombre, $telefono, $email, $fecha_pqrs, $empresa, $nombre_cargo, $descripcion);
    
    if(!$stmt->execute()) {
        echo json_encode(['status' => 'error', 'message' => 'No se pudo guardar la información.']);
        exit;
    }
    
    // ------------------------------------------------------------------------
    // 1. Envío de correo al USUARIO
    // ------------------------------------------------------------------------
    $to_user = $email;
    $subject_user = "Confirmación de recepción de tu PQRS - Cumbre Colombia";
    $message_user = "Hola $nombre,\n\nGracias por radicar tu $tipo_pqrs. Hemos recibido tu solicitud correctamente y nos contactaremos pronto.\n\nAtentamente,\nEl equipo de Cumbre Colombia.";
    $headers_user = "From: no-reply@cumbrecolombia.com\r\nContent-type: text/plain; charset=UTF-8\r\n";

    mail($to_user, $subject_user, $message_user, $headers_user);
    
    // ------------------------------------------------------------------------
    // 2. Envío de correo a los ADMINISTRADORES
    // ------------------------------------------------------------------------
    $admin_emails = "info@cumbrecolombia.com, direccioncys@cumbrecolombia.com, coordinadorsgsst@cumbrecolombia.com";
    $admin_subject = "Nueva $tipo_pqrs de: $nombre - PQRSyF Cumbre Colombia";
    
    $empresa_final = ($empresa === "Otros" && $nombre_cargo) ? "Otros - Detalle: " . $nombre_cargo : $empresa;

    $admin_message = "
    <html>
    <head><title>Nueva $tipo_pqrs</title></head>
    <body style='font-family: Arial, sans-serif; color: #333;'>
        <h2 style='color: #F96D00;'>Nuevo registro de PQRSyF</h2>
        <p><strong>Tipo de solicitud:</strong> $tipo_pqrs</p>
        <p><strong>Nombre:</strong> $nombre</p>
        <p><strong>Teléfono:</strong> $telefono</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Fecha de la PQRS:</strong> $fecha_pqrs</p>
        <p><strong>Empresa/Individuo:</strong> $empresa_final</p>
        <hr>
        <h3>Descripción:</h3>
        <p style='white-space: pre-line;'>$descripcion</p>
    </body>
    </html>
    ";

    $admin_headers  = "MIME-Version: 1.0\r\n";
    $admin_headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $admin_headers .= "From: Web Cumbre Colombia <no-reply@cumbrecolombia.com>\r\n";
    $admin_headers .= "Reply-To: $email\r\n"; 

    mail($admin_emails, $admin_subject, $admin_message, $admin_headers);
    // ------------------------------------------------------------------------

    // ¡TODO SALIÓ BIEN! Respondemos con éxito a JavaScript
    echo json_encode(['status' => 'success', 'message' => 'Guardado correctamente.']);

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Acceso no autorizado.']);
}
?>