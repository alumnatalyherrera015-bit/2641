<?php
$conexion = new mysqli("localhost", "root", "", "nataly");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$nombre = $_POST['nombre'];
$email = $_POST['email'];
$telefono = $_POST['telefono'];
$comentarios = $_POST['comentarios'];

$sql = "INSERT INTO bd (`Nombre`, `Correo`, `Telefono`, `Comentarios`)
        VALUES ('$nombre', '$email', '$telefono', '$comentarios')";

if ($conexion->query($sql) === TRUE) {
    // Redirecciona a index.html
    header("Location: index.html");
    exit();
} else {
    echo "Error: " . $conexion->error;
}

$conexion->close();
?>
