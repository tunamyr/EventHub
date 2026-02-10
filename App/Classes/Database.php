<?php
namespace App\Classes;

use PDO;
use Exception;

class Database {
    private static $instance = null;
    private $db;
    
    // Database configuration
    private $host = "localhost";
    private $dbname = "concert_events";
    private $username = "root";
    private $password = "";
    
    // Private constructor for singleton pattern
    private function __construct() {
        $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";
        try {
            $this->db = new PDO($dsn, $this->username, $this->password);
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (Exception $ex) {
            die("DB Connection Error: " . $ex->getMessage());
        }
    }
    
    // Get singleton instance
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    // Get PDO connection
    public function getConnection() {
        return $this->db;
    }
    
    // Shortcut method for query
    public function query($sql) {
        return $this->db->query($sql);
    }
    
    // Shortcut method for prepare
    public function prepare($sql) {
        return $this->db->prepare($sql);
    }
}

