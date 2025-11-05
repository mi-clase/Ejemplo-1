<?php
session_start();

// Verificar si el usuario está autenticado
if (!isset($_SESSION['autenticado']) || $_SESSION['autenticado'] !== true) {
    header('Location: ../../../../index.php');
    exit();
}

// Función para verificar si el usuario tiene un rol específico
function tieneRol($rolRequerido) {
    return isset($_SESSION['rol']) && $_SESSION['rol'] === $rolRequerido;
}

// Función para verificar múltiples roles
function tieneAlgunRol($rolesPermitidos) {
    return isset($_SESSION['rol']) && in_array($_SESSION['rol'], $rolesPermitidos);
}
?>


<!-- Para cualquier usuario autenticado: -->
<?php
/*
require_once __DIR__ . '/../auth/verificar-sesion.php';

// Verificar que sea admin
if (!tieneRol('admin')) {
    $_SESSION['errores'] = ['No tienes permisos para acceder a esta página'];
    header('Location: ../index.php');
    exit();
}
*/

// Resto del código de la página
?>




<!-- Para páginas con múltiples roles permitidos: -->
<?php

/*
require_once __DIR__ . '/../auth/verificar-sesion.php';

// Verificar que sea admin o moderador
if (!tieneAlgunRol(['admin', 'moderador'])) {
    $_SESSION['errores'] = ['No tienes permisos para acceder a esta página'];
    header('Location: ../index.php');
    exit();
}
*/

// Resto del código de la página
?>