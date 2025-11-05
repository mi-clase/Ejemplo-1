<?php

include_once "lista-usuario.controller.php";

$listaUsuarioController = new ListaUsuarioController();
$usuarios = $listaUsuarioController->obtenerUsuarios();

// echo "Datos: " . json_encode($usuarios);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mostrar Usuario</title>
    <link rel="stylesheet" href="lista-usuario.component.css">
</head>
<body>
    <h1>Mostrar Usuario</h1>
    <a href="../../../../index.php">Volver al inicio</a>
    
    <?php if (empty($usuarios)): ?>
        <p>No hay usuarios registrados en la base de datos.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>Usuario</th>
                <th>Clave</th>
                <th>Experiencia</th>
                <th>Especializacion</th>
                <th>Acciones</th>
            </tr>
            <?php foreach ($usuarios as $usuario): ?>
            <tr>
                <form action="../modificar-usuario/modificar-usuario.component.php" method="POST">
                    <td>
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($usuario['id']); ?>">
                        <?php echo htmlspecialchars($usuario['usuario']); ?>
                    </td>
                    <td><?php echo htmlspecialchars($usuario['clave']); ?></td>
                    <td><?php echo htmlspecialchars($usuario['experiencia']); ?></td>
                    <td><?php echo htmlspecialchars($usuario['especializacion']); ?></td>
                    <td>
                        <button type="submit">Modificar</button>
                    </td>
                </form>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>