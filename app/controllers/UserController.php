<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Question.php';
require_once __DIR__ . '/../models/Answer.php';
require_once __DIR__ . '/../../includes/auth.php';

class UserController {

    public function login() {
        if (isLoggedIn()) {
            header('Location: index.php?page=home');
            exit;
        }
        view('login');
    }

    public function register() {
        if (isLoggedIn()) {
            header('Location: index.php?page=home');
            exit;
        }
        view('register');
    }

    public function authenticate() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=login');
            exit;
        }

        try {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                throw new Exception("Email y contraseña son requeridos");
            }

            $user = User::authenticate($email, $password);
            login($user['id']);

            $redirect = $_SESSION['redirect_after_login'] ?? 'index.php?page=home';
            unset($_SESSION['redirect_after_login']);

            header("Location: $redirect");
            exit;
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: index.php?page=login');
            exit;
        }
    }

    public function createAccount() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=register');
            exit;
        }

        try {
            $username = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            if (empty($username) || empty($email) || empty($password)) {
                throw new Exception("Todos los campos son requeridos");
            }

            if (strlen($username) < 3) {
                throw new Exception("El nombre de usuario debe tener al menos 3 caracteres");
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new Exception("Email inválido");
            }

            if (strlen($password) < 6) {
                throw new Exception("La contraseña debe tener al menos 6 caracteres");
            }

            if ($password !== $confirm_password) {
                throw new Exception("Las contraseñas no coinciden");
            }

            $user_id = User::create($username, $email, $password);
            login($user_id);

            header('Location: index.php?page=home');
            exit;
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            $_SESSION['old_input'] = $_POST;
            header('Location: index.php?page=register');
            exit;
        }
    }

    public function logout() {
        logout();
        header('Location: index.php?page=home&logout=1');
        exit;
    }

    public function profile() {
        requireLogin();
        view('profile');
    }

    public function profileUpdate() {
        requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=profile');
            exit;
        }

        try {
            $user_id = getCurrentUserId();
            $username = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');

            if (strlen($username) < 3) {
                throw new Exception("El nombre de usuario debe tener al menos 3 caracteres");
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new Exception("Email inválido");
            }

            $existing = User::findByEmail($email);
            if ($existing && $existing['id'] != $user_id) {
                throw new Exception("Este email ya está registrado por otro usuario");
            }

            $user = User::findById($user_id);
            if (!$user) {
                throw new Exception("Usuario no encontrado");
            }

            $pdo = User::getConnection();
            $stmt = $pdo->prepare("
                UPDATE users 
                SET username = ?, email = ?, updated_at = CURRENT_TIMESTAMP 
                WHERE id = ?
            ");
            $stmt->execute([$username, $email, $user_id]);

            $_SESSION['user'] = array_merge($_SESSION['user'] ?? [], [
                'username' => $username,
                'email' => $email
            ]);

            $_SESSION['success'] = "Información actualizada exitosamente";
            header('Location: index.php?page=profile');
            exit;
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: index.php?page=profile');
            exit;
        }
    }

    public function profilePassword() {
        requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=profile');
            exit;
        }

        try {
            $user_id = getCurrentUserId();
            $current_password = $_POST['current_password'] ?? '';
            $new_password = $_POST['new_password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
                throw new Exception("Todos los campos son requeridos");
            }

            if (strlen($new_password) < 6) {
                throw new Exception("La nueva contraseña debe tener al menos 6 caracteres");
            }

            if ($new_password !== $confirm_password) {
                throw new Exception("Las nuevas contraseñas no coinciden");
            }

            $user = User::findById($user_id);
            if (!$user) {
                throw new Exception("Usuario no encontrado");
            }

            if (!password_verify($current_password, $user['password'])) {
                throw new Exception("Contraseña actual incorrecta");
            }

            $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);

            // Mejor práctica: usar User::getConnection()
            $pdo = User::getConnection();
            $stmt = $pdo->prepare("
                UPDATE users 
                SET password = ?, updated_at = CURRENT_TIMESTAMP 
                WHERE id = ?
            ");
            $stmt->execute([$hashedPassword, $user_id]);

            $_SESSION['success'] = "Contraseña actualizada exitosamente";
            header('Location: index.php?page=profile');
            exit;
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: index.php?page=profile');
            exit;
        }
    }
}
