<?php
$host = "localhost";
$user = "root"; 
$pass = "12345";  
$db   = "academia";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
echo "Conexión correcta a la base de datos<br>";

// Consulta usuarios
$result = $conn->query("SELECT id, name, role_id FROM users");
while ($row = $result->fetch_assoc()) {
    echo $row['id']." - ".$row['name']." (".$row['role_id'].")<br>";
}

$conn->close();
?>
