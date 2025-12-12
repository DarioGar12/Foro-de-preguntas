<?php
// includes/session.php

// ==============================
// CONFIGURACIÓN INICIAL
// ==============================
if (!defined('SESSIONS_PATH')) {
    define('SESSIONS_PATH', __DIR__ . '/../sessions');
}
if (!defined('SESSION_TIMEOUT')) {
    define('SESSION_TIMEOUT', 30 * 60);
}

// Crear carpeta de sesiones si no existe
if (!file_exists(SESSIONS_PATH)) {
    mkdir(SESSIONS_PATH, 0755, true);
    file_put_contents(SESSIONS_PATH . '/.htaccess', 'Deny from all');
}

// ==============================
// CLASE SessionManager
// ==============================
class SessionManager {
    private static $instance = null;

    private function __construct() {
        $this->configureSession();
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function configureSession() {

        // Solo configurar si NO existe sesión activa
        if (session_status() === PHP_SESSION_NONE) {

            // Configurar ruta de sesiones ANTES de session_start()
            session_save_path(SESSIONS_PATH);

            // Configurar cookies de sesión
            session_set_cookie_params([
                'lifetime' => SESSION_TIMEOUT,
                'path' => '/',
                'domain' => $this->getDomain(),
                'secure' => false,
                'httponly' => true,
                'samesite' => 'Lax'
            ]);

            // Iniciar sesión
            session_name('foro_qa_session');
            session_start();
        }

        // Verificar seguridad
        $this->checkSessionFingerprint();
        $this->checkSessionTimeout();

        // Actualizar última actividad
        $_SESSION['last_activity'] = time();
    }

    private function getDomain() {
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $host = explode(':', $host)[0];
        if (strpos($host, 'www.') === 0) {
            $host = substr($host, 4);
        }
        return $host;
    }

    private function checkSessionFingerprint() {
        $currentFingerprint = $this->generateFingerprint();

        if (!isset($_SESSION['fingerprint'])) {
            $_SESSION['fingerprint'] = $currentFingerprint;
        } elseif ($_SESSION['fingerprint'] !== $currentFingerprint) {
            $this->destroy();
            throw new Exception("Sesión inválida. Por favor, inicia sesión nuevamente.");
        }
    }

    private function generateFingerprint() {
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        $ipPrefix = substr($ip, 0, strrpos($ip, '.') + 1);
        return md5($userAgent . $ipPrefix . ($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? ''));
    }

    private function checkSessionTimeout() {
        if (isset($_SESSION['last_activity'])) {
            if (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT) {
                $this->destroy();
                throw new Exception("Sesión expirada. Por favor, inicia sesión nuevamente.");
            }
        }
    }

    public function set($key, $value) { $_SESSION[$key] = $value; }
    public function get($key, $default = null) { return $_SESSION[$key] ?? $default; }
    public function has($key) { return isset($_SESSION[$key]); }
    public function remove($key) { unset($_SESSION[$key]); }

    public function flash($key, $value = null) {
        if ($value !== null) {
            $_SESSION['_flash'][$key] = $value;
            return true;
        }
        $val = $_SESSION['_flash'][$key] ?? null;
        $this->removeFlash($key);
        return $val;
    }

    public function removeFlash($key) {
        unset($_SESSION['_flash'][$key]);
    }

    public function allFlash() {
        $flash = $_SESSION['_flash'] ?? [];
        unset($_SESSION['_flash']);
        return $flash;
    }

    public function destroy() {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            setcookie(session_name(), '', time() - 3600, '/');
            session_destroy();
        }
    }

    public function regenerateId() {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }
}

// ==============================
// HELPERS (solo después de iniciar sesión)
// ==============================
$session = null;
try {
    $session = SessionManager::getInstance();
} catch (Exception $e) {

    // 🔥 FIX: evitar warning de session_destroy()
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }

    session_start();
    $_SESSION['error'] = $e->getMessage();
}

if (!function_exists('session')) {
    function session() {
        return SessionManager::getInstance();
    }
}

if (!function_exists('flash')) {
    function flash($key, $value = null) {
        return session()->flash($key, $value);
    }
}

if (!function_exists('old')) {
    function old($key, $default = null) {
        return $_SESSION['_old_input'][$key] ?? $default;
    }
}

// Ahora sí se puede usar $_SESSION sin riesgo
if (isset($_SESSION['_old_input'])) {
    unset($_SESSION['_old_input']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['_old_input'] = $_POST;
}

