<?php

class Database {
    // 1. Database Credentials
    // (If you use XAMPP, password is usually empty. If MAMP, it's 'root')
    private $host = "localhost";
    private $db_name = "primal_db";
    private $username = "root";
    private $password = ""; 
    public $conn;

    // 2. The Connect Method
    public function connect() {
        $this->conn = null;

        try {
            // This line creates the actual connection
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            
            // This makes sure we see errors if something goes wrong
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
        } catch(PDOException $e) {
            echo "Connection Error: " . $e->getMessage();
        }

        return $this->conn;
    }
}