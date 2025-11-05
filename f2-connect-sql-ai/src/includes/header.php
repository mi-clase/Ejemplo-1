<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// echo __DIR__ . "<br>";
// echo $_SERVER['HTTP_HOST'] . "<br>";
// echo $_SERVER['PHP_SELF'] . "<br>";
// echo dirname($_SERVER['PHP_SELF']) . "<br>";
// echo $_SERVER['DOCUMENT_ROOT'] . "<br>";
// echo $_SERVER['SCRIPT_FILENAME'] . "<br>";


/**
 * Obtiene la ruta base del proyecto de forma dinámica
 */
function getBaseUrl() {
    $php_self = $_SERVER['PHP_SELF'];
    $search_str = '/src/';
    $pos = strpos($php_self, $search_str);
    $base_path = dirname($_SERVER['PHP_SELF']);
    if ($pos !== false) {
        $base_path = substr($php_self, 0, $pos);       
    }
    $base_path = $base_path;
    // $base_path .= '/'; 
    return $base_path;
}
$baseUrl = getBaseUrl();
?>


<!-- <head>
    <link rel="stylesheet" href="<?php echo $baseUrl; ?> /src/includes/header.css">
</head> -->
<div class="header-session">
    <div class="nav-session">
        <a href="<?php echo $baseUrl; ?>/index.php">Inicio</a>
        <!-- <a href="">Inicio</a> -->
        <?php
       
        
        // Comprueba si el usuario está logueado verificando una variable de sesión
        if (isset($_SESSION['autenticado']) && $_SESSION['autenticado'] === true) {
            // Si está logueado, muestra el botón de cerrar sesión
            echo '<a href="' . $baseUrl . '/src/modulos/auth/logout.php">Cerrar sesión</a>';
        } else {
            // Si no está logueado, muestra el botón de iniciar sesión
            echo '<a href="' . $baseUrl . '/src/modulos/auth/auth.component.php">Iniciar sesión</a>';
        }
        ?>
    </div>
</div>



<?php

?>