<?php

require_once __DIR__ . '/../config/mysql-connect.php';

class UsuarioService {
    private $db;

    public function __construct() {
        // Obtener la instancia de conexión (los parámetros están configurados en MysqlConnect)
        $this->db = MysqlConnect::getInstance();
    }

    /**
     * Función que permite guardar datos de usuario
     * @param array $datos Array asociativo con: usuario, clave, experiencia, especialización
     * @return bool|int Retorna el ID del usuario insertado o false en caso de error
     */
    public function guardarUsuario($datos) {

        try {
            // Validar que existan los datos requeridos
            if (!isset($datos['usuario']) || !isset($datos['clave']) || 
                !isset($datos['experiencia']) || !isset($datos['especializacion']) ||
                !isset($datos['rol'])) {
                throw new Exception("Faltan datos requeridos");
            }

            // Preparar la consulta SQL con placeholders
            $query = "INSERT INTO usuario (usuario, clave, rol, experiencia, especializacion) VALUES (?, ?, ?, ?, ?)";
            $stmt = $this->db->prepare($query);

            if (!$stmt) {
                throw new Exception("Error al preparar la consulta: " . $this->db->getError());
            }

            // Hash de la contraseña para mayor seguridad
            $claveHash = password_hash($datos['clave'], PASSWORD_DEFAULT);


            // Vincular parámetros (s = string, i = integer)
            $stmt->bind_param("sssss", 
                $datos['usuario'], 
                $claveHash,
                $datos['rol'],
                $datos['experiencia'], 
                $datos['especializacion']
                
            );

            // Ejecutar la consulta
            $resultado = $stmt->execute();

            if ($resultado) {
                $lastId = $this->db->getLastInsertId();
                $stmt->close();
                return $lastId;
            } else {
                throw new Exception("Error al ejecutar la consulta: " . $stmt->error);
            }

        } catch (Exception $e) {
            error_log("Error en guardarUsuario: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Función que permite obtener todos los usuarios
     * @return array|false Retorna un array con todos los usuarios o false en caso de error
     */
    public function obtenerTodosLosUsuarios() {
        try {
            // Preparar la consulta SQL
            $query = "SELECT * FROM usuario";
            $stmt = $this->db->prepare($query);

            if (!$stmt) {
                throw new Exception("Error al preparar la consulta: " . $this->db->getError());
            }

            // Ejecutar la consulta
            $stmt->execute();
            $resultado = $stmt->get_result();

            // Obtener todos los registros
            $usuarios = [];
            while ($row = $resultado->fetch_assoc()) {
                $usuarios[] = $row;
            }

            $stmt->close();
            return $usuarios;

        } catch (Exception $e) {
            error_log("Error en obtenerTodosLosUsuarios: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Función para obtener un solo usuario por su ID
     * @param int $id Clave primaria del usuario
     * @return array|false Retorna un array con los datos del usuario o false si no existe
     */
    public function obtenerUsuario($id) {
        try {
            // Validar que el ID sea un entero
            if (!is_numeric($id)) {
                throw new Exception("El ID debe ser un número entero");
            }

            // Preparar la consulta SQL con placeholder
            $query = "SELECT * FROM usuario WHERE id = ?";
            $stmt = $this->db->prepare($query);

            if (!$stmt) {
                throw new Exception("Error al preparar la consulta: " . $this->db->getError());
            }

            // Vincular parámetro (i = integer)
            $stmt->bind_param("i", $id);

            // Ejecutar la consulta
            $stmt->execute();
            $resultado = $stmt->get_result();

            // Obtener el registro
            $usuario = $resultado->fetch_assoc();

            $stmt->close();
            return $usuario ? $usuario : false;

        } catch (Exception $e) {
            error_log("Error en obtenerUsuario: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Función para modificar un usuario por su ID
     * @param int $id ID del usuario a modificar
     * @param array $datos Array asociativo con: usuario, clave, experiencia, especializacion
     * @return bool True si se modificó correctamente, false en caso de error
     */
    public function modificarUsuario($id, $datos) {
        try {
            // Validar que el ID sea un entero
            if (!is_numeric($id)) {
                throw new Exception("El ID debe ser un número entero");
            }

            // Validar que existan los datos requeridos
            if (!isset($datos['usuario']) || !isset($datos['clave']) || 
                !isset($datos['experiencia']) || !isset($datos['especializacion']) ||
                !isset($datos['rol'])) {
                throw new Exception("Faltan datos requeridos");
            }

            // Preparar la consulta SQL con placeholders
            $query = "UPDATE usuario SET usuario = ?, clave = ?, rol = ?, experiencia = ?, especializacion = ?  WHERE id = ?";
            $stmt = $this->db->prepare($query);

            if (!$stmt) {
                throw new Exception("Error al preparar la consulta: " . $this->db->getError());
            }

            // Hash de la contraseña para mayor seguridad
            $claveHash = password_hash($datos['clave'], PASSWORD_DEFAULT);

            // Vincular parámetros (s = string, i = integer)
            $stmt->bind_param("sssssi", 
                $datos['usuario'], 
                $claveHash,
                $datos['rol'], 
                $datos['experiencia'], 
                $datos['especializacion'],
                $id
            );

            // Ejecutar la consulta
            $resultado = $stmt->execute();

            $stmt->close();
            return $resultado;

        } catch (Exception $e) {
            error_log("Error en modificarUsuario: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Función para retirar un usuario por su ID
     * @param int $id ID del usuario a retirar
     * @return bool True si se retiro correctamente, false en caso de error
     */
    public function retirarUsuario($id) {
        try {
            // Validar que el ID sea un entero
            if (!is_numeric($id)) {
                throw new Exception("El ID debe ser un número entero");
            }

            // Preparar la consulta SQL con placeholder
            $query = "DELETE FROM usuario WHERE id = ?";
            $stmt = $this->db->prepare($query);

            if (!$stmt) {
                throw new Exception("Error al preparar la consulta: " . $this->db->getError());
            }

            // Vincular parámetro (i = integer)
            $stmt->bind_param("i", $id);

            // Ejecutar la consulta
            $resultado = $stmt->execute();

            $stmt->close();
            return $resultado;

        } catch (Exception $e) {
            error_log("Error en eliminarUsuario: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Función para obtener un usuario por su nombre de usuario (para login)
     * @param string $usuario Nombre de usuario
     * @return array|false Retorna un array con los datos del usuario o false si no existe
     */
    public function obtenerUsuarioPorNombre($usuario) {
        try {
            // Validar que el usuario no esté vacío
            if (empty($usuario)) {
                throw new Exception("El nombre de usuario no puede estar vacío");
            }

            // Sanitizar el nombre de usuario
            $usuario = trim($usuario);

            // Preparar la consulta SQL con placeholder
            $query = "SELECT * FROM usuario WHERE usuario = ?";
            $stmt = $this->db->prepare($query);

            if (!$stmt) {
                throw new Exception("Error al preparar la consulta: " . $this->db->getError());
            }

            // Vincular parámetro (s = string)
            $stmt->bind_param("s", $usuario);

            // Ejecutar la consulta
            $stmt->execute();
            $resultado = $stmt->get_result();

            // Obtener el registro
            $usuarioData = $resultado->fetch_assoc();

            $stmt->close();
            return $usuarioData ? $usuarioData : false;

        } catch (Exception $e) {
            error_log("Error en obtenerUsuarioPorNombre: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Función para verificar las credenciales de login
     * @param string $usuario Nombre de usuario
     * @param string $clave Contraseña en texto plano
     * @return array|false Retorna los datos del usuario si las credenciales son correctas, false si no
     */
    public function verificarCredenciales($usuario, $clave) {
        try {
            // Validar que los datos no estén vacíos
            if (empty($usuario) || empty($clave)) {
                return false;
            }

            // Obtener el usuario de la base de datos
            $usuarioData = $this->obtenerUsuarioPorNombre($usuario);

            // Si no existe el usuario, retornar false
            if ($usuarioData === false) {
                // Agregar un pequeño delay para prevenir ataques de timing
                usleep(100000); // 0.1 segundos
                return false;
            }

            // Verificar la contraseña usando password_verify
            // Esto compara la contraseña en texto plano con el hash almacenado
            if (password_verify($clave, $usuarioData['clave'])) {
                // Contraseña correcta, retornar datos del usuario sin la clave
                unset($usuarioData['clave']); // Remover la clave del array por seguridad
                return $usuarioData;
            } else {
                // Contraseña incorrecta
                // Agregar un pequeño delay para prevenir ataques de timing
                usleep(100000); // 0.1 segundos
                return false;
            }

        } catch (Exception $e) {
            error_log("Error en verificarCredenciales: " . $e->getMessage());
            return false;
        }
    }
}

?>
