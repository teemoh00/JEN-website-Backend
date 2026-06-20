<?php

namespace Config;

use PDO;
use PDOException;

class Database {
    private $host = "localhost";
    private $port = "5432";
    private $db_name = "JEN_db";
    private $username = "postgres";
    private $password = "6820";
    public $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            $dsn = "pgsql:host=" . $this->host . ";port=" . $this->port . ";dbname=" . $this->db_name;
            $this->conn = new PDO($dsn, $this->username, $this->password);
            // Set error mode to exceptions
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch(PDOException $exception) {
            // In a production environment we shouldn't expose the raw exception, but for dev it's helpful
            echo "Database Connection Error: " . $exception->getMessage();
        }

        return $this->conn;
    }
}
