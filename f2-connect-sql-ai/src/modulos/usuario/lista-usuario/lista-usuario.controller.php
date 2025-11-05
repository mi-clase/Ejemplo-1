<?php

require_once __DIR__ . '../../../../servicios/usuario.service.php';

class ListaUsuarioController {
    private $usuarioService;
    private $usuarios = [];

    public function __construct() {
        $this->usuarioService = new UsuarioService();
    }

    /**
     * Función para obtener todos los usuarios de la base de datos
     * @return array Array con todos los usuarios o array vacío si hay error
     */
    public function obtenerUsuarios() {
        try {
            // Obtener usuarios del servicio
            $resultado = $this->usuarioService->obtenerTodosLosUsuarios();

            if ($resultado !== false && is_array($resultado)) {
                $this->usuarios = $resultado;
                return $this->usuarios;
            } else {
                // Si hay error, registrar y retornar array vacío
                error_log("Error al obtener usuarios desde el servicio");
                return [];
            }

        } catch (Exception $e) {
            error_log("Error en obtenerUsuarios: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Función para obtener un usuario específico por ID
     * @param int $id ID del usuario
     * @return array|false Array con datos del usuario o false si no existe
     */
    public function obtenerUsuarioPorId($id) {
        try {
            $resultado = $this->usuarioService->obtenerUsuario($id);
            return $resultado;
        } catch (Exception $e) {
            error_log("Error en obtenerUsuarioPorId: " . $e->getMessage());
            return false;
        }
    }
}

?>
