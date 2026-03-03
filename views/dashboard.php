<?php
// Inicia la sesión
session_start();

// Verifica si el usuario ha iniciado sesión
if (!isset($_SESSION['usuario'])) {
    header("Location: login.html"); // Redirige al login si no hay sesión
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Panel Principal</title>
</head>
<body>

<!-- Muestra el usuario almacenado en la sesión -->
<h2>Bienvenido <?php echo $_SESSION['usuario']; ?></h2>

<hr>

<h3>Registrar Contacto</h3>

<!-- Formulario para guardar un contacto -->
<form action="../php/guardar_contacto.php" method="POST">

    <label>Nombre del contacto:</label><br>
    <input type="text" name="nombre"><br><br>

    <label>Teléfono:</label><br>
    <input type="text" name="telefono"><br><br>

    <button type="submit">Guardar Contacto</button>

</form>

<hr>

<h3>Registrar Cita</h3>

<!-- Formulario para guardar una cita -->
<form action="../php/guardar_cita.php" method="POST">

    <label>Fecha:</label><br>
    <input type="date" name="fecha"><br><br>

    <label>Descripción:</label><br>
    <input type="text" name="descripcion"><br><br>

    <button type="submit">Guardar Cita</button>

</form>

<hr>

<!-- Enlace para regresar al inicio (cerrar sesión) -->
<a href="../index.php">Cerrar sesión</a>

</body>
</html>