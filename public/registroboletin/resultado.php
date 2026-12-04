<?php

session_start();

if (!isset($_SESSION['nombre'])) {
    header('Location: form.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro exitoso</title>
</head>
<body>

    <h1>¡Registro exitoso!</h1>

    <p>Los datos se registraron correctamente.</p>

    <p>Nombre: <?php echo htmlspecialchars($_SESSION['nombre']); ?></p>

    <p>Correo: <?php echo htmlspecialchars($_SESSION['correo']); ?></p>

    <p>Edad: <?php echo htmlspecialchars((string)$_SESSION['edad']); ?></p>

</body>
</html>
