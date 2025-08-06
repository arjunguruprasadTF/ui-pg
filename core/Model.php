<?php
namespace Core;

abstract class Model {
    protected $db;

    public function __construct() {
        try {
            $dsn = sprintf(
                "mysql:host=%s;dbname=%s;charset=%s",
                $_ENV['DB_HOST'],
                $_ENV['DB_NAME'],
                $_ENV['DB_CHARSET']
            );
            
            // Debug connection parameters
            error_log("Attempting database connection with:");
            error_log("Host: " . $_ENV['DB_HOST']);
            error_log("Database: " . $_ENV['DB_NAME']);
            error_log("User: " . $_ENV['DB_USER']);
            
            $this->db = new \PDO($dsn, $_ENV['DB_USER'], $_ENV['DB_PASSWORD']);
            $this->db->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
            error_log("Database connection successful");
        } catch (\PDOException $e) {
            error_log("Database Connection Error: " . $e->getMessage());
            echo $e->getMessage();
            die("Database Connection Error. Please check the logs for details.");
        }
    }
}