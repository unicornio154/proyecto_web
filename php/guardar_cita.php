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
$fecha = $_POST['fecha'];
$descripcion = $_POST['descripcion'];
$usuario = $_SESSION['usuario'];

// Consulta para obtener el ID del usuario según su correo
$sql_usuario = "SELECT id FROM usuarios WHERE correo='$usuario'";
$result = mysqli_query($conexion, $sql_usuario);
$fila = mysqli_fetch_assoc($result);
$usuario_id = $fila['id'];

// Inserta la nueva cita en la base de datos
$sql = "INSERT INTO citas (fecha, descripcion, usuario_id)
        VALUES ('$fecha','$descripcion','$usuario_id')";

// Verifica si la inserción fue exitosa
if (mysqli_query($conexion, $sql)) {
    header("Location: ../views/dashboard.php"); // Redirige al panel
    exit();
} else {
    echo "Error al guardar cita";
}
?>