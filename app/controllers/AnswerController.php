<?php
require_once __DIR__ . '/../models/Answer.php';
require_once __DIR__ . '/../models/Question.php';
require_once __DIR__ . '/../../includes/auth.php';

class AnswerController {
    public function create() {
        requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=questions');
            exit;
        }

        try {
            $question_id = intval($_POST['question_id'] ?? 0);
            $content = trim($_POST['content'] ?? '');
            $user_id = getCurrentUserId();
            
            if (!$question_id || $content === '') {
                throw new Exception("Datos inválidos para crear respuesta");
            }
            
            if (!$user_id) {
                throw new Exception("Debes iniciar sesión para crear respuestas");
            }

            $answer_id = Answer::create($question_id, $user_id, $content);
            
            // Redirigir a la pregunta específica
            header("Location: index.php?page=question&id=$question_id");
            exit;
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            $question_id = intval($_POST['question_id'] ?? 0);
            header("Location: index.php?page=question&id=$question_id");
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

        $answer = Answer::find($id);
        if (!$answer) {
            $_SESSION['error'] = "Respuesta no encontrada";
            header('Location: index.php?page=questions');
            exit;
        }

        // Verificar que el usuario sea el dueño de la respuesta
        if ($answer['user_id'] != getCurrentUserId()) {
            $_SESSION['error'] = "No tienes permiso para editar esta respuesta";
            header('Location: index.php?page=question&id=' . $answer['question_id']);
            exit;
        }

        $question = Question::find($answer['question_id']);
        view('answer_edit', ['answer' => $answer, 'question' => $question]);
    }

    public function update() {
        requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=questions');
            exit;
        }

        try {
            $id = intval($_POST['id'] ?? 0);
            $content = trim($_POST['content'] ?? '');
            $user_id = getCurrentUserId();
            
            if (!$id || $content === '') {
                throw new Exception("Datos inválidos para actualizar respuesta");
            }

            $answer = Answer::find($id);
            if (!$answer) {
                throw new Exception("Respuesta no encontrada");
            }

            // Verificar que el usuario sea el dueño
            if ($answer['user_id'] != $user_id) {
                throw new Exception("No tienes permiso para editar esta respuesta");
            }

            Answer::update($id, $content);
            
            $_SESSION['success'] = "Respuesta actualizada exitosamente";
            header("Location: index.php?page=question&id=" . $answer['question_id']);
            exit;
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            $id = intval($_POST['id'] ?? 0);
            header("Location: index.php?page=answer_edit&id=$id");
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
            $answer = Answer::find($id);
            if (!$answer) {
                throw new Exception("Respuesta no encontrada");
            }

            // Verificar que el usuario sea el dueño o sea administrador
            if ($answer['user_id'] != getCurrentUserId()) {
                throw new Exception("No tienes permiso para eliminar esta respuesta");
            }

            $question_id = $answer['question_id'];
            Answer::delete($id);
            
            $_SESSION['success'] = "Respuesta eliminada exitosamente";
            header("Location: index.php?page=question&id=$question_id");
            exit;
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: index.php?page=questions');
            exit;
        }
    }
}