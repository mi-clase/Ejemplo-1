<?php

require_once __DIR__ . '/../../../servicios/usuario.service.php';

class ActualizarUsuarioController {
    private $usuarioService;
    private $errores = [];

    public function __construct() {
        $this->usuarioService = new UsuarioService();
    }

    /**
     * Función principal para procesar el formulario de actualización
     */
    public function procesarFormulario() {
        // Iniciar sesión para manejar mensajes
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Verificar que sea una petición POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigirConError("Método de solicitud no válido");
            return;
        }

        // Obtener y validar datos del formulario
        $datosFormulario = $this->obtenerDatosPost();
        
        // Validar que se recibió el ID
        if (empty($datosFormulario['id']) || !is_numeric($datosFormulario['id'])) {
            $this->redirigirConError("ID de usuario no válido");
            return;
        }

        if (!$this->validarDatos($datosFormulario)) {
            $this->redirigirConErrorModificar($this->errores, $datosFormulario['id']);
            return;
        }

        // Preparar array asociativo para actualizar
        $datosUsuario = $this->prepararDatosUsuario($datosFormulario);
        $idUsuario = $datosFormulario['id'];

        // Intentar actualizar en la base de datos
        $resultado = $this->usuarioService->modificarUsuario($idUsuario, $datosUsuario);

        if ($resultado) {
            $this->redirigirConExito("Usuario actualizado exitosamente");
        } else {
            $this->redirigirConErrorModificar("Error al actualizar los datos en la base de datos", $idUsuario);
        }
    }

    /**
     * Obtener datos del POST
     * @return array Datos del formulario
     */
    private function obtenerDatosPost() {
        return [
            'id' => $_POST['id'] ?? '',
            'usuario' => $_POST['usuario'] ?? '',
            'clave' => $_POST['clave'] ?? '',
            'rol' => $_POST['rol'] ?? 'user',
            'experiencia' => $_POST['experiencia'] ?? '',
            'especializacion' => $_POST['especializacion'] ?? ''
        ];
    }

    /**
     * Validar todos los datos del formulario
     * @param array $datos Datos a validar
     * @return bool True si todos los datos son válidos
     */
    private function validarDatos($datos) {
        $this->errores = [];

        // Validar usuario
        if (!$this->validarUsuario($datos['usuario'])) {
            $this->errores[] = "El nombre de usuario es requerido y debe tener al menos 3 caracteres";
        }

        // Validar clave
        if (!$this->validarClave($datos['clave'])) {
            $this->errores[] = "La clave es requerida y debe tener al menos 6 caracteres";
        }

        // Validar experiencia
        if (!$this->validarExperiencia($datos['experiencia'])) {
            $this->errores[] = "Debe seleccionar un nivel de experiencia válido";
        }

        // Validar especialización
        if (!$this->validarEspecializacion($datos['especializacion'])) {
            $this->errores[] = "Debe seleccionar una especialización válida";
        }
        
        // Validar rol
        if (!$this->validarRol($datos['rol'])) {
            $this->errores[] = "El rol seleccionado no es válido";
        }

        return empty($this->errores);
    }

    /**
     * Validar nombre de usuario
     * @param string $usuario
     * @return bool
     */
    private function validarUsuario($usuario) {
        $usuario = trim($usuario);
        return !empty($usuario) && strlen($usuario) >= 3 && strlen($usuario) <= 50;
    }

    /**
     * Validar clave
     * @param string $clave
     * @return bool
     */
    private function validarClave($clave) {
        return !empty($clave) && strlen($clave) >= 6;
    }

    /**
     * Validar nivel de experiencia
     * @param string $experiencia
     * @return bool
     */
    private function validarExperiencia($experiencia) {
        $nivelesValidos = ['principiante', 'intermedio', 'avanzado'];
        return in_array($experiencia, $nivelesValidos);
    }

    /**
     * Validar especialización
     * @param string $especializacion
     * @return bool
     */
    private function validarEspecializacion($especializacion) {
        $especializacionesValidas = [
            'desarrollo-web',
            'desarrollo-movil',
            'desarrollo-juegos',
            'ciencia-datos',
            'inteligencia-artificial',
            'desarrollo-backend',
            'desarrollo-frontend',
            'devops',
            'seguridad-informatica'
        ];
        return in_array($especializacion, $especializacionesValidas);
    }
    
    /**
     * Validar rol del usuario
     * @param string $rol
     * @return bool
     */
    private function validarRol($rol) {
        $rolesValidos = ['user', 'admin'];
        return in_array($rol, $rolesValidos);
    }

    /**
     * Preparar array asociativo con los datos del usuario
     * @param array $datos Datos del formulario
     * @return array Array asociativo preparado
     */
    private function prepararDatosUsuario($datos) {
        return [
            'usuario' => trim($datos['usuario']),
            'clave' => $datos['clave'],
            'rol' => $datos['rol'],
            'experiencia' => $datos['experiencia'],
            'especializacion' => $datos['especializacion']
        ];
    }

    /**
     * Redirigir con mensaje de error a modificar-usuario.component.php
     * @param string|array $errores Mensaje(s) de error
     * @param int $id ID del usuario
     */
    private function redirigirConErrorModificar($errores, $id) {
        $_SESSION['errores'] = is_array($errores) ? $errores : [$errores];
        $_SESSION['id_usuario'] = $id; // Mantener el ID para volver a cargar el usuario
        header('Location: modificar-usuario.component.php');
        exit();
    }

    /**
     * Redirigir con mensaje de éxito a lista-usuario.component.php
     * @param string $mensaje Mensaje de éxito
     */
    private function redirigirConExito($mensaje) {
        $_SESSION['exito'] = $mensaje;
        header('Location: ../lista-usuario/lista-usuario.component.php');
        exit();
    }
}

// Instanciar y ejecutar el controlador
$controller = new ActualizarUsuarioController();
$controller->procesarFormulario();

?>