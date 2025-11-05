<?php

require_once __DIR__ . '../../../servicios/usuario.service.php';

class AuthController {
    private $usuarioService;
    private $errores = [];

    public function __construct() {
        $this->usuarioService = new UsuarioService();
    }

    /**
     * Función principal para procesar el login
     */
    public function procesarLogin() {
        // Iniciar sesión para manejar mensajes
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Verificar que sea una petición POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigirConError("Método de solicitud no válido");
            return;
        }

        // Obtener datos del formulario
        $datosLogin = $this->obtenerDatosPost();

        // Validar que los datos no estén vacíos
        if (!$this->validarDatos($datosLogin)) {
            $this->redirigirConError($this->errores);
            return;
        }

        // Verificar credenciales usando el servicio
        $usuarioData = $this->usuarioService->verificarCredenciales(
            $datosLogin['usuario'], 
            $datosLogin['clave']
        );

        // Si las credenciales son incorrectas
        if ($usuarioData === false) {
            $this->redirigirConError("Credenciales inválidas. Usuario o contraseña incorrectos.");
            return;
        }

        // Credenciales correctas - Crear sesión
        $this->crearSesion($usuarioData);

        // Redirigir al index
        $this->redirigirConExito();
    }

    /**
     * Obtener datos del POST
     * @return array Datos del formulario
     */
    private function obtenerDatosPost() {
        return [
            'usuario' => $_POST['usuario'] ?? '',
            'clave' => $_POST['clave'] ?? ''
        ];
    }

    /**
     * Validar datos del formulario
     * @param array $datos Datos a validar
     * @return bool True si los datos son válidos
     */
    private function validarDatos($datos) {
        $this->errores = [];

        // Validar usuario
        if (empty(trim($datos['usuario']))) {
            $this->errores[] = "El nombre de usuario es requerido";
        }

        // Validar clave
        if (empty($datos['clave'])) {
            $this->errores[] = "La contraseña es requerida";
        }

        return empty($this->errores);
    }

    /**
     * Crear sesión con los datos del usuario
     * @param array $usuarioData Datos del usuario autenticado
     */
    private function crearSesion($usuarioData) {
        // Regenerar ID de sesión por seguridad
        session_regenerate_id(true);

        // Guardar datos en la sesión
        $_SESSION['autenticado'] = true;
        $_SESSION['usuario_id'] = $usuarioData['id'];
        $_SESSION['usuario'] = $usuarioData['usuario'];
        $_SESSION['rol'] = $usuarioData['rol'] ?? 'usuario'; // Rol por defecto si no existe
        $_SESSION['experiencia'] = $usuarioData['experiencia'] ?? '';
        $_SESSION['especializacion'] = $usuarioData['especializacion'] ?? '';
        
        // Guardar timestamp del login
        $_SESSION['login_time'] = time();
    }

    /**
     * Redirigir con mensaje de error
     * @param string|array $errores Mensaje(s) de error
     */
    private function redirigirConError($errores) {
        $_SESSION['errores'] = is_array($errores) ? $errores : [$errores];
        header('Location: auth.component.php');
        exit();
    }

    /**
     * Redirigir con login exitoso
     */
    private function redirigirConExito() {
        // Opcional: Agregar mensaje de éxito
        $_SESSION['exito'] = "Bienvenido, " . $_SESSION['usuario'];
        header('Location: ../../../index.php');
        exit();
    }
}

// Instanciar y ejecutar el controlador
$controller = new AuthController();
$controller->procesarLogin();

?>
