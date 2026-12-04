<?php

session_start();

$error = $_SESSION['error'] ?? '';
$nombre = $_SESSION['previo']['nombre'] ?? '';
$correo = $_SESSION['previo']['correo'] ?? '';
$edad = $_SESSION['previo']['edad'] ?? '';

unset($_SESSION['error'], $_SESSION['previo']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de registro</title>
</head>
<body>

<h1>Formulario de registro</h1>
<p>Solo para mayores de 18</p>

<?php if ($error): ?>
    <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<form action="procesar.php" method="POST">

    Nombre:<br>
    <input type="text" name="nombre"
    value="<?php echo htmlspecialchars($nombre); ?>" required>
    <br><br>

    Correo electrónico:<br>
    <input type="email" name="correo"
    value="<?php echo htmlspecialchars($correo); ?>" required>
    <br><br>

    Edad:<br>
    <input type="number" name="edad"
    value="<?php echo htmlspecialchars($edad); ?>" min="1" required>
    <br><br>

    <input type="submit" value="Registrarse">

</form>

</body>
</html>
