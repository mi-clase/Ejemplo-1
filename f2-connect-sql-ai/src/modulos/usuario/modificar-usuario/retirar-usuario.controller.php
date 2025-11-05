<?php

require_once __DIR__ . '/../../../servicios/usuario.service.php';

class RetirarUsuarioController {
    private $usuarioService;

    public function __construct() {
        $this->usuarioService = new UsuarioService();
    }

    /**
     * Función principal para procesar la eliminación de usuario
     */
    public function procesarEliminacion() {
        // Iniciar sesión para manejar mensajes
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Verificar que sea una petición POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigirConError("Método de solicitud no válido");
            return;
        }

        // Obtener el ID del POST
        $idUsuario = $_POST['id'] ?? '';

        // Validar que se recibió el ID
        if (empty($idUsuario) || !is_numeric($idUsuario)) {
            $this->redirigirConError("ID de usuario no válido");
            return;
        }

        // Intentar eliminar el usuario de la base de datos
        $resultado = $this->usuarioService->retirarUsuario($idUsuario);

        if ($resultado) {
            $this->redirigirConExito("Usuario eliminado exitosamente");
        } else {
            $this->redirigirConErrorModificar("Error al eliminar el usuario de la base de datos", $idUsuario);
        }
    }

    /**
     * Redirigir con mensaje de error a modificar-usuario.component.php
     * @param string $error Mensaje de error
     * @param int $id ID del usuario
     */
    private function redirigirConErrorModificar($error, $id) {
        $_SESSION['errores'] = [$error];
        $_SESSION['id_usuario'] = $id; // Mantener el ID para volver a cargar el usuario
        header('Location: modificar-usuario.component.php');
        exit();
    }

    /**
     * Redirigir con mensaje de error genérico
     * @param string $error Mensaje de error
     */
    private function redirigirConError($error) {
        $_SESSION['errores'] = [$error];
        header('Location: ../lista-usuario/lista-usuario.component.php');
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
$controller = new RetirarUsuarioController();
$controller->procesarEliminacion();

?>
