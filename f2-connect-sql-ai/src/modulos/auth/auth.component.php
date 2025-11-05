<?php
session_start();

// Obtener mensajes de sesión
$errores = $_SESSION['errores'] ?? [];
$exito = $_SESSION['exito'] ?? '';

// Limpiar mensajes de sesión
unset($_SESSION['errores']);
unset($_SESSION['exito']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="auth.component.css">

</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1>Iniciar Sesión</h1>
            <p>Ingresa tus credenciales para acceder al sistema</p>
        </div>

        <?php if (!empty($exito)): ?>
            <div class="mensaje-exito">
                <?php echo htmlspecialchars($exito); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($errores)): ?>
            <div class="mensajes-error">
                <strong>Error:</strong>
                <ul>
                    <?php foreach ($errores as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        

        <form action="auth.controller.php" method="POST">
            <div class="form-group">
                <label for="usuario">Usuario</label>
                <input type="text" id="usuario" name="usuario" placeholder="Ingresa tu usuario" required autofocus>
            </div>

            <div class="form-group">
                <label for="clave">Contraseña</label>
                <input type="password" id="clave" name="clave" placeholder="Ingresa tu contraseña" required>
            </div>

            <button type="submit" class="btn-login">Iniciar Sesión</button>
        </form>

        <div class="login-footer">
            <a href="../../../index.php">Volver al inicio</a>
        </div>
    </div>
</body>
</html>
