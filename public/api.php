<?php
// public/api.php

// -------------------------
// INICIAR SESIÓN Y AUTENTICACIÓN
// -------------------------
require_once __DIR__ . '/../includes/session.php'; // inicia SessionManager
require_once __DIR__ . '/../includes/auth.php';    // funciones de login

// -------------------------
// CONFIGURACIÓN DE JSON Y ERRORES
// -------------------------
ob_start();
header('Content-Type: application/json; charset=utf-8');
error_reporting(E_ALL);
ini_set('display_errors', 0);

set_exception_handler(function($e){
    http_response_code(500);
    @ob_end_clean();
    echo json_encode(['ok'=>false,'error'=>$e->getMessage(),'type'=>'exception']);
    exit;
});

set_error_handler(function($severity, $message, $file, $line){
    throw new ErrorException($message, 0, $severity, $file, $line);
});

// -------------------------
// CONEXIÓN Y MODELOS
// -------------------------
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/models/Model.php';
require_once __DIR__ . '/../app/models/User.php';
require_once __DIR__ . '/../app/models/Question.php';
require_once __DIR__ . '/../app/models/Answer.php';
require_once __DIR__ . '/../app/models/Vote.php';

Model::setConnection($pdo);

// -------------------------
// FUNCIÓN DE RESPUESTA
// -------------------------
function respond(array $payload, int $status = 200) {
    http_response_code($status);
    $buf = @ob_get_clean();
    if ($buf !== false && strlen(trim($buf)) > 0) {
        $payload['debug'] = $buf;
    }
    echo json_encode($payload);
    exit;
}

// -------------------------
// AUTENTICACIÓN
// -------------------------
function requireAuth() {
    if (!isLoggedIn()) {
        throw new Exception("Debes iniciar sesión para realizar esta acción", 401);
    }
    return getCurrentUserId();
}

// -------------------------
// ACCIONES
// -------------------------
$action = $_GET['action'] ?? $_POST['action'] ?? null;

try {
    if ($action === 'get_questions') {
        $order = $_GET['order'] ?? 'date';
        $limit = intval($_GET['limit'] ?? 50);
        $list = Question::all($order, $limit);
        respond(['ok'=>true,'data'=>$list]);
    }

    if ($action === 'get_question') {
        $id = intval($_GET['id'] ?? 0);
        $q = Question::find($id);
        $answers = Answer::allByQuestion($id);
        respond(['ok'=>true,'data'=>['question'=>$q,'answers'=>$answers]]);
    }

    if ($action === 'create_question') {
        $user_id = requireAuth();
        $input = json_decode(file_get_contents('php://input'), true);
        $title = trim($input['title'] ?? '');
        $content = trim($input['content'] ?? '');
        if ($title === '' || $content === '') throw new Exception("Título y contenido requeridos");
        $id = Question::create($title, $content, $user_id);
        $list = Question::all('date', 50);
        respond(['ok'=>true,'id'=>$id,'data'=>$list]);
    }

    if ($action === 'create_answer') {
        $user_id = requireAuth();
        $input = json_decode(file_get_contents('php://input'), true);
        $question_id = intval($input['question_id'] ?? 0);
        $content = trim($input['content'] ?? '');
        if (!$question_id || $content === '') throw new Exception("Datos inválidos");
        $answer_id = Answer::create($question_id, $user_id, $content);
        $answers = Answer::allByQuestion($question_id);
        respond(['ok'=>true,'answer_id'=>$answer_id,'answers'=>$answers]);
    }

    if ($action === 'vote') {
        $user_id = requireAuth();
        $input = json_decode(file_get_contents('php://input'), true);
        $answer_id = intval($input['answer_id'] ?? 0);
        $value = intval($input['value'] ?? 0);
        if (!in_array($value, [1,-1])) throw new Exception("Valor de voto inválido");
        Vote::cast($answer_id, $user_id, $value);
        $votes = Vote::getVoteCount($answer_id);
        respond(['ok'=>true,'votes'=>intval($votes)]);
    }

    // ... aquí se mantienen todas las demás acciones (update/delete question/answer, search)

    throw new Exception("Acción no encontrada: " . ($action ?? 'null'));
} catch (Exception $e) {
    $status = $e->getCode() ?: 400;
    if ($status === 401) {
        http_response_code(401);
        respond(['ok'=>false,'error'=>$e->getMessage()], 401);
    } else {
        respond(['ok'=>false,'error'=>$e->getMessage()], $status);
    }
}
