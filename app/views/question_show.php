<?php if (!$q): ?>
  <p>Pregunta no encontrada.</p>
<?php else: ?>
  <h2 id="question-title"><?= htmlspecialchars($q['title']) ?></h2>
  <div class="question-meta">
    <span class="question-author">
        <?php if ($q['user_username']): ?>
            Por: <strong><?= htmlspecialchars($q['user_username']) ?></strong>
        <?php else: ?>
            Por: Usuario anónimo
        <?php endif; ?>
    </span>
    <span class="question-date"><?= date('d/m/Y H:i', strtotime($q['created_at'])) ?></span>
  </div>
  <div id="question-content"><?= nl2br(htmlspecialchars($q['content'])) ?></div>

  <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == ($q['user_id'] ?? 0)): ?>
    <div class="question-actions">
        <a href="index.php?page=question_edit&id=<?= $q['id'] ?>" class="action-btn edit">Editar pregunta</a>
        <a href="index.php?page=question_delete&id=<?= $q['id'] ?>" class="action-btn delete" onclick="return confirm('¿Seguro que quieres eliminar esta pregunta?')">Eliminar pregunta</a>
    </div>
  <?php endif; ?>

  <h3>Respuestas (<?= count($answers) ?>)</h3>
  <div id="answers-list">
    <?php if (empty($answers)): ?>
      <p>No hay respuestas para esta pregunta. ¡Sé el primero en responder!</p>
    <?php else: ?>
      <?php foreach ($answers as $a): ?>
        <?php 
        // Cargar el partial de respuesta
        $answer = $a;
        require __DIR__ . '/partials/answer_item.php'; 
        ?>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <?php if (isset($_SESSION['user_id'])): ?>
    <h4>Agregar respuesta</h4>
    <form method="POST" action="index.php?page=answer_create" class="answer-form">
      <input type="hidden" name="question_id" value="<?= $q['id'] ?>">
      <div class="form-group">
        <textarea name="content" placeholder="Tu respuesta" required></textarea>
        <small class="form-text">Sé claro y conciso. Proporciona ejemplos si es necesario.</small>
      </div>
      <div class="form-group">
        <button type="submit" class="btn-primary">Publicar respuesta</button>
      </div>
    </form>
  <?php else: ?>
    <div class="login-required">
      <p>Debes <a href="index.php?page=login">iniciar sesión</a> para poder responder preguntas.</p>
    </div>
  <?php endif; ?>

  <input type="hidden" name="page-question-id" value="<?= $q['id'] ?>">
<?php endif; ?>