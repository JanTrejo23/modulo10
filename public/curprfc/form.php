<?php

session_start();

$error = $_SESSION['error'] ?? '';
$previo = $_SESSION['previo'] ?? [];

unset($_SESSION['error'], $_SESSION['previo']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Validación CURP y RFC</title>
</head>
<body>

<h1>Validación de CURP y RFC</h1>

<?php if ($error): ?>
    <p style="color:red;">
        <?php echo htmlspecialchars($error); ?>
    </p>
<?php endif; ?>

<form action="procesar.php" method="POST">

    CURP:<br>
    <input type="text" name="curp" maxlength="18"
    value="<?php echo htmlspecialchars($previo['curp'] ?? ''); ?>" required>
    <br><br>

    RFC:<br>
    <input type="text" name="rfc" maxlength="13"
    value="<?php echo htmlspecialchars($previo['rfc'] ?? ''); ?>" required>
    <br><br>

    <input type="submit" value="Validar">

</form>

</body>
</html>
