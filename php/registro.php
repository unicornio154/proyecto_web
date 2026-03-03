<?php
// Incluye la conexión a la base de datos
include("../config/conexion.php");

// Obtiene los datos enviados por el formulario
$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$password = sha1($_POST['password']); // Encripta la contraseña

// Inserta el nuevo usuario en la base de datos
$sql = "INSERT INTO usuarios (nombre, correo, password)
        VALUES ('$nombre','$correo','$password')";

// Verifica si el registro fue exitoso
if (mysqli_query($conexion, $sql)) {
    header("Location: ../views/login.html"); // Redirige al login
    exit();
} else {
    echo "Error al registrar usuario";
}
?>