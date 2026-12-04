<?php

session_start();

// Solo se acepta POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.php');
    exit;
}

// Recibir y validar nombre
$nombre = filter_input(INPUT_POST, 'nombre', FILTER_UNSAFE_RAW);
$nombre = trim($nombre ?? '');

$nombreValido = $nombre !== '' &&
    preg_match('/^\p{L}+(?: \p{L}+)*$/u', $nombre) === 1;

// Validar correo electrónico
$correo = filter_input(INPUT_POST, 'correo', FILTER_VALIDATE_EMAIL);

// Validar edad entre 18 y 100 años
$edad = filter_input(
    INPUT_POST,
    'edad',
    FILTER_VALIDATE_INT,
    [
        'options' => [
            'min_range' => 18,
            'max_range' => 100
        ]
    ]
);

// Verificar si hubo errores
if ($nombreValido === false || $correo === false || $edad === false
    || $correo === null || $edad === null) {

    $_SESSION['error'] = 'Los datos ingresados no son válidos. Verifica el nombre, correo y edad (18 a 100 años).';

    $_SESSION['previo'] = [
        'nombre' => $nombre,
        'correo' => $_POST['correo'] ?? '',
        'edad' => $_POST['edad'] ?? ''
    ];

    header('Location: form.php');
    exit;
}

// Guardar datos válidos
$_SESSION['nombre'] = $nombre;
$_SESSION['correo'] = $correo;
$_SESSION['edad'] = $edad;

header('Location: resultado.php');
exit;
