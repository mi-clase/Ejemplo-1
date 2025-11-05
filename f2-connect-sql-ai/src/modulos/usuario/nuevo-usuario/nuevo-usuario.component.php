<?php

require_once __DIR__ . '../../../auth/verificar-sesion.php';



// Verificar que sea admin
if (!tieneRol('admin')) {
    $_SESSION['errores'] = ['No tienes permisos para acceder a esta página'];
    header('Location: ../../../../index.php');
    exit();
}

// Resto del código de la página
?>



<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Obtener mensajes de sesión
$errores = $_SESSION['errores'] ?? [];
$exito = $_SESSION['exito'] ?? '';
$datosFormulario = $_SESSION['datos_formulario'] ?? [];

// Limpiar mensajes de sesión
unset($_SESSION['errores']);
unset($_SESSION['exito']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Programador</title>
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="../../../../public/css/sweetalert2.min.css">
    <link rel="stylesheet" href="nuevo-usuario.component.css">
    <link rel="stylesheet" href="../../../includes/header.css">
    <!-- Just Validate CSS -->
    <link rel="stylesheet" href="../../../../public/css/just-validate.css">
    <!-- Font Awesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .mensaje-exito {
            background-color: #d4edda;
            color: #155724;
            padding: 15px;
            margin: 15px 0;
            border: 1px solid #c3e6cb;
            border-radius: 5px;
            font-weight: bold;
        }
        .mensajes-error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 15px;
            margin: 15px 0;
            border: 1px solid #f5c6cb;
            border-radius: 5px;
        }
        .mensajes-error ul {
            margin: 5px 0;
            padding-left: 20px;
        }
        .mensajes-error li {
            margin: 5px 0;
        }
    </style>
</head>
<body>
<?php
include '../../../includes/header.php'; // Incluye el archivo de cabecera
?>    


    <header class="page-header">
        <h1>Almacenar en Base de Datos</h1>
    </header>
    <div class="container">
        <a href="../../../../index.php">Volver a inicio</a>
        

        <h2>Formulario de Registro de Programador</h2>
        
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
        
        <form id="nuevoUsuarioForm" action="nuevo-usuario.controller.php" method="POST" class="programmer-form">
            <!-- Campo Nombre -->
            <div class="form-group">
                <label for="usuario">Nombre de Usuario:</label>
                <input type="text" id="usuario" name="usuario" value="<?php echo htmlspecialchars($datosFormulario['usuario'] ?? ''); ?>">
            </div>

            <!-- Campo clave de acceso -->
            <div class="form-group">
                <label for="clave">Clave de Acceso:</label>
                <input type="text" id="clave" name="clave" value="<?php echo htmlspecialchars($datosFormulario['clave'] ?? ''); ?>">
            </div>

            <!-- Campo Rol -->
            <div class="form-group">
                <label for="rol">Rol:</label>
                <select id="rol" name="rol" class="form-control" required>
                    <option value="user" <?php echo isset($datosFormulario['rol']) && $datosFormulario['rol'] === 'user' ? 'selected' : ''; ?>>Usuario Normal</option>
                    <option value="admin" <?php echo isset($datosFormulario['rol']) && $datosFormulario['rol'] === 'admin' ? 'selected' : ''; ?>>Administrador</option>
                </select>
            </div>

            <!-- Checkbox - Lenguajes de Programación -->
            <div class="form-group" id="lenguajes">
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
                <div class="radio-group" id="experiencia">
                    <label class="radio-label">
                        <input type="radio" name="experiencia" value="principiante" required <?php echo (isset($datosFormulario['experiencia']) && $datosFormulario['experiencia'] === 'principiante') ? 'checked' : ''; ?>>
                        Principiante
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="experiencia" value="intermedio" required <?php echo (isset($datosFormulario['experiencia']) && $datosFormulario['experiencia'] === 'intermedio') ? 'checked' : ''; ?>>
                        Intermedio
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="experiencia" value="avanzado" required <?php echo (isset($datosFormulario['experiencia']) && $datosFormulario['experiencia'] === 'avanzado') ? 'checked' : ''; ?>>
                        Avanzado
                    </label>
                </div>
            </div>

            <!-- Combobox - Especialización -->
            <div class="form-group">
                <label for="especializacion">Especialización en Programación:</label>
                <select id="especializacion" name="especializacion" id="especializacion" required>
                    <option value="">Seleccione una especialización</option>
                    <option value="desarrollo-web" <?php echo (isset($datosFormulario['especializacion']) && $datosFormulario['especializacion'] === 'desarrollo-web') ? 'selected' : ''; ?>>Desarrollo Web</option>
                    <option value="desarrollo-movil" <?php echo (isset($datosFormulario['especializacion']) && $datosFormulario['especializacion'] === 'desarrollo-movil') ? 'selected' : ''; ?>>Desarrollo Móvil</option>
                    <option value="desarrollo-juegos" <?php echo (isset($datosFormulario['especializacion']) && $datosFormulario['especializacion'] === 'desarrollo-juegos') ? 'selected' : ''; ?>>Desarrollo de Juegos</option>
                    <option value="ciencia-datos" <?php echo (isset($datosFormulario['especializacion']) && $datosFormulario['especializacion'] === 'ciencia-datos') ? 'selected' : ''; ?>>Ciencia de Datos</option>
                    <option value="inteligencia-artificial" <?php echo (isset($datosFormulario['especializacion']) && $datosFormulario['especializacion'] === 'inteligencia-artificial') ? 'selected' : ''; ?>>Inteligencia Artificial</option>
                    <option value="desarrollo-backend" <?php echo (isset($datosFormulario['especializacion']) && $datosFormulario['especializacion'] === 'desarrollo-backend') ? 'selected' : ''; ?>>Desarrollo Backend</option>
                    <option value="desarrollo-frontend" <?php echo (isset($datosFormulario['especializacion']) && $datosFormulario['especializacion'] === 'desarrollo-frontend') ? 'selected' : ''; ?>>Desarrollo Frontend</option>
                    <option value="devops" <?php echo (isset($datosFormulario['especializacion']) && $datosFormulario['especializacion'] === 'devops') ? 'selected' : ''; ?>>DevOps</option>
                    <option value="seguridad-informatica" <?php echo (isset($datosFormulario['especializacion']) && $datosFormulario['especializacion'] === 'seguridad-informatica') ? 'selected' : ''; ?>>Seguridad Informática</option>
                </select>
            </div>

            <!-- Botones -->
            <div class="form-buttons">
                <button type="submit" class="btn-submit">Enviar Formulario</button>
                <button type="reset" class="btn-reset">Limpiar Formulario</button>
            </div>
        </form>
    </div>

    <!-- SweetAlert2 JS -->
    <script src="../../../../public/js/sweetalert2.min.js"></script>
    <!-- SweetAlert Helper -->
    <script src="../../../../public/js/sweetalert-helper.js"></script>
    <!-- Just Validate JS -->
    <script src="../../../../public/js/just-validate.production.min.js"></script>
    <?php if (!empty($exito)): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            SweetAlertHelper.toast('<?php echo addslashes($exito); ?>', 'success');
        });
    </script>
    <?php endif; ?>
    
    <script>
        // Inicializar Just Validate
        document.addEventListener('DOMContentLoaded', function() {
            const validation = new JustValidate('#nuevoUsuarioForm', {
                validateBeforeSubmitting: true,
                errorFieldCssClass: 'is-invalid',
                errorLabelCssClass: 'error-label',
                successFieldCssClass: 'is-valid',
                errorLabelStyle: {
                    color: '#ff3860',
                    marginTop: '0.5rem',
                    fontSize: '0.85rem',
                    display: 'block'
                },
                focusInvalidField: true,
                lockForm: true
            });

            // Validación de campos
            validation
                // Validación de usuario
                .addField('#usuario', [
                    {
                        rule: 'required',
                        errorMessage: 'El nombre de usuario es obligatorio',
                    },
                    {
                        rule: 'minLength',
                        value: 3,
                        errorMessage: 'El nombre debe tener al menos 3 caracteres',
                    },
                    {
                        rule: 'maxLength',
                        value: 50,
                        errorMessage: 'El nombre no puede tener más de 50 caracteres',
                    }
                ])
                // Validación de contraseña
                .addField('#clave', [
                    {
                        rule: 'required',
                        errorMessage: 'La contraseña es obligatoria',
                    },
                    {
                        rule: 'password',
                        errorMessage: 'La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula y un número',
                    },
                    {
                        rule: 'minLength',
                        value: 8,
                        errorMessage: 'La contraseña debe tener al menos 8 caracteres',
                    }
                ])
                // Validación de rol
                .addField('#rol', [
                    {
                        rule: 'required',
                        errorMessage: 'Debes seleccionar un rol',
                    }
                ])
                // Validación de experiencia
                .addRequiredGroup('#experiencia',
                    'Debes seleccionar tu nivel de experiencia',
                    {
                        position: 'bottom',
                        tooltip: {
                            position: 'right'
                        }
                    }
                )
                // Validación de especialización
                .addField('#especializacion', [
                    {
                        rule: 'required',
                        errorMessage: 'Debes seleccionar una especialización',
                    }
                ])
                // Validación de al menos un lenguaje seleccionado
                .addRequiredGroup('#lenguajes',
                    'Debes seleccionar al menos un lenguaje de programación'
                )
                // Manejador para cuando la validación es exitosa
                .onSuccess(async (event) => {
                    event.preventDefault();
                    const form = event.target;
                    const confirmado = await mostrarConfirmacionEnvio(form);
                    
                    if (confirmado) {
                        form.submit();
                    }
                });
        });

        /**
         * Muestra un diálogo de confirmación con los datos del formulario
         * @param {HTMLFormElement} form - El formulario que se está enviando
         * @returns {Promise<boolean>} - Promesa que resuelve a true si el usuario confirma, false en caso contrario
         */
        async function mostrarConfirmacionEnvio(form) {
            const usuario = form.elements['usuario'].value;
            const rol = form.elements['rol'].value;
            const experiencia = form.querySelector('input[name="experiencia"]:checked')?.value || 'No especificado';
            const especializacion = form.elements['especializacion'].options[form.elements['especializacion'].selectedIndex].text;
            
            // Obtener lenguajes seleccionados
            const checkboxes = form.querySelectorAll('input[name="lenguajes[]"]:checked');
            const lenguajes = Array.from(checkboxes).map(cb => cb.value).join(', ') || 'Ninguno';
            
            const mensaje = `¿Está seguro de enviar el formulario con los siguientes datos?\n\n` +
                          `Usuario: ${usuario}\n` +
                          `Rol: ${rol === 'admin' ? 'Administrador' : 'Usuario Normal'}\n` +
                          `Nivel de experiencia: ${experiencia.charAt(0).toUpperCase() + experiencia.slice(1)}\n` +
                          `Especialización: ${especializacion}\n` +
                          `Lenguajes: ${lenguajes}`;
            
            try {
                const confirmed = await SweetAlertHelper.confirm(
                    'Confirmar envío',
                    mensaje,
                    'Sí, guardar',
                    'Cancelar'
                );
                
                if (confirmed) {
                    return true;
                } else {
                    SweetAlertHelper.toast('El formulario no fue enviado', 'info');
                    return false;
                }
            } catch (error) {
                console.error('Error al mostrar la confirmación:', error);
                SweetAlertHelper.toast('Ocurrió un error al procesar la solicitud', 'error');
                return false;
            }
        }
    </script>
</body>
</html>