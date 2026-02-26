<?php
$conn = new mysqli("localhost", "chaimae", "123456", "inmobiliaria");

if ($conn->connect_error) {
    die("Error en la conexión: " . $conn->connect_error);
}

return $conn;
?>