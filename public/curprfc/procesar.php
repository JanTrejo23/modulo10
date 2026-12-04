<?php

session_start();

// Solo se acepta POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.php');
    exit;
}

// Recibir datos
$curp = filter_input(INPUT_POST, 'curp', FILTER_UNSAFE_RAW);
$rfc = filter_input(INPUT_POST, 'rfc', FILTER_UNSAFE_RAW);

// Limpiar y convertir a mayúsculas
$curp = strtoupper(trim($curp ?? ''));
$rfc = strtoupper(trim($rfc ?? ''));

// Validar CURP (18 caracteres)
$curpValido = preg_match(
    '/^[A-Z][AEIOU][A-Z]{2}[0-9]{6}[HM][A-Z]{5}[A-Z0-9][0-9]$/',
    $curp
) === 1;

// Validar RFC (12 o 13 caracteres)
$rfcValido = preg_match(
    '/^(?:[A-ZÑ&]{3}|[A-ZÑ&]{4})[0-9]{6}[A-Z0-9]{3}$/',
    $rfc
) === 1;

// Verificar errores
if (
    $curp === '' || $rfc === '' ||
    !$curpValido || !$rfcValido
) {

    $_SESSION['error'] = 'Error: La CURP o el RFC no tienen un formato válido.';

    $_SESSION['previo'] = [
        'curp' => $curp,
        'rfc' => $rfc
    ];

    header('Location: form.php');
    exit;
}

// Guardar datos válidos
$_SESSION['curp'] = $curp;
$_SESSION['rfc'] = $rfc;

header('Location: resultado.php');
exit;
