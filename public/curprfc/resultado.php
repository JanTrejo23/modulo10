<?php

session_start();

if (!isset($_SESSION['curp']) || !isset($_SESSION['rfc'])) {
    header('Location: form.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Validación exitosa</title>
</head>
<body>

<h1>¡Registro de CURP y RFC exitoso!</h1>

<p>La CURP y el RFC tienen un formato válido.</p>

<p>CURP: <?php echo htmlspecialchars($_SESSION['curp']); ?></p>

<p>RFC: <?php echo htmlspecialchars($_SESSION['rfc']); ?></p>

<p><a href="form.php">Regresar al formulario</a></p>

</body>
</html>
