// Datos de la base de datos
$servername = "127.0.0.1";  
$username = "cumbreco_certificados";  
$password = "CumbreColombia.com";  
$dbname = "cumbreco_certificados";  

// Crear la conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Comprobar la conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
} else {
    echo "Conexión exitosa a la base de datos.";
}
