<?php
require_once(__DIR__ . '/../../config/database.php');

class User {
    public $id;
    public $name;
    public $email;
    public $address;
    public $username;
    public $password;
    public $avatar;

    public static function all() {
        global $db;
        $stmt = $db->query('SELECT * FROM users');
        return $stmt->fetchAll(PDO::FETCH_CLASS, 'User');
    }

    public static function find($id) {
        global $db;
        $stmt = $db->prepare('SELECT * FROM users WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetchObject('User');
    }

    public static function findByUsername($username) {
        global $db;
        $stmt = $db->prepare('SELECT * FROM users WHERE username = :username');
        $stmt->execute([':username' => $username]);
        return $stmt->fetchObject('User');
    }

    public function save() {
        global $db;

        // Only hash password if not already hashed
        if (!str_starts_with($this->password, '$2y$')) {
            $this->password = password_hash($this->password, PASSWORD_BCRYPT);
        }

        // Check if user already exists and update user details
        if (self::find($this->id)) {
            $stmt = $db->prepare('
                UPDATE users 
                SET username = :username, name = :name, email = :email, address = :address, avatar = :avatar, password = :password 
                WHERE id = :id
            ');
            $stmt->execute([
                ':id' => $this->id,
                ':username' => $this->username,
                ':name' => $this->name,
                ':email' => $this->email,
                ':address' => $this->address,
                ':avatar' => $this->avatar,
                ':password' => $this->password
            ]);
        } else {
            // Insert new user
            $stmt = $db->prepare('
                INSERT INTO users (username, password, name, email, address, avatar) 
                VALUES (:username, :password, :name, :email, :address, :avatar)
            ');
            $stmt->execute([
                ':username' => $this->username,
                ':password' => $this->password,
                ':name' => $this->name,
                ':email' => $this->email,
                ':address' => $this->address,
                ':avatar' => $this->avatar
            ]);
            $this->id = $db->lastInsertId();
        }
    }

    public static function findWithUser($id) {
        global $db;
        $stmt = $db->prepare('
            SELECT u.*, c.name, c.email, c.address, c.created_at 
            FROM users u 
            JOIN users c ON u.id = c.id 
            WHERE u.id = :id
        ');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}