<?php
require_once __DIR__ . '/Model.php';

class Answer extends Model {

    public static function allByQuestion($question_id) {
        $pdo = self::getConnection();
        $stmt = $pdo->prepare("
            SELECT a.*, COALESCE(SUM(v.value),0) as votes, u.username as user_username
            FROM answers a
            LEFT JOIN votes v ON v.answer_id = a.id
            LEFT JOIN users u ON u.id = a.user_id
            WHERE a.question_id = ?
            GROUP BY a.id
            ORDER BY a.created_at ASC
        ");
        $stmt->execute([$question_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function create($question_id, $user_id, $content) {
        $pdo = self::getConnection();
        $stmt = $pdo->prepare("INSERT INTO answers (question_id, user_id, content) VALUES (?, ?, ?)");
        $stmt->execute([$question_id, $user_id, $content]);
        return $pdo->lastInsertId();
    }

    public static function find($id) {
        $pdo = self::getConnection();
        $stmt = $pdo->prepare("
            SELECT a.*, u.username as user_username, u.email as user_email
            FROM answers a
            LEFT JOIN users u ON u.id = a.user_id
            WHERE a.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function update($id, $content) {
        $pdo = self::getConnection();
        $stmt = $pdo->prepare("
            UPDATE answers 
            SET content = ?, updated_at = CURRENT_TIMESTAMP 
            WHERE id = ?
        ");
        return $stmt->execute([$content, $id]);
    }

    public static function delete($id) {
        $pdo = self::getConnection();
        $stmt = $pdo->prepare("DELETE FROM answers WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public static function countByQuestion($question_id) {
        $pdo = self::getConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM answers WHERE question_id = ?");
        $stmt->execute([$question_id]);
        return intval($stmt->fetchColumn());
    }

    // =====================
    // NUEVOS MÉTODOS POR USUARIO
    // =====================

    /**
     * Obtiene las respuestas de un usuario específico
     */
    public static function allByUser($user_id, $limit = 10) {
        $pdo = self::getConnection();
        $limit = (int)$limit; // asegurarse que sea entero

        $sql = "
            SELECT a.*, q.title as question_title, q.id as question_id, 
                   COALESCE(SUM(v.value),0) as votes, u.username as user_username
            FROM answers a
            JOIN questions q ON q.id = a.question_id
            LEFT JOIN votes v ON v.answer_id = a.id
            LEFT JOIN users u ON u.id = a.user_id
            WHERE a.user_id = ?
            GROUP BY a.id
            ORDER BY a.created_at DESC
            LIMIT $limit
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Cuenta las respuestas de un usuario
     */
    public static function countByUser($user_id) {
        $pdo = self::getConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM answers WHERE user_id = ?");
        $stmt->execute([$user_id]);
        return intval($stmt->fetchColumn());
    }
}
