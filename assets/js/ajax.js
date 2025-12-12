// assets/js/ajax.js
document.addEventListener('DOMContentLoaded', function () {

  // Obtener base URL dinámicamente considerando el subdirectorio
  const baseUrl = window.location.pathname.split('/').slice(0, -1).join('/') || '';
  const api = baseUrl + (baseUrl.endsWith('/') ? '' : '/') + 'public/api.php';
  
  console.log('Base URL:', baseUrl);
  console.log('API URL:', api);

  // cargar lista de preguntas (order = 'date' | 'popular')
  async function loadQuestions(order = 'date') {
    try {
      const res = await fetch(`${api}?action=get_questions&order=${order}`);
      if (!res.ok) {
        throw new Error(`HTTP error! status: ${res.status}`);
      }
      const json = await res.json();
      if (!json.ok) throw new Error(json.error || 'Error en la respuesta del servidor');
      renderQuestions(json.data);
    } catch (err) {
      console.error('Error loading questions:', err);
      showNotification('Error al cargar las preguntas. Por favor, intenta de nuevo.', 'error');
    }
  }

  function renderQuestions(list) {
    const container = document.getElementById('questions-container');
    if (!container) return;
    container.innerHTML = '';
    if (!list || list.length === 0) {
      container.innerHTML = '<p>No hay preguntas disponibles.</p>';
      return;
    }
    list.forEach(q => {
      const el = document.createElement('div');
      el.className = 'question-item';
      el.innerHTML = `
        <a class="q-link" href="index.php?page=question&id=${q.id}">
          <h3>${escapeHtml(q.title)}</h3>
        </a>
        <div class="meta">Respuestas: ${q.answers_count ?? 0} - Fecha: ${formatDate(q.created_at)}</div>
      `;
      container.appendChild(el);
    });
  }

  function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('es-ES', {
      year: 'numeric',
      month: 'short',
      day: 'numeric'
    });
  }

  // helper escape
  function escapeHtml(str) {
    if (!str) return '';
    return String(str).replace(/[&<>"'`=\/]/g, function(s){ return '&#'+s.charCodeAt(0)+';'; });
  }

  // crear pregunta (envío JSON) - ¡MEJORADO con manejo de login!
  const qForm = document.getElementById('create-question-form');
  if (qForm) {
    qForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const title = qForm.querySelector('input[name=title]').value.trim();
        const content = qForm.querySelector('textarea[name=content]').value.trim();
        if (!title || !content) return showNotification('Título y contenido son requeridos', 'error');

        try {
            const res = await fetch(api + '?action=create_question', {
                method: 'POST',
                headers: {'Content-Type':'application/json'},
                body: JSON.stringify({title, content})
            });
            
            // Si es 401 Unauthorized, redirigir a login
            if (res.status === 401) {
                window.location.href = 'index.php?page=login';
                return;
            }

            if (!res.ok) {
                const errorData = await res.json().catch(() => null);
                throw new Error(errorData?.error || `Error del servidor: ${res.status}`);
            }

            const j = await res.json();
            if (!j.ok) throw new Error(j.error || 'Error al crear pregunta');

            qForm.reset();
            showNotification('Pregunta creada exitosamente', 'success');

            // si el API devuelve la lista actualizada, la usamos; si no, recargamos desde el servidor
            if (j.data && Array.isArray(j.data)) {
              renderQuestions(j.data);
            } else {
              loadQuestions(); // recargar desde el servidor
            }
        } catch (err) {
            console.error('Error creating question:', err);
            if (err.message.includes('iniciar sesión')) {
                window.location.href = 'index.php?page=login';
            } else {
                showNotification(err.message || 'Error al crear la pregunta', 'error');
            }
        }
    });
  }

  // on question page: cargar pregunta + respuestas
  async function loadQuestionDetail(id) {
    try {
      const res = await fetch(`${api}?action=get_question&id=${id}`);
      if (!res.ok) throw new Error(`HTTP error! status: ${res.status}`);
      const j = await res.json();
      if (!j.ok) throw new Error(j.error || 'Error al cargar la pregunta');
      
      const q = j.data.question;
      const answers = j.data.answers;
      
      if (!q) {
        document.getElementById('question-content').innerHTML = '<p>Pregunta no encontrada</p>';
        return;
      }

      const titleEl = document.getElementById('question-title');
      const contentEl = document.getElementById('question-content');
      const answersEl = document.getElementById('answers-list');
      
      if (titleEl) titleEl.textContent = q.title;
      if (contentEl) contentEl.innerHTML = q.content.replace(/\n/g,'<br>');
      
      if (answersEl) {
        answersEl.innerHTML = '';
        answers.forEach(a => {
          const aEl = document.createElement('div');
            aEl.className = 'answer-item';
            aEl.dataset.id = a.id;
            aEl.innerHTML = `
              <p>${escapeHtml(a.content)}</p>
              <div class="answer-meta">
                Votos: <span class="vote-count" data-answer-id="${a.id}">${a.votes}</span>
                <button class="vote-btn" data-id="${a.id}" data-value="1">+1</button>
                <button class="vote-btn" data-id="${a.id}" data-value="-1">-1</button>
              </div>
            `;
          answersEl.appendChild(aEl);
        });
      }
    } catch (err) {
      console.error('Error loading question detail:', err);
      showNotification('Error al cargar los detalles de la pregunta', 'error');
    }
  }

  // enviar respuesta - ¡MEJORADO con manejo de login!
  const aForm = document.getElementById('create-answer-form');
  if (aForm) {
    aForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const content = aForm.querySelector('textarea[name=content]').value.trim();
        const qid = parseInt(aForm.querySelector('input[name=question_id]').value, 10);
        
        if (!content) return showNotification('Escribe una respuesta', 'error');
        if (!qid || isNaN(qid)) return showNotification('ID de pregunta inválido', 'error');

        try {
            const res = await fetch(api + '?action=create_answer', {
                method: 'POST',
                headers: {'Content-Type':'application/json'},
                body: JSON.stringify({question_id: qid, content})
            });
            
            if (res.status === 401) {
                window.location.href = 'index.php?page=login';
                return;
            }

            if (!res.ok) {
                const errorData = await res.json().catch(() => null);
                throw new Error(errorData?.error || `Error del servidor: ${res.status}`);
            }

            const j = await res.json();
            if (!j.ok) throw new Error(j.error || 'Error al publicar respuesta');

            aForm.querySelector('textarea[name=content]').value = '';
            showNotification('Respuesta publicada exitosamente', 'success');

            if (j.answers) {
              const answersEl = document.getElementById('answers-list');
              answersEl.innerHTML = '';
              j.answers.forEach(a => {
                const aEl = document.createElement('div');
                  aEl.className = 'answer-item';
                  aEl.innerHTML = `<p>${escapeHtml(a.content)}</p><div class="answer-meta">Votos: <span class="vote-count" data-answer-id="${a.id}">${a.votes}</span>
                    <button class="vote-btn" data-id="${a.id}" data-value="1">+1</button>
                    <button class="vote-btn" data-id="${a.id}" data-value="-1">-1</button></div>`;
                answersEl.appendChild(aEl);
              });
            }
        } catch (err) {
            console.error('Error creating answer:', err);
            if (err.message.includes('iniciar sesión')) {
                window.location.href = 'index.php?page=login';
            } else {
                showNotification(err.message || 'Error al publicar la respuesta', 'error');
            }
        }
    });
  }

  // delegación para botones de voto - ¡MEJORADO con manejo de login!
  document.body.addEventListener('click', async (e) => {
    const btn = e.target.closest('.vote-btn');
    if (!btn) return;
    
    const id = btn.dataset.id;
    const value = parseInt(btn.dataset.value, 10);
    
    if (!id || ![1, -1].includes(value)) {
      console.error('Invalid vote parameters', {id, value});
      return;
    }

    // Deshabilitar temporalmente para evitar votos múltiples
    const originalText = btn.textContent;
    btn.disabled = true;
    btn.textContent = 'Votando...';

    try {
      const res = await fetch(api + '?action=vote', {
        method: 'POST',
        headers: {'Content-Type':'application/json'},
        body: JSON.stringify({answer_id: id, value})
      });

      // Si es 401 Unauthorized, redirigir a login
      if (res.status === 401) {
        window.location.href = 'index.php?page=login';
        return;
      }

      if (!res.ok) {
        const errorData = await res.json().catch(() => null);
        throw new Error(errorData?.error || `Error del servidor: ${res.status}`);
      }

      const j = await res.json();
      if (!j.ok) throw new Error(j.error || 'Error al procesar voto');

      // actualizar todos los contadores visibles para esta respuesta
      document.querySelectorAll(`.vote-count[data-answer-id="${id}"]`).forEach(s => {
        s.textContent = j.votes;
      });

      // si existe un contador genérico dentro de la respuesta (sin data), actualizarlo también
      const parent = btn.closest('.answer-item');
      if (parent) {
        const span = parent.querySelector('.vote-count');
        if (span && !span.hasAttribute('data-answer-id')) span.textContent = j.votes;
      }

      showNotification(`Voto ${value > 0 ? 'positivo' : 'negativo'} registrado`, 'success');
    } catch (err) {
      console.error('Error voting:', err);
      if (err.message.includes('iniciar sesión')) {
        window.location.href = 'index.php?page=login';
      } else {
        showNotification(err.message || 'Error al enviar el voto', 'error');
        // Revertir estado del botón
        btn.textContent = originalText;
      }
    } finally {
      btn.disabled = false;
    }
  });

  // filtro / orden
  const orderSel = document.getElementById('order-select');
  if (orderSel) {
    orderSel.addEventListener('change', () => {
      loadQuestions(orderSel.value);
    });
  }

  // inicializaciones según página
  const qContainer = document.getElementById('questions-container');
  if (qContainer) loadQuestions();

  const questionDetailId = document.querySelector('input[name="page-question-id"]');
  if (questionDetailId) loadQuestionDetail(questionDetailId.value);

  // Sistema de notificaciones
  function showNotification(message, type = 'error') {
    // Eliminar notificaciones anteriores
    const existing = document.querySelector('.notification');
    if (existing) existing.remove();

    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
      <div class="notification-content">
        ${message}
        <button class="notification-close">×</button>
      </div>
    `;
    
    document.body.appendChild(notification);
    
    // Mostrar animación
    setTimeout(() => {
      notification.classList.add('show');
    }, 10);
    
    // Cerrar con botón
    notification.querySelector('.notification-close').addEventListener('click', () => {
      closeNotification(notification);
    });
    
    // Auto-cerrar después de 3 segundos
    setTimeout(() => {
      closeNotification(notification);
    }, 3000);
  }

  function closeNotification(notification) {
    notification.classList.remove('show');
    setTimeout(() => {
      if (notification.parentNode) {
        notification.parentNode.removeChild(notification);
      }
    }, 300);
  }

  // Exponer función globalmente para otros scripts
  window.showNotification = showNotification;
});