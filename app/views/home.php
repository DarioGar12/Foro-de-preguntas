<div class="home-container">
    <div class="question-controls">
        <h2>👋 Bienvenido al Foro QA</h2>
        <p>Explora las preguntas más recientes, participa en discusiones y comparte tu conocimiento con la comunidad.</p>
        
        <?php if (!isLoggedIn()): ?>
            <div class="auth-required">
                <p class="mb-2">🌟 <strong>¡Únete a nuestra comunidad!</strong> Regístrate para poder crear preguntas, responder y votar.</p>
                <div class="auth-buttons-inline">
                    <a href="index.php?page=login" class="btn-secondary">Iniciar Sesión</a>
                    <a href="index.php?page=register" class="btn-primary">Crear Cuenta</a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="questions-section">
        <h2>
            <i>📚</i> Últimas Preguntas
        </h2>
        
        <div class="order-controls">
            <div class="order-select-container">
                <label for="order-select">Ordenar por:</label>
                <select id="order-select" class="order-select">
                    <option value="date" <?= ($_GET['order'] ?? 'date') === 'date' ? 'selected' : '' ?>>Más recientes</option>
                    <option value="popular" <?= ($_GET['order'] ?? '') === 'popular' ? 'selected' : '' ?>>Más populares</option>
                </select>
            </div>
            <a href="index.php?page=questions" class="view-all-btn btn-secondary">
                <i>→</i> Ver todas las preguntas
            </a>
        </div>

        <div id="questions-container">
            <?php if (empty($questions)): ?>
                <div class="loading-message">
                    <p>Cargando preguntas...</p>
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

<style>
.auth-required {
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    border-radius: 8px;
    padding: 1rem;
    margin-top: 1rem;
}

.auth-buttons-inline {
    display: flex;
    gap: 0.8rem;
    margin-top: 0.8rem;
    flex-wrap: wrap;
}

.auth-buttons-inline a {
    flex: 1;
    min-width: 120px;
    text-align: center;
}

.view-all-btn {
    padding: 0.4rem 1rem !important;
    font-size: 0.95rem !important;
}

.meta {
    display: flex;
    gap: 1rem;
    color: var(--gray);
    font-size: 0.9rem;
    margin-top: 0.5rem;
}

.meta span {
    display: flex;
    align-items: center;
    gap: 0.3rem;
}

.answers-count {
    color: var(--primary);
    font-weight: 500;
}

.author {
    color: var(--dark);
}

.date {
    color: var(--gray);
    margin-left: auto;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const orderSelect = document.getElementById('order-select');
    if (orderSelect) {
        orderSelect.addEventListener('change', function() {
            const order = this.value;
            // Recargar preguntas con el nuevo orden
            loadQuestions(order);
        });
    }
    
    function loadQuestions(order = 'date') {
        fetch(`public/api.php?action=get_questions&order=${order}`)
            .then(response => response.json())
            .then(data => {
                if (data.ok) {
                    renderQuestions(data.data);
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
    }
    
    function renderQuestions(questions) {
        const container = document.getElementById('questions-container');
        container.innerHTML = '';
        
        if (questions.length === 0) {
            container.innerHTML = '<p class="loading-message">No hay preguntas disponibles.</p>';
            return;
        }
        
        questions.forEach(q => {
            const questionItem = document.createElement('div');
            questionItem.className = 'question-item';
            questionItem.innerHTML = `
                <a href="index.php?page=question&id=${q.id}">
                    <h3>${escapeHtml(q.title)}</h3>
                </a>
                <div class="meta">
                    <span class="answers-count">${q.answers_count ?? 0} respuestas</span>
                    <span class="author">${q.user_username || 'Anónimo'}</span>
                    <span class="date">${formatDate(q.created_at)}</span>
                </div>
            `;
            container.appendChild(questionItem);
        });
    }
    
    function escapeHtml(unsafe) {
        return unsafe
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }
    
    function formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('es-ES', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric'
        });
    }
    
    // Cargar preguntas iniciales
    const initialOrder = new URLSearchParams(window.location.search).get('order') || 'date';
    loadQuestions(initialOrder);
});
</script>