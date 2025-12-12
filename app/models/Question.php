<?php
require_once __DIR__ . '/Model.php';

class Question extends Model {

    public static function all($order = 'date', $limit = 50) {
        $pdo = self::getConnection();
        $order = ($order === 'popular') ? 'popular' : 'date';
        $limit = (int)$limit;
        if ($limit <= 0) $limit = 50;

        if ($order === 'popular') {
            $sql = "
            SELECT q.*, COALESCE(COUNT(a.id),0) as answers_count,
                   COALESCE(SUM(v.value),0) as total_votes, u.username as user_username
            FROM questions q
            LEFT JOIN answers a ON a.question_id = q.id
            LEFT JOIN votes v ON v.answer_id = a.id
            LEFT JOIN users u ON u.id = q.user_id
            GROUP BY q.id
            ORDER BY total_votes DESC, q.created_at DESC
            LIMIT $limit
            ";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
        } else {
            $sql = "
            SELECT q.*, COALESCE(COUNT(a.id),0) as answers_count, u.username as user_username
            FROM questions q
            LEFT JOIN answers a ON a.question_id = q.id
            LEFT JOIN users u ON u.id = q.user_id
            GROUP BY q.id
            ORDER BY q.created_at DESC
            LIMIT $limit
            ";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
        }

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($id) {
        if (!$id) return null;
        $pdo = self::getConnection();
        $stmt = $pdo->prepare("
            SELECT q.*, u.username as user_username, u.email as user_email
            FROM questions q
            LEFT JOIN users u ON u.id = q.user_id
            WHERE q.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function create($title, $content, $user_id = null) {
        $pdo = self::getConnection();
        $stmt = $pdo->prepare("INSERT INTO questions (title, content, user_id) VALUES (?, ?, ?)");
        $stmt->execute([$title, $content, $user_id]);
        return $pdo->lastInsertId();
    }

    public static function update($id, $title, $content) {
        $pdo = self::getConnection();
        $stmt = $pdo->prepare("
            UPDATE questions 
            SET title = ?, content = ?, updated_at = CURRENT_TIMESTAMP 
            WHERE id = ?
        ");
        return $stmt->execute([$title, $content, $id]);
    }

    public static function delete($id) {
        $pdo = self::getConnection();
        $stmt = $pdo->prepare("DELETE FROM questions WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public static function countByUser($user_id) {
        $pdo = self::getConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM questions WHERE user_id = ?");
        $stmt->execute([$user_id]);
        return intval($stmt->fetchColumn());
    }

    // =====================
    // MÉTODO DE BÚSQUEDA
    // =====================
    public static function search($query, $limit = 20) {
        $pdo = self::getConnection();
        $query = "%{$query}%";
        $limit = (int)$limit;

        $sql = "
            SELECT q.*, COALESCE(COUNT(a.id),0) as answers_count, u.username as user_username
            FROM questions q
            LEFT JOIN answers a ON a.question_id = q.id
            LEFT JOIN users u ON u.id = q.user_id
            WHERE q.title LIKE ? OR q.content LIKE ?
            GROUP BY q.id
            ORDER BY q.created_at DESC
            LIMIT $limit
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$query, $query]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // =====================
    // NUEVO MÉTODO: preguntas de un usuario
    // =====================
    public static function allByUser($user_id, $limit = 10) {
        $pdo = self::getConnection();
        $limit = (int)$limit;

        $sql = "
            SELECT q.*, COALESCE(COUNT(a.id),0) as answers_count, u.username as user_username
            FROM questions q
            LEFT JOIN answers a ON a.question_id = q.id
            LEFT JOIN users u ON u.id = q.user_id
            WHERE q.user_id = ?
            GROUP BY q.id
            ORDER BY q.created_at DESC
            LIMIT $limit
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
