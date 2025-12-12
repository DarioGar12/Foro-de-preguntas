<?php
// Si no se pasa un usuario específico, usar el usuario actual
if (!isset($user) && isset($_SESSION['user_id'])) {
    $user = \User::findById($_SESSION['user_id']);
}

if (!isset($user)): ?>
    <div class="user-card">
        <div class="user-avatar placeholder">U</div>
        <div class="user-info">
            <p class="user-name">Usuario no encontrado</p>
        </div>
    </div>
<?php else: ?>
    <div class="user-card <?= isset($compact) && $compact ? 'compact' : '' ?>">
        <div class="user-avatar">
            <span><?= strtoupper(substr($user['username'], 0, 1)) ?></span>
        </div>
        <div class="user-info">
            <p class="user-name"><?= htmlspecialchars($user['username']) ?></p>
            <?php if (!isset($compact) || !$compact): ?>
                <p class="user-stats">
                    <span class="stat-item">
                        <strong><?= \Question::countByUser($user['id']) ?></strong> preguntas
                    </span>
                    <span class="stat-item">
                        <strong><?= \Answer::countByUser($user['id']) ?></strong> respuestas
                    </span>
                </p>
                <?php if (isset($user['email'])): ?>
                    <p class="user-email"><?= htmlspecialchars($user['email']) ?></p>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<style>
.user-card {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px;
    background: var(--card);
    border-radius: 12px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    transition: transform 0.3s;
}

.user-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.user-card.compact {
    padding: 10px;
    background: none;
    box-shadow: none;
    gap: 10px;
}

.user-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: var(--accent);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 20px;
    font-weight: bold;
    flex-shrink: 0;
}

.user-avatar.placeholder {
    background: #9ca3af;
}

.user-info {
    flex: 1;
}

.user-name {
    margin: 0 0 4px 0;
    font-weight: 600;
    color: #1f2937;
    font-size: 16px;
}

.user-stats {
    display: flex;
    gap: 15px;
    font-size: 13px;
    color: var(--muted);
    margin: 4px 0;
}

.stat-item strong {
    color: var(--accent);
    margin-right: 4px;
}

.user-email {
    font-size: 13px;
    color: var(--muted);
    margin: 0;
}
</style>