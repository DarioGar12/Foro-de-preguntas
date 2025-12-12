<div class="home-container">
    <div class="questions-section">
        <h2>
            <i>📚</i> 
            <?php 
            $order = $_GET['order'] ?? 'date';
            echo $order === 'popular' ? 'Preguntas Populares' : 'Todas las Preguntas';
            ?>
        </h2>
        
        <div class="order-controls">
            <div class="order-select-container">
                <label for="order-select">Ordenar por:</label>
                <select id="order-select" class="order-select">
                    <option value="date" <?= $order === 'date' ? 'selected' : '' ?>>Más recientes</option>
                    <option value="popular" <?= $order === 'popular' ? 'selected' : '' ?>>Más populares</option>
                </select>
            </div>
            <?php if (isLoggedIn()): ?>
                <a href="index.php?page=question_create" class="btn-primary">
                    <i>+</i> Nueva Pregunta
                </a>
            <?php endif; ?>
        </div>

        <div id="questions-container">
            <?php 
            $order = $_GET['order'] ?? 'date';
            $questions = \Question::all($order, 20);
            if (empty($questions)): ?>
                <div class="empty-state">
                    <i>📚</i>
                    <h3>No hay preguntas</h3>
                    <p>¡Sé el primero en crear una pregunta y comenzar una discusión!</p>
                    <?php if (isLoggedIn()): ?>
                        <a href="index.php?page=question_create" class="btn-primary mt-2">
                            <i>+</i> Crear Primera Pregunta
                        </a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <?php foreach ($questions as $q): ?>
                    <div class="question-item">
                        <a href="index.php?page=question&id=<?= $q['id'] ?>">
                            <h3><?= htmlspecialchars($q['title']) ?></h3>
                        </a>
                        <div class="meta">
                            <span class="answers-count"><?= $q['answers_count'] ?? 0 ?> respuestas</span>
                            <span class="author"><?= $q['user_username'] ?? 'Anónimo' ?></span>
                            <span class="date"><?= date('d/m/Y', strtotime($q['created_at'])) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>