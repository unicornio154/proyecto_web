<?php
// Crea la conexión a la base de datos
$conexion = mysqli_connect("localhost", "root", "", "proyecto_web");

// Verifica si la conexión fue exitosa
if (!$conexion) {
    die("Error de conexión"); // Detiene el programa si falla la conexión
}
?>