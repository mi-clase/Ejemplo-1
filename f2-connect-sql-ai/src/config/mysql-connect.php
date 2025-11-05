<?php

class MysqlConnect {
    private static $instance = null;
    private $connection;
    
    // Parámetros de conexión a la base de datos
    private $servername = 'localhost';
    private $username = 'root';
    private $password = '';
    private $database = 'ejemplo';

    // Constructor privado para prevenir instanciación directa
    private function __construct() {
        $this->connect();
    }

    // Método para obtener la única instancia de la clase
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new MysqlConnect();
        }
        return self::$instance;
    }

    // Método de conexión privado
    private function connect() {
        $this->connection = new mysqli($this->servername, $this->username, $this->password, $this->database);

        // Verificar error de conexión
        if ($this->connection->connect_error) {
            throw new Exception("Error de conexión: " . $this->connection->connect_error);
        }
    }

    // Método para verificar si está conectado
    public function isConnected() {
        return $this->connection !== null && !$this->connection->connect_error;
    }

    // Método para ejecutar consultas preparadas
    public function prepare($query) {
        if (!$this->isConnected()) {
            throw new Exception("No hay conexión activa con la base de datos");
        }
        return $this->connection->prepare($query);
    }

    // Método para ejecutar consultas simples
    public function query($query) {
        if (!$this->isConnected()) {
            throw new Exception("No hay conexión activa con la base de datos");
        }
        return $this->connection->query($query);
    }

    // Método para obtener el último ID insertado
    public function getLastInsertId() {
        return $this->connection->insert_id;
    }

    // Método para cerrar la conexión
    public function close() {
        if ($this->connection) {
            $this->connection->close();
            $this->connection = null;
            self::$instance = null; // Permite volver a crear la instancia si es necesario
        }
    }

    // Método para obtener un error si ocurre
    public function getError() {
        return $this->connection->error;
    }
}

?>
