<?php
$editing = isset($question); // Determina si es edición o creación
$title = $editing ? 'Editar Pregunta' : 'Crear Nueva Pregunta';
$action = $editing ? "index.php?page=question_update&id={$question['id']}" : "index.php?page=question_create";
?>

<div class="question-form-container">
    <h2><?= $title ?></h2>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="notification error show">
            <div class="notification-content">
                <?= htmlspecialchars($_SESSION['error']) ?>
                <button class="notification-close">×</button>
            </div>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="notification success show">
            <div class="notification-content">
                <?= htmlspecialchars($_SESSION['success']) ?>
                <button class="notification-close">×</button>
            </div>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <form method="POST" action="<?= $action ?>" class="question-form">
        <input type="hidden" name="id" value="<?= $editing ? $question['id'] : '' ?>">
        
        <div class="form-group">
            <label for="title">Título de la pregunta</label>
            <input type="text" id="title" name="title" required 
                   value="<?= $editing ? htmlspecialchars($question['title']) : '' ?>"
                   placeholder="Describe tu pregunta en pocas palabras">
        </div>
        
        <div class="form-group">
            <label for="content">Contenido de la pregunta</label>
            <textarea id="content" name="content" required 
                      placeholder="Explica tu pregunta con detalle"><?= $editing ? htmlspecialchars($question['content']) : '' ?></textarea>
            <small class="form-text">Sé claro y conciso. Proporciona contexto y muestra lo que has intentado.</small>
        </div>
        
        <div class="form-group">
            <button type="submit" class="btn-primary">
                <?= $editing ? 'Actualizar Pregunta' : 'Publicar Pregunta' ?>
            </button>
            <a href="index.php?page=questions" class="btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<style>
.question-form-container {
    max-width: 800px;
    margin: 30px auto;
    background: var(--card);
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.question-form h2 {
    margin-top: 0;
    color: #333;
    font-size: 24px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #333;
}

.form-group input[type="text"],
.form-group textarea {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 16px;
    transition: border-color 0.3s;
}

.form-group input[type="text"]:focus,
.form-group textarea:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
}

.form-group textarea {
    min-height: 200px;
    resize: vertical;
}

.form-text {
    display: block;
    margin-top: 4px;
    font-size: 13px;
    color: var(--muted);
}

.btn-primary {
    background: var(--accent);
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.3s;
}

.btn-primary:hover {
    background: #1d4ed8;
}

.btn-secondary {
    background: #e5e7eb;
    color: #333;
    border: none;
    padding: 12px 24px;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 500;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    margin-left: 10px;
    transition: background 0.3s;
}

.btn-secondary:hover {
    background: #d1d5db;
}

.answer-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
    padding-bottom: 10px;
    border-bottom: 1px solid #eee;
}

.answer-author {
    display: flex;
    flex-direction: column;
}

.author-name {
    font-weight: 600;
    color: var(--accent);
}

.author-time {
    font-size: 12px;
    color: var(--muted);
}

.answer-actions {
    display: flex;
    gap: 8px;
}

.action-btn {
    padding: 6px 10px;
    border-radius: 4px;
    text-decoration: none;
    font-size: 13px;
    transition: all 0.3s;
}

.action-btn.edit {
    background: #dbeafe;
    color: var(--accent);
    border: 1px solid var(--accent);
}

.action-btn.edit:hover {
    background: #bfdbfe;
}

.action-btn.delete {
    background: #fee2e2;
    color: #ef4444;
    border: 1px solid #ef4444;
}

.action-btn.delete:hover {
    background: #fecaca;
}

.answer-content {
    margin-bottom: 15px;
    line-height: 1.6;
}

.answer-footer {
    padding-top: 10px;
    border-top: 1px solid #eee;
}

.answer-votes {
    display: flex;
    align-items: center;
    gap: 10px;
}

.vote-btn {
    padding: 4px 8px;
    border: 1px solid #ddd;
    border-radius: 4px;
    background: #f8fafc;
    cursor: pointer;
    transition: all 0.3s;
}

.vote-btn:hover {
    background: #e0e7ff;
    border-color: var(--accent);
}

.vote-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
</style>