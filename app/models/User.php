<?php
require_once __DIR__ . '/Model.php';

class User extends Model {
    public static function findByEmail($email) {
        $pdo = self::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function findById($id) {
        $pdo = self::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function create($username, $email, $password) {
        $pdo = self::getConnection();
        
        // Verificar si el email o username ya existen
        $existing = self::findByEmail($email);
        if ($existing) {
            throw new Exception("El email ya está registrado");
        }
        
        // Hashear la contraseña
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$username, $email, $hashedPassword]);
        return $pdo->lastInsertId();
    }

    public static function authenticate($email, $password) {
        $user = self::findByEmail($email);
        if (!$user) {
            throw new Exception("Credenciales inválidas");
        }
        
        if (!password_verify($password, $user['password'])) {
            throw new Exception("Credenciales inválidas");
        }
        
        return $user;
    }
}