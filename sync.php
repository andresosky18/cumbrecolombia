<?php
header("Content-Type: application/json; charset=UTF-8");


$input = file_get_contents("php://input");


file_put_contents("debug_input.txt", "Cuerpo recibido:\n" . $input . "\n", FILE_APPEND);


if (empty($input)) {
    echo json_encode(["status" => "error", "message" => "No se recibió ningún dato"]);
    exit;
}


$data = json_decode($input, true);


file_put_contents("debug_input.txt", "JSON decodificado:\n" . print_r($data, true) . "\n", FILE_APPEND);

if (!is_array($data)) {
    echo json_encode(["status" => "error", "message" => "Datos recibidos no son un array válido."]);
    exit;
}


echo json_encode(["status" => "success", "message" => "Datos procesados correctamente"]);
?>
