<?php
// config/constants.php

// ==========================
// RUTAS BASE DEL PROYECTO
// ==========================
define('BASE_PATH', realpath(__DIR__ . '/../') . '/');
define('APP_PATH', BASE_PATH . 'app/');
define('VIEWS_PATH', APP_PATH . 'views/');
define('ASSETS_PATH', BASE_PATH . 'assets/');
define('UPLOADS_PATH', BASE_PATH . 'uploads/');
define('CACHE_PATH', BASE_PATH . 'cache/');
define('LOGS_PATH', BASE_PATH . 'logs/');
define('SESSIONS_PATH', BASE_PATH . 'sessions/');

// ==========================
// URLS BASE
// ==========================
$base_url = '/';
if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
    $protocol = 'https://';
} else {
    $protocol = 'http://';
}
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$current_path = dirname($_SERVER['PHP_SELF']) . '/';
$current_path = str_replace('\\', '/', $current_path);
$current_path = preg_replace('/\/+/', '/', $current_path);
$base_url = $protocol . $host . $current_path;

define('BASE_URL', $base_url);
define('ASSETS_URL', BASE_URL . 'assets/');
define('UPLOADS_URL', BASE_URL . 'uploads/');

// ==========================
// LÍMITES Y CONFIGURACIONES
// ==========================
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB
define('SESSION_TIMEOUT', 30 * 60); // 30 minutos
define('MAX_VOTES_PER_HOUR', 3); // Máximo votos por hora por usuario
define('PAGINATION_LIMIT', 10); // Elementos por página
define('SEARCH_MIN_LENGTH', 3); // Mínimo caracteres para búsqueda

// ==========================
// ESTADOS Y TIPOS
// ==========================
define('QUESTION_STATUS_ACTIVE', 'active');
define('QUESTION_STATUS_CLOSED', 'closed');
define('ANSWER_STATUS_ACTIVE', 'active');
define('ANSWER_STATUS_DELETED', 'deleted');
define('VOTE_TYPE_UP', 1);
define('VOTE_TYPE_DOWN', -1);

// ==========================
// MENSAJES DE ERROR
// ==========================
define('ERROR_NOT_FOUND', 'Recurso no encontrado');
define('ERROR_FORBIDDEN', 'No tienes permiso para realizar esta acción');
define('ERROR_UNAUTHORIZED', 'Debes iniciar sesión para acceder a esta página');
define('ERROR_INVALID_DATA', 'Datos inválidos');
define('ERROR_DATABASE', 'Error en la base de datos');

// ==========================
// COLORES Y TEMAS
// ==========================
define('THEME_PRIMARY', '#2563eb');
define('THEME_SECONDARY', '#10b981');
define('THEME_DANGER', '#ef4444');
define('THEME_WARNING', '#f59e0b');
define('THEME_INFO', '#3b82f6');
define('THEME_LIGHT', '#f8fafc');
define('THEME_DARK', '#1e293b');

// ==========================
// API
// ==========================
define('API_RATE_LIMIT', 100); // Requests por minuto
define('API_TOKEN_EXPIRY', 3600); // 1 hora

// ==========================
// FORMATOS DE FECHA
// ==========================
define('DATE_FORMAT', 'd/m/Y');
define('DATETIME_FORMAT', 'd/m/Y H:i');
define('TIME_FORMAT', 'H:i');

// ==========================
// FUNCIONES AUXILIARES
// ==========================
if (!function_exists('asset')) {
    function asset($path) {
        return ASSETS_URL . ltrim($path, '/');
    }
}

if (!function_exists('url')) {
    function url($path = '') {
        return BASE_URL . ltrim($path, '/');
    }
}

if (!function_exists('config')) {
    function config($key, $default = null) {
        static $config = null;
        if ($config === null) {
            $config = require __DIR__ . '/database.php';
        }
        return $config[$key] ?? $default;
    }
}

// ==========================
// CREAR DIRECTORIOS NECESARIOS
// ==========================
$directories = [
    CACHE_PATH,
    LOGS_PATH,
    SESSIONS_PATH,
    UPLOADS_PATH
];

foreach ($directories as $dir) {
    if (!file_exists($dir)) {
        mkdir($dir, 0755, true);
    }
    
    // Crear archivo .gitkeep para mantener los directorios en Git
    if (!file_exists($dir . '.gitkeep')) {
        file_put_contents($dir . '.gitkeep', '');
    }
}

// ==========================
// MODO DEBUG
// ==========================
define('DEBUG_MODE', true);

if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    
    // Registrar inicialización
    error_log(sprintf("[INIT] Constantes cargadas en %s", date(DATETIME_FORMAT)), 3, LOGS_PATH . 'application.log');
}