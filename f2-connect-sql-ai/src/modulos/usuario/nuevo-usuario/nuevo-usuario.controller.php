<?php

// require_once __DIR__ . '../../../../servicios/usuario.service.php';
require_once __DIR__ . '/../../../servicios/usuario.service.php';

class NuevoUsuarioController {
    private $usuarioService;
    private $errores = [];

    public function __construct() {
        $this->usuarioService = new UsuarioService();
    }

    /**
     * Función principal para procesar el formulario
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
        
        if (!$this->validarDatos($datosFormulario)) {
            $this->redirigirConError($this->errores);
            return;
        }

        // Preparar array asociativo para guardar
        $datosUsuario = $this->prepararDatosUsuario($datosFormulario);

        // Intentar guardar en la base de datos
        $resultado = $this->usuarioService->guardarUsuario($datosUsuario);

        if ($resultado) {
            $this->redirigirConExito("Datos guardados exitosamente");
        } else {
            $this->redirigirConError("Error al guardar los datos en la base de datos");
        }
    }

    /**
     * Obtener datos del POST
     * @return array Datos del formulario
     */
    private function obtenerDatosPost() {
        return [
            'usuario' => $_POST['usuario'] ?? '',
            'clave' => $_POST['clave'] ?? '',
            'rol' => $_POST['rol'] ?? 'user', // Valor por defecto 'user' si no se especifica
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

        // echo $datos;
        // echo "Datos: " . json_encode($datos);
  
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
     * Redirigir con mensaje de error
     * @param string|array $errores Mensaje(s) de error
     */
    private function redirigirConError($errores) {
        $_SESSION['errores'] = is_array($errores) ? $errores : [$errores];
        $_SESSION['datos_formulario'] = $_POST; // Mantener datos del formulario
        header('Location: nuevo-usuario.component.php');
        exit();
    }

    /**
     * Redirigir con mensaje de éxito
     * @param string $mensaje Mensaje de éxito
     */
    private function redirigirConExito($mensaje) {
        $_SESSION['exito'] = $mensaje;
        unset($_SESSION['datos_formulario']); // Limpiar datos del formulario
        header('Location: nuevo-usuario.component.php');
        exit();
    }


}

// Instanciar y ejecutar el controlador
$controller = new NuevoUsuarioController();
$controller->procesarFormulario();

?>