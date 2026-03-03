<?php
// Incluye la conexión a la base de datos
include("../config/conexion.php");

// Inicia la sesión
session_start();

// Verifica que el usuario haya iniciado sesión
if (!isset($_SESSION['usuario'])) {
    header("Location: ../views/login.html");
    exit();
}

// Obtiene los datos enviados por el formulario
$nombre = $_POST['nombre'];
$telefono = $_POST['telefono'];
$usuario = $_SESSION['usuario'];

// Consulta para obtener el ID del usuario según su correo
$sql_usuario = "SELECT id FROM usuarios WHERE correo='$usuario'";
$result = mysqli_query($conexion, $sql_usuario);
$fila = mysqli_fetch_assoc($result);
$usuario_id = $fila['id'];

// Inserta el contacto en la base de datos
$sql = "INSERT INTO contactos (nombre, telefono, usuario_id)
        VALUES ('$nombre','$telefono','$usuario_id')";

// Verifica si la inserción fue exitosa
if (mysqli_query($conexion, $sql)) {
    header("Location: ../views/dashboard.php"); // Redirige al panel
    exit();
} else {
    echo "Error al guardar contacto";
}
?>