<?php
// ==========================
// CARGAR CONSTANTES PRIMERO
// ==========================
require_once __DIR__ . '/config/constants.php';

// ==========================
// CARGAR CONFIGURACIÓN Y CONEXIÓN PDO
// ==========================
require_once __DIR__ . '/config/database.php';

// ==========================
// CARGAR MODELO BASE
// ==========================
require_once __DIR__ . '/app/models/Model.php';
\Model::setConnection($pdo);

// ==========================
// CARGAR SESIONES PRIMERO (crítico para auth)
// ==========================
require_once __DIR__ . '/includes/session.php'; // Debe cargarse primero
require_once __DIR__ . '/includes/auth.php';    // Depende de session.php

// ==========================
// CARGAR MODELOS
// ==========================
require_once __DIR__ . '/app/models/User.php';
require_once __DIR__ . '/app/models/Question.php';
require_once __DIR__ . '/app/models/Answer.php';
require_once __DIR__ . '/app/models/Vote.php';

// ==========================
// HELPERS
// ==========================
require_once __DIR__ . '/includes/helpers.php';

// ==========================
// MANEJADOR DE ERRORES GLOBAL
// ==========================
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    if (!(error_reporting() & $errno)) return;
    throw new ErrorException($errstr, 0, $errno, $errfile, $errline);
});

set_exception_handler(function($exception) {
    error_log(sprintf("[ERROR] %s in %s on line %d\n%s", 
        $exception->getMessage(), $exception->getFile(), $exception->getLine(),
        $exception->getTraceAsString()));
    
    $code = $exception->getCode() ?: 500;
    http_response_code($code);
    
    if (!headers_sent()) {
        try {
            view('error', [
                'code' => $code,
                'message' => $exception->getMessage(),
                'exception' => $exception
            ]);
        } catch (Exception $e) {
            echo "<h1>Error del servidor</h1><p>" . htmlspecialchars($exception->getMessage()) . "</p>";
        }
    } else {
        echo "<h1>Error del servidor</h1><p>" . htmlspecialchars($exception->getMessage()) . "</p>";
    }
    exit;
});

// ==========================
// ROUTER SIMPLE
// ==========================
$page = $_GET['page'] ?? 'home';

try {
    switch ($page) {
        /* =====================
           RUTAS PRINCIPALES
        ====================== */
        case 'home':
            require __DIR__ . '/app/controllers/HomeController.php';
            $controller = new HomeController();
            $controller->index();
            break;

        case 'questions':
            require __DIR__ . '/app/controllers/QuestionController.php';
            $controller = new QuestionController();
            $controller->index();
            break;

        case 'question':
            require __DIR__ . '/app/controllers/QuestionController.php';
            $controller = new QuestionController();
            $controller->show();
            break;

        /* =====================
           LOGIN / USER
        ====================== */
        case 'login':
            require __DIR__ . '/app/controllers/UserController.php';
            $controller = new UserController();
            $controller->login();
            break;

        case 'register':
            require __DIR__ . '/app/controllers/UserController.php';
            $controller = new UserController();
            $controller->register();
            break;

        case 'authenticate':
            require __DIR__ . '/app/controllers/UserController.php';
            $controller = new UserController();
            $controller->authenticate();
            break;

        case 'create_account':
            require __DIR__ . '/app/controllers/UserController.php';
            $controller = new UserController();
            $controller->createAccount();
            break;

        case 'logout':
            require __DIR__ . '/app/controllers/UserController.php';
            $controller = new UserController();
            $controller->logout();
            break;

        /* =====================
           ANSWERS CRUD
        ====================== */
        case 'answer_create':
            requireLogin();
            require __DIR__ . '/app/controllers/AnswerController.php';
            $controller = new AnswerController();
            $controller->create();
            break;

        case 'answer_edit':
            requireLogin();
            require __DIR__ . '/app/controllers/AnswerController.php';
            $controller = new AnswerController();
            $controller->edit();
            break;

        case 'answer_update':
            requireLogin();
            require __DIR__ . '/app/controllers/AnswerController.php';
            $controller = new AnswerController();
            $controller->update();
            break;

        case 'answer_delete':
            requireLogin();
            require __DIR__ . '/app/controllers/AnswerController.php';
            $controller = new AnswerController();
            $controller->delete();
            break;

        /* =====================
           QUESTIONS CRUD
        ====================== */
        case 'question_create':
            requireLogin();
            require __DIR__ . '/app/controllers/QuestionController.php';
            $controller = new QuestionController();
            $controller->create();
            break;

        case 'question_store':
            requireLogin();
            require __DIR__ . '/app/controllers/QuestionController.php';
            $controller = new QuestionController();
            $controller->store();
            break;

        case 'question_edit':
            requireLogin();
            require __DIR__ . '/app/controllers/QuestionController.php';
            $controller = new QuestionController();
            $controller->edit();
            break;

        case 'question_update':
            requireLogin();
            require __DIR__ . '/app/controllers/QuestionController.php';
            $controller = new QuestionController();
            $controller->update();
            break;

        case 'question_delete':
            requireLogin();
            require __DIR__ . '/app/controllers/QuestionController.php';
            $controller = new QuestionController();
            $controller->delete();
            break;

        /* =====================
           PERFIL
        ====================== */
        case 'profile':
            requireLogin();
            require __DIR__ . '/app/controllers/UserController.php';
            $controller = new UserController();
            $controller->profile();
            break;

        case 'profile_update':
            requireLogin();
            require __DIR__ . '/app/controllers/UserController.php';
            $controller = new UserController();
            $controller->profileUpdate();
            break;

        case 'profile_password':
            requireLogin();
            require __DIR__ . '/app/controllers/UserController.php';
            $controller = new UserController();
            $controller->profilePassword();
            break;

        /* =====================
           DEFAULT
        ====================== */
        default:
            throw new Exception("Página no encontrada", 404);
    }
} catch (Exception $e) {
    $code = $e->getCode() ?: 500;
    http_response_code($code);
    
    if ($code === 401 || $code === 403) {
        // Redirigir a login para errores de autenticación/autorización
        session()->flash('error', $e->getMessage());
        header('Location: index.php?page=login');
        exit;
    }
    
    view('error', [
        'code' => $code,
        'message' => $e->getMessage(),
        'exception' => $e
    ]);
}