<?php
// --- Configuraciones para mantener SSE funcionando ---
@ini_set('output_buffering', 'off');
@ini_set('zlib.output_compression', false);
while (ob_get_level() > 0) { ob_end_flush(); }
ob_implicit_flush(1);

// Mostrar errores (para depuración)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// --- Autoload Google API ---
require __DIR__ . '/vendor/autoload.php';

// --- Encabezados SSE ---
header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');
header('Connection: keep-alive');

// --- Función para enviar eventos SSE ---
function sendSSE($message) {
    echo "data: $message\n\n";
    ob_flush();
    flush();
}

// --- Configurar Google Sheets API ---
$client = new \Google_Client();
$client->setApplicationName('Conexión Google Sheets');
$client->setScopes([\Google_Service_Sheets::SPREADSHEETS_READONLY]);
$client->setAuthConfig('/home1/cumbreco/public_html/credentials.json');
$service = new \Google_Service_Sheets($client);

// --- Conectar a base de datos ---
$host = '127.0.0.1';
$dbname = 'cumbreco_certificados';
$username = 'cumbreco_certificados';
$password = 'CumbreColombia.com';

$pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// --- Función para sincronizar datos ---
function syncSheetData($service, $spreadsheetId, $range, $tableName, $pdo, $columns, $replaceColumns = []) {
    sendSSE("📥 Iniciando sincronización de $tableName...");

    $response = $service->spreadsheets_values->get($spreadsheetId, $range);
    $values = $response->getValues();

    if (!empty($values)) {
        $pdo->exec("TRUNCATE TABLE $tableName");

        $placeholders = rtrim(str_repeat('?,', count($columns)), ',');
        $query = "INSERT INTO $tableName (" . implode(',', $columns) . ") VALUES ($placeholders)";
        $stmt = $pdo->prepare($query);

        $totalRows = count($values);
        $totalColumns = count($columns);

        foreach ($values as $key => $row) {
            if ($key === 0) continue; // Saltar encabezados

            while (count($row) < $totalColumns) {
                $row[] = null; // Rellenar columnas faltantes
            }

            foreach ($replaceColumns as $index => $replacementValue) {
                $row[$index] = $replacementValue;
            }

            try {
                $stmt->execute($row);
            } catch (PDOException $e) {
                sendSSE("❌ Error en $tableName: " . $e->getMessage());
            }
        }

        sendSSE("✅ $tableName sincronizado correctamente.");
    } else {
        sendSSE("⚠️ No se encontraron datos en el rango $range.");
    }
}

// --- ID del documento y rangos ---
$spreadsheetId = '1_DkMkRI_hc8G4axXN0eoqgMhlAKyVU8mFD1AACxjg_w';

// CERTIFICADOS
syncSheetData(
    $service, $spreadsheetId, 'curso!A:J', 'certificados', $pdo,
    ['nombre_certificado', 'nombre_alumno', 'tipo_identidad_alumno', 'identidad_alumno',
     'fecha_de_inicio', 'fecha_de_fin', 'empresa', 'url', 'created_at', 'updated_at']
);

// EXÁMENES
syncSheetData(
    $service, $spreadsheetId, 'examenes!A:H', 'examenes', $pdo,
    ['id', 'nombre', 'identificacion', 'tipo_identificacion', 'empresa', 'tipo_de_examen', 'aptitud', 'fecha_examen'],
    [3 => 'CC'] // Reemplazar columna 3 con 'CC'
);

// EQUIPOS
syncSheetData(
    $service, $spreadsheetId, 'equipos!A:J', 'equipos', $pdo,
    ['codigo', 'empresa', 'inspeccion', 'nombre_de_equipo', 'marca_del_equipo',
     'serie', 'lote', 'autoriza_su_uso', 'link', 'vigencia']
);

// ANCLAJES
syncSheetData(
    $service, $spreadsheetId, 'anclajes!A:J', 'anclajes', $pdo,
    ['codigo', 'empresa', 'ubicacion', 'lote', 'serie', 'marca',
     'fecha_instalacion', 'apto', 'link', 'vigencia']
);

// --- Mensaje final y cierre ---
sendSSE("🎉 Sincronización completada correctamente.");
exit();
