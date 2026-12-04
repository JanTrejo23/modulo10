<?php

session_start();

// Solo se acepta POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.php');
    exit;
}

// Recibir datos
$password = filter_input(INPUT_POST, 'password', FILTER_UNSAFE_RAW);
$confirmar = filter_input(INPUT_POST, 'confirmar', FILTER_UNSAFE_RAW);

// Arreglo de errores
$errores = [];

// Verificar campos vacíos o no recibidos
if ($password === null || $password === false || $password === '') {
    $errores[] = 'Debes ingresar una contraseña.';
}

if ($confirmar === null || $confirmar === false || $confirmar === '') {
    $errores[] = 'Debes confirmar tu contraseña.';
}

// Validar reglas si se recibió la contraseña
if ($password !== null && $password !== false && $password !== '') {

    // Longitud mínima y máxima
    if (strlen($password) < 8) {
        $errores[] = 'La contraseña debe tener mínimo 8 y máximo 24 caracteres.';
    }

    if (strlen($password) > 24) {
        $errores[] = 'La contraseña no debe superar los 24 caracteres.';
    }

    // Letra minúscula
    if (!preg_match('/[a-z]/', $password)) {
        $errores[] = 'La contraseña debe contener al menos una letra minúscula.';
    }

    // Letra mayúscula
    if (!preg_match('/[A-Z]/', $password)) {
        $errores[] = 'La contraseña debe contener al menos una letra mayúscula.';
    }

    // Número
    if (!preg_match('/[0-9]/', $password)) {
        $errores[] = 'La contraseña debe contener al menos un número.';
    }

    // Carácter especial
    if (!preg_match('/[^a-zA-Z0-9]/', $password)) {
        $errores[] = 'La contraseña debe contener al menos un carácter especial.';
    }

    // Espacios y saltos de línea
    if (preg_match('/\s/', $password)) {
        $errores[] = 'La contraseña no debe contener espacios en blanco ni saltos de línea.';
    }
}

// Comparar contraseñas
if (
    $password !== null && $password !== false &&
    $confirmar !== null && $confirmar !== false &&
    $password !== $confirmar
) {
    $errores[] = 'Las contraseñas no coinciden.';
}

// Comprobar errores
if (!empty($errores)) {
    $_SESSION['errores'] = $errores;
    header('Location: form.php');
    exit;
}

// Validación exitosa
$_SESSION['password_valida'] = true;

header('Location: resultado.php');
exit;
