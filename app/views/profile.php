<?php
$userId = getCurrentUserId();
$user = $userId ? \User::findById($userId) : null;

if (!$user) {
    $_SESSION['error'] = "Debes iniciar sesión para ver tu perfil";
    header('Location: index.php?page=login');
    exit;
}

// Obtener estadísticas del usuario
$questions_count = \Question::countByUser($userId);
$answers_count = \Answer::countByUser($userId);
$total_votes = 0; // Podrías calcular votos recibidos si lo implementas

// Obtener preguntas y respuestas del usuario
$questions = \Question::allByUser($userId, 5); // Últimas 5 preguntas
$answers = \Answer::allByUser($userId, 5); // Últimas 5 respuestas
?>

<div class="profile-container">
    <div class="profile-header">
        <div class="profile-avatar">
            <span><?= strtoupper(substr($user['username'], 0, 1)) ?></span>
        </div>
        <div class="profile-info">
            <h1><?= htmlspecialchars($user['username']) ?></h1>
            <p class="profile-email"><?= htmlspecialchars($user['email']) ?></p>
            <div class="profile-stats">
                <div class="stat-item">
                    <strong><?= $questions_count ?></strong>
                    <span>Preguntas</span>
                </div>
                <div class="stat-item">
                    <strong><?= $answers_count ?></strong>
                    <span>Respuestas</span>
                </div>
                <div class="stat-item">
                    <strong><?= $total_votes ?></strong>
                    <span>Votos recibidos</span>
                </div>
            </div>
        </div>
    </div>

    <div class="profile-tabs">
        <button class="tab-btn active" data-tab="questions">Mis Preguntas</button>
        <button class="tab-btn" data-tab="answers">Mis Respuestas</button>
        <button class="tab-btn" data-tab="settings">Configuración</button>
    </div>

    <div class="tab-content active" id="questions-tab">
        <?php if (empty($questions)): ?>
            <p class="empty-state">Aún no has creado ninguna pregunta.</p>
            <a href="index.php?page=question_create" class="btn-primary">Crear primera pregunta</a>
        <?php else: ?>
            <div class="profile-items">
                <?php foreach ($questions as $q): ?>
                    <div class="profile-item">
                        <h3>
                            <a href="index.php?page=question&id=<?= $q['id'] ?>">
                                <?= htmlspecialchars($q['title']) ?>
                            </a>
                        </h3>
                        <div class="item-meta">
                            <span class="item-date"><?= date('d/m/Y', strtotime($q['created_at'])) ?></span>
                            <span class="item-answers"><?= $q['answers_count'] ?> respuestas</span>
                            <div class="item-actions">
                                <a href="index.php?page=question_edit&id=<?= $q['id'] ?>" class="action-btn edit">Editar</a>
                                <a href="index.php?page=question_delete&id=<?= $q['id'] ?>" class="action-btn delete" onclick="return confirm('¿Seguro que quieres eliminar esta pregunta?')">Eliminar</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="tab-content" id="answers-tab">
        <?php if (empty($answers)): ?>
            <p class="empty-state">Aún no has creado ninguna respuesta.</p>
            <a href="index.php?page=questions" class="btn-primary">Responder preguntas</a>
        <?php else: ?>
            <div class="profile-items">
                <?php foreach ($answers as $a): ?>
                    <div class="profile-item">
                        <p class="answer-content"><?= nl2br(htmlspecialchars($a['content'])) ?></p>
                        <div class="item-meta">
                            <span class="item-date"><?= date('d/m/Y', strtotime($a['created_at'])) ?></span>
                            <span class="item-votes"><?= $a['votes'] ?> votos</span>
                            <div class="item-actions">
                                <a href="index.php?page=answer_edit&id=<?= $a['id'] ?>" class="action-btn edit">Editar</a>
                                <a href="index.php?page=answer_delete&id=<?= $a['id'] ?>" class="action-btn delete" onclick="return confirm('¿Seguro que quieres eliminar esta respuesta?')">Eliminar</a>
                            </div>
                        </div>
                        <small class="item-question">
                            Respuesta a: <a href="index.php?page=question&id=<?= $a['question_id'] ?>">
                                <?= htmlspecialchars($a['question_title']) ?>
                            </a>
                        </small>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="tab-content" id="settings-tab">
        <div class="settings-section">
            <h3>Información Personal</h3>
            <form method="POST" action="index.php?page=profile_update" class="settings-form">
                <div class="form-group">
                    <label for="username">Nombre de usuario</label>
                    <input type="text" id="username" name="username" required 
                           value="<?= htmlspecialchars($user['username']) ?>">
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required 
                           value="<?= htmlspecialchars($user['email']) ?>">
                </div>
                <div class="form-group">
                    <button type="submit" class="btn-primary">Actualizar información</button>
                </div>
            </form>
        </div>

        <div class="settings-section">
            <h3>Cambiar Contraseña</h3>
            <form method="POST" action="index.php?page=profile_password" class="settings-form">
                <div class="form-group">
                    <label for="current_password">Contraseña actual</label>
                    <input type="password" id="current_password" name="current_password" required>
                </div>
                <div class="form-group">
                    <label for="new_password">Nueva contraseña</label>
                    <input type="password" id="new_password" name="new_password" required minlength="6">
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirmar nueva contraseña</label>
                    <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
                </div>
                <div class="form-group">
                    <button type="submit" class="btn-primary">Cambiar contraseña</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.profile-container {
    max-width: 1000px;
    margin: 30px auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    align-items: center;
    gap: 30px;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid #eee;
}

.profile-avatar {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: var(--accent);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 48px;
    font-weight: bold;
    flex-shrink: 0;
}

.profile-info {
    flex: 1;
}

.profile-info h1 {
    margin: 0 0 8px 0;
    font-size: 32px;
    color: #1f2937;
}

.profile-email {
    color: var(--muted);
    margin-bottom: 15px;
    font-size: 16px;
}

.profile-stats {
    display: flex;
    gap: 20px;
}

.stat-item {
    text-align: center;
}

.stat-item strong {
    display: block;
    font-size: 24px;
    color: var(--accent);
    margin-bottom: 4px;
}

.stat-item span {
    font-size: 14px;
    color: var(--muted);
}

.profile-tabs {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
    border-bottom: 2px solid #e5e7eb;
}

.tab-btn {
    padding: 10px 20px;
    background: none;
    border: none;
    color: #6b7280;
    font-size: 16px;
    cursor: pointer;
    position: relative;
    transition: all 0.3s;
}

.tab-btn:hover {
    color: var(--accent);
}

.tab-btn.active {
    color: var(--accent);
    font-weight: 500;
}

.tab-btn.active::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    right: 0;
    height: 3px;
    background: var(--accent);
}

.tab-content {
    display: none;
}

.tab-content.active {
    display: block;
}

.empty-state {
    text-align: center;
    color: var(--muted);
    margin: 40px 0;
    font-size: 18px;
}

.profile-items {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.profile-item {
    background: var(--card);
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    transition: transform 0.3s;
}

.profile-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.profile-item h3 {
    margin: 0 0 10px 0;
    font-size: 18px;
}

.profile-item h3 a {
    color: #1f2937;
    text-decoration: none;
    transition: color 0.3s;
}

.profile-item h3 a:hover {
    color: var(--accent);
}

.item-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: var(--muted);
    font-size: 14px;
    margin-top: 8px;
}

.item-date, .item-answers, .item-votes {
    display: flex;
    align-items: center;
    gap: 6px;
}

.item-actions {
    display: flex;
    gap: 8px;
}

.item-question {
    display: block;
    margin-top: 8px;
    font-size: 14px;
    color: var(--accent);
}

.settings-section {
    background: var(--card);
    padding: 25px;
    border-radius: 12px;
    margin-bottom: 25px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.settings-section h3 {
    margin-top: 0;
    margin-bottom: 20px;
    color: #1f2937;
    font-size: 20px;
}

.settings-form .form-group {
    margin-bottom: 15px;
}

.settings-form .form-group label {
    display: block;
    margin-bottom: 6px;
    font-weight: 500;
    color: #333;
}

.settings-form .form-group input {
    width: 100%;
    padding: 10px 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 16px;
    transition: border-color 0.3s;
}

.settings-form .form-group input:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
}

.answer-content {
    margin-bottom: 10px;
    line-height: 1.6;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabButtons = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');
    
    tabButtons.forEach(button => {
        button.addEventListener('click', () => {
            // Quitar clase active de todos los botones
            tabButtons.forEach(btn => btn.classList.remove('active'));
            // Quitar clase active de todos los contenidos
            tabContents.forEach(content => content.classList.remove('active'));
            
            // Añadir clase active al botón clickeado
            button.classList.add('active');
            
            // Mostrar el contenido correspondiente
            const tabId = button.getAttribute('data-tab');
            document.getElementById(`${tabId}-tab`).classList.add('active');
        });
    });
});
</script>