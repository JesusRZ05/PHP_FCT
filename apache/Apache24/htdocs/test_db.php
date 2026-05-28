<?php
$conn = new mysqli("localhost", "root", "root");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Conectado a la base de datos MySQL";
?>
