<?php

$servername = "127.0.0.1";  
$username = "cumbreco_certificados";  
$password = "CumbreColombia.com";  
$dbname = "cumbreco_certificados";  

$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$fecha_reserva = $_POST['fecha'];


$stmt = $conn->prepare("SELECT * FROM reservas WHERE fecha = ?");
$stmt->bind_param("s", $fecha_reserva);
$stmt->execute();
$result = $stmt->get_result();


if ($result->num_rows > 0) {
    echo 'La fecha seleccionada ya está reservada. Por favor, elige otra fecha.';
} else {
  
    $stmt_insert = $conn->prepare("INSERT INTO reservas (fecha) VALUES (?)");
    $stmt_insert->bind_param("s", $fecha_reserva);
    
    if ($stmt_insert->execute()) {
       
        $to = "destinatario@example.com"; 
        $subject = "Confirmación de Reserva";
        $message = "¡Tu reserva para el día " . $fecha_reserva . " ha sido confirmada!";
        $headers = "From: no-reply@tudominio.com\r\n"; 
        $headers .= "Content-type: text/html\r\n";

      
        if(mail($to, $subject, $message, $headers)) {
    
            echo '<div style="color: green; font-weight: bold; margin-top: 15px;">Reserva realizada correctamente. Te contactaremos pronto.</div>';  
        } else {
            echo "Error al enviar el correo.";
        }
    } else {
        echo "Hubo un error al procesar la reserva: " . $stmt_insert->error;
    }
}


$conn->close();
?>
