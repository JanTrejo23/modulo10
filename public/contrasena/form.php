<?php

session_start();

$errores = $_SESSION['errores'] ?? [];
unset($_SESSION['errores']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de contraseña</title>
</head>
<body>

<h1>Registro de contraseña</h1>

<?php if (!empty($errores)): ?>
    <div style="color:red;">
        <h3>Corrige los siguientes errores:</h3>
        <?php foreach ($errores as $error): ?>
            <p><?php echo htmlspecialchars($error); ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form action="procesar.php" method="POST">

    Contraseña:<br>
    <input type="password" name="password" required>
    <br><br>

    Confirmar contraseña:<br>
    <input type="password" name="confirmar" required>
    <br><br>

    <p>LA contraseña debe contener:</p>
            <ul>
                <li>Almenos una letra minúscula</li>
                <li>Almenos una letra minúscula,</li>
                <li>Almenos una letra mayúscula,</li>
                <li>Almenos un número,</li>
                <li>Almenos un carácter especial.</li>
                <li>No puede contener espacios en blanco ni saltos de línea</li>
                <li>Debe de tener una longitud mínima de 8 y 24 caracteres como máximo.</li>
            </ul>

    <input type="submit" value="Validar contraseña">

</form>

</body>
</html>
