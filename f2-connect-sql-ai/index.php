<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Programador</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="./src/includes/header.css">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="./public/css/sweetalert2.min.css">
    <link rel="stylesheet" href="./public/css/just-validate.css">
    <!-- Animate.css para animaciones -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <!-- Font Awesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

<?php
include './src/includes/header.php'; // Incluye el archivo de cabecera
?>

    <!-- <a href="./nuevo-usuario/usuario.service.php">Almacenar en Base de Datos</a>
    <a href="./mostrar-usuario/mostrar-usuario.component.php">Ver Lista de Usuarios</a>
    <a href="./mostrar-usuario/mostrar-usuario.controller.php">Ver Usuario Controller</a> -->

    <a href="./src/modulos/usuario/nuevo-usuario/nuevo-usuario.component.php">Nuevo Usuario</a>
    <br>
    <a href="./src/modulos/usuario/lista-usuario/lista-usuario.component.php">Lista de Usuarios</a>
    <br>
    <a href="./src/modulos/auth/auth.component.php">Login</a>


    <h1 class="animate__animated animate__bounce">¡Hola! Ejemplo de validacion y envio de datos</h1> 

    <form id="authForm" action="src/modulos/auth/auth.component.php" method="post">
        <div class="form-group">
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="apellido">Apellido:</label>
            <input type="text" id="apellido" name="apellido" class="form-control" required>
        </div>
        <button type="submit" class="btn-submit">Enviar</button>
    </form>

    <!-- SweetAlert2 JS -->
    <script src="./public/js/sweetalert2.min.js"></script>
    <!-- SweetAlert Helper -->
    <script src="./public/js/sweetalert-helper.js"></script>
    
    <script>
        // Función para manejar el envío del formulario con confirmación
        async function handleFormSubmission(event) {
            event.preventDefault();
            
            const form = event.target;
            const nombre = document.getElementById('nombre').value;
            const apellido = document.getElementById('apellido').value;
            
            const confirmed = await SweetAlertHelper.confirm(
                'Confirmar envío',
                `¿Está seguro de enviar el formulario con los siguientes datos?\n\n` +
                `Nombre: ${nombre}\n` +
                `Apellido: ${apellido}`,
                'Sí, enviar',
                'Cancelar'
            );
            
            if (confirmed) {
                form.submit();
            } else {
                SweetAlertHelper.toast('El formulario no fue enviado', 'info');
            }
        }
        
        // Asignar la función al evento submit del formulario
        // document.getElementById('authForm').addEventListener('submit', handleFormSubmission);
    </script>



    <script src="./public/js/just-validate.production.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const validator = new JustValidate('#authForm', {
                validateBeforeSubmitting: true
            });
            
            validator
                .addField('#nombre', [
                    {
                        rule: 'required',
                        errorMessage: 'El nombre es requerido'
                    },
                    {
                        rule: 'minLength',
                        value: 2,
                        errorMessage: 'El nombre debe tener al menos 2 caracteres'
                    }
                ])
                .addField('#apellido', [
                    {
                        rule: 'required',
                        errorMessage: 'El apellido es requerido'
                    },
                    {
                        rule: 'minLength',
                        value: 2,
                        errorMessage: 'El apellido debe tener al menos 2 caracteres'
                    }
                ])
                .onSuccess(handleFormSubmission);
                
            // Prevenir el envío normal del formulario
            document.getElementById('authForm').addEventListener('submit', function(e) {
                e.preventDefault();
                validator.revalidate();
            });
        });
    </script>

</body>
</html>
