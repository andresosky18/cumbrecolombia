<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

  $secretKey = "TU_CLAVE_SECRETA";


  $token = $_POST['g-recaptcha-response'];


  $response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$secretKey&response=$token");
  $responseKeys = json_decode($response, true);

  if(intval($responseKeys["success"]) !== 1) {
  
    echo "Por favor verifica que no eres un robot.";
  } else {
 
    echo "Formulario enviado correctamente.";
    
    
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $asunto = $_POST['asunto'];
    $mensaje = $_POST['mensaje'];

   
  }
}
?>
