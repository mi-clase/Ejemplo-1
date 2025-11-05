<?php


require_once __DIR__ . '/../../../servicios/usuario.service.php';

class ListaUsuarioController {
    private $usuarioService;

    public function __construct() {
        $this->usuarioService = new UsuarioService();
    }

    /**
     * Función para obtener un usuario por su ID
     * @param int $id ID del usuario
     * @return array|false Array con datos del usuario o false si no existe
     */
    public function obtenerUsuarioPorId($id) {
        try {
            // Validar que el ID sea válido
            if (empty($id) || !is_numeric($id)) {
                error_log("ID inválido proporcionado: " . $id);
                return false;
            }

            // Obtener usuario del servicio
            $resultado = $this->usuarioService->obtenerUsuario($id);

            if ($resultado !== false) {
                return $resultado;
            } else {
                error_log("No se encontró usuario con ID: " . $id);
                return false;
            }

        } catch (Exception $e) {
            error_log("Error en obtenerUsuarioPorId: " . $e->getMessage());
            return false;
        }
    }
}

?>