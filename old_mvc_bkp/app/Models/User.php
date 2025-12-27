<?php

class User {
    private $conn;
    private $table_bookings = "bookings";
    private $table_users = "users";

    public $id;
    public $first_name;
    public $last_name;
    public $email;
    public $password;
    public $role;
    public $class_type;

    public function __construct($db) {
        $this->conn = $db;
    }

    // For simple lead capture (SQLi protected)
    public function create() {
        $query = "INSERT INTO " . $this->table_bookings . " 
                  SET first_name=:first_name, last_name=:last_name, email=:email, class_type=:class_type";
        $stmt = $this->conn->prepare($query);
        
        return $stmt->execute([
            ':first_name' => htmlspecialchars(strip_tags($this->first_name)),
            ':last_name'  => htmlspecialchars(strip_tags($this->last_name)),
            ':email'      => htmlspecialchars(strip_tags($this->email)),
            ':class_type' => htmlspecialchars(strip_tags($this->class_type))
        ]);
    }

    // For full account registration (SQLi protected)
    public function createFullUser() {
        $query = "INSERT INTO users 
                  SET first_name=:first_name, last_name=:last_name, email=:email, password=:password, role=:role";
        
        $stmt = $this->conn->prepare($query);

        // Hash password before execution
        $hashed_password = password_hash($this->password, PASSWORD_BCRYPT);
        $role = $this->role ?? 'trainee';

        try {
            return $stmt->execute([
                ':first_name' => $this->first_name,
                ':last_name'  => $this->last_name,
                ':email'      => $this->email,
                ':password'   => $hashed_password,
                ':role'       => $role
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function login() {
        $query = "SELECT id, first_name, last_name, password, role FROM users WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':email' => $this->email]);

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (password_verify($this->password, $row['password'])) {
                $this->id = $row['id'];
                $this->first_name = $row['first_name'];
                $this->last_name = $row['last_name'];
                $this->role = $row['role'];
                return true;
            }
        }
        return false;
    }
}