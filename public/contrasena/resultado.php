<?php

session_start();

if (!isset($_SESSION['password_valida'])) {
    header('Location: form.php');
    exit;
}

unset($_SESSION['password_valida']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro exitoso</title>
</head>
<body>

<h1>¡Contraseña válida!</h1>

<p>La contraseña cumple con todas las reglas.</p>
<p>La confirmación de contraseña es correcta.</p>

</body>
</html>
