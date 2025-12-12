<?php
require_once __DIR__ . '/../models/Question.php';
require_once __DIR__ . '/../models/Answer.php';
require_once __DIR__ . '/../../includes/auth.php';

class QuestionController {
    public function index() {
        $order = $_GET['order'] ?? 'date';
        $questions = Question::all($order);
        view('questions_list', ['questions' => $questions]);
    }

    public function show() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            $_SESSION['error'] = "ID de pregunta no especificado";
            header('Location: index.php?page=questions');
            exit;
        }

        $question = Question::find($id);
        if (!$question) {
            $_SESSION['error'] = "Pregunta no encontrada";
            header('Location: index.php?page=questions');
            exit;
        }

        $answers = Answer::allByQuestion($id);
        view('question_show', ['q' => $question, 'answers' => $answers]);
    }

    public function create() {
        requireLogin();
        view('question_form');
    }

    public function store() {
        requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=questions');
            exit;
        }

        try {
            $title = trim($_POST['title'] ?? '');
            $content = trim($_POST['content'] ?? '');
            $user_id = getCurrentUserId();
            
            if (strlen($title) < 10) {
                throw new Exception("El título debe tener al menos 10 caracteres");
            }
            
            if (strlen($content) < 20) {
                throw new Exception("El contenido debe tener al menos 20 caracteres");
            }
            
            if (!$user_id) {
                throw new Exception("Debes iniciar sesión para crear preguntas");
            }

            $id = Question::create($title, $content, $user_id);
            
            $_SESSION['success'] = "Pregunta creada exitosamente";
            header("Location: index.php?page=question&id=$id");
            exit;
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            $_SESSION['old_input'] = $_POST;
            header('Location: index.php?page=question_create');
            exit;
        }
    }

    public function edit() {
        requireLogin();
        
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: index.php?page=questions');
            exit;
        }

        $question = Question::find($id);
        if (!$question) {
            $_SESSION['error'] = "Pregunta no encontrada";
            header('Location: index.php?page=questions');
            exit;
        }

        // Verificar que el usuario sea el dueño de la pregunta
        if (!isset($question['user_id']) || $question['user_id'] != getCurrentUserId()) {
            $_SESSION['error'] = "No tienes permiso para editar esta pregunta";
            header('Location: index.php?page=question&id=' . $question['id']);
            exit;
        }

        view('question_form', ['question' => $question]);
    }

    public function update() {
        requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=questions');
            exit;
        }

        try {
            $id = intval($_POST['id'] ?? 0);
            $title = trim($_POST['title'] ?? '');
            $content = trim($_POST['content'] ?? '');
            $user_id = getCurrentUserId();
            
            if (!$id || strlen($title) < 10 || strlen($content) < 20) {
                throw new Exception("Datos inválidos para actualizar pregunta");
            }

            $question = Question::find($id);
            if (!$question) {
                throw new Exception("Pregunta no encontrada");
            }

            // Verificar que el usuario sea el dueño
            if (!isset($question['user_id']) || $question['user_id'] != $user_id) {
                throw new Exception("No tienes permiso para editar esta pregunta");
            }

            Question::update($id, $title, $content);
            
            $_SESSION['success'] = "Pregunta actualizada exitosamente";
            header("Location: index.php?page=question&id=$id");
            exit;
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            $_SESSION['old_input'] = $_POST;
            header("Location: index.php?page=question_edit&id=$id");
            exit;
        }
    }

    public function delete() {
        requireLogin();
        
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: index.php?page=questions');
            exit;
        }

        try {
            $question = Question::find($id);
            if (!$question) {
                throw new Exception("Pregunta no encontrada");
            }

            // Verificar que el usuario sea el dueño o sea administrador
            if (!isset($question['user_id']) || $question['user_id'] != getCurrentUserId()) {
                throw new Exception("No tienes permiso para eliminar esta pregunta");
            }

            Question::delete($id);
            
            $_SESSION['success'] = "Pregunta eliminada exitosamente";
            header('Location: index.php?page=questions');
            exit;
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: index.php?page=questions');
            exit;
        }
    }
}