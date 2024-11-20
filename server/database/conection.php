<?php
class Database {
    private static $instance = null;
    private $connection;
    private $servername = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "clinica";
    private $port = 3306;

    private function __construct() {
        $connected = false;
        $lastError = '';
        $conn = @new mysqli($this->servername, $this->username, $this->password, $this->dbname, $this->port);
        if (!$conn->connect_error) {
            $this->connection = $conn;
            $this->connection->set_charset("utf8mb4");
            $connected = true;
        } else {
            $lastError = $conn->connect_error;
        }

        if (!$connected) {
            throw new Exception("Error de conexión a la base de datos: " . $lastError);
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->connection;
    }

    private function __clone() {}
}

try {
    $db = Database::getInstance();
    $conn = $db->getConnection();
} catch (Exception $e) {
    die("Error de Base de Datos: " . $e->getMessage());
}
?>
