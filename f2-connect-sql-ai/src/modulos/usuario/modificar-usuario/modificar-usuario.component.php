<?php
session_start();

require_once 'lista-usuario.controller.php';

// Verificar que se recibió el ID por POST
if (!isset($_POST['id']) || empty($_POST['id'])) {
    $_SESSION['error'] = "No se proporcionó un ID de usuario válido";
    header('Location: ../lista-usuario/lista-usuario.component.php');
    exit();
}

// Obtener el ID del usuario
$idUsuario = $_POST['id'];

// Instanciar el controlador y obtener los datos del usuario
$listaUsuarioController = new ListaUsuarioController();
$usuario = $listaUsuarioController->obtenerUsuarioPorId($idUsuario);

// Verificar si se encontró el usuario
if ($usuario === false) {
    $_SESSION['error'] = "No se encontró el usuario con ID: " . htmlspecialchars($idUsuario);
    header('Location: ../lista-usuario/lista-usuario.component.php');
    exit();
}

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
    <title>Modificar Usuario</title>
    <link rel="stylesheet" href="modificar-usuario.component.css">
</head>
<body>
    <header class="page-header">
        <h1>Modificar Usuario</h1>
    </header>
    <div class="container">
        <a href="../lista-usuario/lista-usuario.component.php">Volver a la lista</a>
        
        <h2>Editar Datos del Usuario</h2>
        
        <?php if (!empty($exito)): ?>
            <div class="mensaje-exito">
                <?php echo htmlspecialchars($exito); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($errores)): ?>
            <div class="mensajes-error">
                <strong>Se encontraron los siguientes errores:</strong>
                <ul>
                    <?php foreach ($errores as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <form action="actualizar-usuario.controller.php" method="POST" class="programmer-form">
            <!-- Campo oculto para el ID -->
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($usuario['id']); ?>">
            
            <!-- Campo Usuario -->
            <div class="form-group">
                <label for="usuario">Nombre de Usuario:</label>
                <input type="text" id="usuario" name="usuario" value="<?php echo htmlspecialchars($usuario['usuario']); ?>" required>
            </div>

            <!-- Campo Clave -->
            <div class="form-group">
                <label for="clave">Clave de Acceso:</label>
                <input type="text" id="clave" name="clave" value="<?php echo htmlspecialchars($usuario['clave']); ?>" required>
                <small>Nota: La clave está hasheada. Ingresa una nueva clave si deseas cambiarla.</small>
            </div>

            <!-- Campo Rol -->
            <div class="form-group">
                <label for="rol">Rol:</label>
                <select id="rol" name="rol" class="form-control" required>
                    <option value="user" <?php echo ($usuario['rol'] === 'user') ? 'selected' : ''; ?>>Usuario Normal</option>
                    <option value="admin" <?php echo ($usuario['rol'] === 'admin') ? 'selected' : ''; ?>>Administrador</option>
                </select>
            </div>

            <!-- Checkbox - Lenguajes de Programación -->
            <div class="form-group">
                <label>Lenguajes de Programación:</label>
                <div class="checkbox-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="lenguajes[]" value="JavaScript">
                        JavaScript
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="lenguajes[]" value="Python">
                        Python
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="lenguajes[]" value="Java">
                        Java
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="lenguajes[]" value="C++">
                        C++
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="lenguajes[]" value="PHP">
                        PHP
                    </label>
                </div>
            </div>

            <!-- Radio Button - Nivel de Experiencia -->
            <div class="form-group">
                <label>Nivel de Experiencia:</label>
                <div class="radio-group">
                    <label class="radio-label">
                        <input type="radio" name="experiencia" value="principiante" required <?php echo ($usuario['experiencia'] === 'principiante') ? 'checked' : ''; ?>>
                        Principiante
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="experiencia" value="intermedio" required <?php echo ($usuario['experiencia'] === 'intermedio') ? 'checked' : ''; ?>>
                        Intermedio
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="experiencia" value="avanzado" required <?php echo ($usuario['experiencia'] === 'avanzado') ? 'checked' : ''; ?>>
                        Avanzado
                    </label>
                </div>
            </div>

            <!-- Combobox - Especialización -->
            <div class="form-group">
                <label for="especializacion">Especialización en Programación:</label>
                <select id="especializacion" name="especializacion" required>
                    <option value="">Seleccione una especialización</option>
                    <option value="desarrollo-web" <?php echo ($usuario['especializacion'] === 'desarrollo-web') ? 'selected' : ''; ?>>Desarrollo Web</option>
                    <option value="desarrollo-movil" <?php echo ($usuario['especializacion'] === 'desarrollo-movil') ? 'selected' : ''; ?>>Desarrollo Móvil</option>
                    <option value="desarrollo-juegos" <?php echo ($usuario['especializacion'] === 'desarrollo-juegos') ? 'selected' : ''; ?>>Desarrollo de Juegos</option>
                    <option value="ciencia-datos" <?php echo ($usuario['especializacion'] === 'ciencia-datos') ? 'selected' : ''; ?>>Ciencia de Datos</option>
                    <option value="inteligencia-artificial" <?php echo ($usuario['especializacion'] === 'inteligencia-artificial') ? 'selected' : ''; ?>>Inteligencia Artificial</option>
                    <option value="desarrollo-backend" <?php echo ($usuario['especializacion'] === 'desarrollo-backend') ? 'selected' : ''; ?>>Desarrollo Backend</option>
                    <option value="desarrollo-frontend" <?php echo ($usuario['especializacion'] === 'desarrollo-frontend') ? 'selected' : ''; ?>>Desarrollo Frontend</option>
                    <option value="devops" <?php echo ($usuario['especializacion'] === 'devops') ? 'selected' : ''; ?>>DevOps</option>
                    <option value="seguridad-informatica" <?php echo ($usuario['especializacion'] === 'seguridad-informatica') ? 'selected' : ''; ?>>Seguridad Informática</option>
                </select>
            </div>

            <!-- Botones -->
            <div class="form-buttons">
                <button type="submit" class="btn-submit">Guardar Cambios</button>
                <a href="../lista-usuario/lista-usuario.component.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>

        <!-- Formulario para eliminar usuario -->
        <div style="margin-top: 30px; padding-top: 20px; border-top: 2px solid #dc3545;">
            <h3 style="color: #dc3545;">Zona de Peligro</h3>
            <p>Esta acción no se puede deshacer. El usuario será eliminado permanentemente.</p>
            <form action="retirar-usuario.controller.php" method="POST" onsubmit="return confirm('¿Está seguro de que desea eliminar este usuario? Esta acción no se puede deshacer.');">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($usuario['id']); ?>">
                <button type="submit" class="btn-delete" style="background-color: #dc3545; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer;">Eliminar Usuario</button>
            </form>
        </div>
    </div>
</body>
</html>