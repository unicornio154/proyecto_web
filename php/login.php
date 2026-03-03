<?php
// Incluye la conexión a la base de datos
include("../config/conexion.php");

// Inicia la sesión
session_start();

// Verifica si el formulario fue enviado por método POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Verifica que existan los campos correo y password
    if (isset($_POST['correo']) && isset($_POST['password'])) {

        // Obtiene los datos del formulario
        $correo = $_POST['correo'];
        $password = sha1($_POST['password']); // Encripta la contraseña

        // Consulta para validar usuario y contraseña
        $sql = "SELECT * FROM usuarios 
                WHERE correo='$correo' AND password='$password'";

        $resultado = mysqli_query($conexion, $sql);

        // Si encuentra coincidencia, inicia sesión
        if (mysqli_num_rows($resultado) > 0) {
            $_SESSION['usuario'] = $correo;
            header("Location: ../views/dashboard.php");
            exit();
        } else {
            echo "Datos incorrectos";
        }

    } else {
        echo "Faltan datos del formulario";
    }

} else {
    // Si se intenta acceder sin enviar formulario, redirige al login
    header("Location: ../views/login.html");
    exit();
}
?>