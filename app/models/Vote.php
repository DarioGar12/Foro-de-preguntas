<?php
require_once __DIR__ . '/Model.php';

class Vote extends Model {
    public static function cast($answer_id, $user_id, $value) {
        $pdo = self::getConnection();

        // Validar parámetros
        if (!in_array($value, [1, -1])) {
            throw new Exception("Valor de voto inválido. Solo se permiten +1 o -1.");
        }
        
        if (!$answer_id || !is_numeric($answer_id)) {
            throw new Exception("ID de respuesta inválido.");
        }

        // determinar identificador del votante: user_id (si autenticado) o session_id para anónimos
        $session_id = null;
        if (session_status() === PHP_SESSION_NONE) @session_start();
        $session_id = session_id() ?: null;

        if (!$user_id && !$session_id) {
            throw new Exception("No se puede identificar al votante. Inicia sesión o habilita cookies.");
        }

        // Verificar límite de votos por sesión/usuario
        self::checkVoteLimit($answer_id, $user_id, $session_id);

        // Buscar voto existente por este votante (por user_id si existe, si no por session_id)
        if ($user_id) {
            $stmt = $pdo->prepare("SELECT id, value FROM votes WHERE answer_id = ? AND user_id = ? LIMIT 1");
            $stmt->execute([$answer_id, $user_id]);
        } else {
            $stmt = $pdo->prepare("SELECT id, value FROM votes WHERE answer_id = ? AND session_id = ? LIMIT 1");
            $stmt->execute([$answer_id, $session_id]);
        }
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existing) {
            // Si el usuario ya votó con el mismo valor -> anular voto (toggle off)
            if (intval($existing['value']) === intval($value)) {
                $stmt = $pdo->prepare("DELETE FROM votes WHERE id = ?");
                $stmt->execute([$existing['id']]);
                return null; // devolvemos null para indicar que se anuló
            }
            // Si votó distinto -> actualizar al nuevo valor
            $stmt = $pdo->prepare("UPDATE votes SET value = ?, created_at = CURRENT_TIMESTAMP WHERE id = ?");
            $stmt->execute([$value, $existing['id']]);
            return $existing['id'];
        }

        // No había voto: insertar nuevo, guardando session_id para anónimos
        $stmt = $pdo->prepare("INSERT INTO votes (answer_id, user_id, session_id, value) VALUES (?, ?, ?, ?)");
        $stmt->execute([$answer_id, $user_id, $session_id, $value]);
        return $pdo->lastInsertId();
    }

    private static function checkVoteLimit($answer_id, $user_id, $session_id) {
        $pdo = self::getConnection();
        
        // Límite: máximo 3 votos por hora por usuario/sesión en la misma respuesta
        $timeLimit = date('Y-m-d H:i:s', strtotime('-1 hour'));
        
        if ($user_id) {
            $stmt = $pdo->prepare("
                SELECT COUNT(*) as vote_count 
                FROM votes 
                WHERE answer_id = ? 
                AND user_id = ? 
                AND created_at > ?
            ");
            $stmt->execute([$answer_id, $user_id, $timeLimit]);
        } else {
            $stmt = $pdo->prepare("
                SELECT COUNT(*) as vote_count 
                FROM votes 
                WHERE answer_id = ? 
                AND session_id = ? 
                AND created_at > ?
            ");
            $stmt->execute([$answer_id, $session_id, $timeLimit]);
        }
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result['vote_count'] >= 3) {
            throw new Exception("Has alcanzado el límite de votos para esta respuesta. Intenta de nuevo más tarde.");
        }
    }

    public static function getVoteCount($answer_id) {
        $pdo = self::getConnection();
        $stmt = $pdo->prepare("SELECT COALESCE(SUM(value),0) as votes FROM votes WHERE answer_id = ?");
        $stmt->execute([$answer_id]);
        return intval($stmt->fetchColumn());
    }
}