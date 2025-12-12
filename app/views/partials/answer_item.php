<?php
// Evitar errores si $answer no está definido
$answer = $answer ?? [];

// Valores por defecto
$id = $answer['id'] ?? 0;
$user_id = $answer['user_id'] ?? 0;
$username = $answer['user_username'] ?? 'Usuario anónimo';
$created_at = isset($answer['created_at']) ? date('d/m/Y H:i', strtotime($answer['created_at'])) : 'N/A';
$content = $answer['content'] ?? '';
$votes = $answer['votes'] ?? 0;

// Verificar si hay sesión activa para mostrar acciones
$can_edit = isset($_SESSION['user_id']) && $_SESSION['user_id'] == $user_id;
?>

<div class="answer-item" data-id="<?= $id ?>">
    <div class="answer-header">
        <div class="answer-author">
            <span class="author-name"><?= htmlspecialchars($username) ?></span>
            <span class="author-time"><?= $created_at ?></span>
        </div>
        <?php if ($can_edit): ?>
            <div class="answer-actions">
                <a href="index.php?page=answer_edit&id=<?= $id ?>" class="action-btn edit">Editar</a>
                <a href="index.php?page=answer_delete&id=<?= $id ?>" class="action-btn delete" onclick="return confirm('¿Seguro que quieres eliminar esta respuesta?')">Eliminar</a>
            </div>
        <?php endif; ?>
    </div>
    <div class="answer-content">
        <p><?= nl2br(htmlspecialchars($content)) ?></p>
    </div>
    <div class="answer-footer">
        <div class="answer-votes">
            Votos: <span class="vote-count" data-answer-id="<?= $id ?>"><?= (int)$votes ?></span>
            <?php if (isset($_SESSION['user_id'])): ?>
                <button class="vote-btn" data-id="<?= $id ?>" data-value="1">+1</button>
                <button class="vote-btn" data-id="<?= $id ?>" data-value="-1">-1</button>
            <?php else: ?>
                <small>(Inicia sesión para votar)</small>
            <?php endif; ?>
        </div>
    </div>
</div>
