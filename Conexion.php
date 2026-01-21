<?php
$conn = new mysqli("localhost", "chaimae", "123456", "inmobiliaria");
// Verificar conexión
if ($conn->connect_error) {
    die("Error en la conexión: " . $conn->connect_error);
}
// Devolver el objeto de conexión
return $conn;
?>