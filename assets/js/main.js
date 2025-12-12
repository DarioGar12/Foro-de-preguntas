// assets/js/main.js
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar todos los componentes
    initUserDropdown();
    initNotifications();
    initFormValidation();
    initTabNavigation();
    initAnswerForms();
    initQuestionForms();
    
    console.log('Main.js loaded successfully');
});

// 1. Menú desplegable de usuario
function initUserDropdown() {
    const dropdowns = document.querySelectorAll('.user-dropdown');
    
    dropdowns.forEach(dropdown => {
        const trigger = dropdown.querySelector('.user-avatar');
        const content = dropdown.querySelector('.user-dropdown-content');
        
        if (trigger && content) {
            // Mostrar/ocultar al hacer clic
            trigger.addEventListener('click', (e) => {
                e.stopPropagation();
                content.classList.toggle('show');
            });
            
            // Cerrar al hacer clic fuera
            document.addEventListener('click', (e) => {
                if (!dropdown.contains(e.target)) {
                    content.classList.remove('show');
                }
            });
            
            // Cerrar al presionar ESC
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    content.classList.remove('show');
                }
            });
        }
    });
}

// 2. Sistema de notificaciones
function initNotifications() {
    // Cerrar notificaciones con botón
    document.addEventListener('click', (e) => {
        if (e.target.closest('.notification-close')) {
            const notification = e.target.closest('.notification');
            if (notification) {
                closeNotification(notification);
            }
        }
    });

    // Auto-cerrar después de 5 segundos
    document.querySelectorAll('.notification').forEach(notification => {
        notification.classList.add('show');
        setTimeout(() => {
            closeNotification(notification);
        }, 5000);
    });

    // Función para cerrar notificación
    window.closeNotification = function(notification) {
        notification.classList.remove('show');
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 300);
    };
}

// 3. Validación de formularios
function initFormValidation() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        form.addEventListener('submit', (e) => {
            let isValid = true;
            const inputs = form.querySelectorAll('input[required], textarea[required]');
            
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    isValid = false;
                    input.classList.add('error');
                    showFieldError(input, 'Este campo es requerido');
                } else {
                    input.classList.remove('error');
                    hideFieldError(input);
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                showNotification('Por favor, completa todos los campos requeridos', 'error');
            }
        });

        // Validación en tiempo real
        form.querySelectorAll('input, textarea').forEach(input => {
            input.addEventListener('blur', () => {
                if (input.hasAttribute('required') && !input.value.trim()) {
                    input.classList.add('error');
                    showFieldError(input, 'Este campo es requerido');
                } else {
                    input.classList.remove('error');
                    hideFieldError(input);
                }
            });

            input.addEventListener('input', () => {
                if (input.classList.contains('error') && input.value.trim()) {
                    input.classList.remove('error');
                    hideFieldError(input);
                }
            });
        });
    });
}

function showFieldError(input, message) {
    let errorElement = input.nextElementSibling;
    if (!errorElement || !errorElement.classList.contains('field-error')) {
        errorElement = document.createElement('div');
        errorElement.className = 'field-error';
        input.parentNode.insertBefore(errorElement, input.nextSibling);
    }
    errorElement.textContent = message;
    errorElement.style.color = '#ef4444';
    errorElement.style.fontSize = '13px';
    errorElement.style.marginTop = '4px';
}

function hideFieldError(input) {
    const errorElement = input.nextElementSibling;
    if (errorElement && errorElement.classList.contains('field-error')) {
        errorElement.remove();
    }
}

// 4. Navegación por tabs
function initTabNavigation() {
    const tabButtons = document.querySelectorAll('.tab-btn');
    
    tabButtons.forEach(button => {
        button.addEventListener('click', () => {
            // Quitar clase active de todos los botones
            tabButtons.forEach(btn => btn.classList.remove('active'));
            // Quitar clase active de todos los contenidos
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            
            // Añadir clase active al botón clickeado
            button.classList.add('active');
            
            // Mostrar el contenido correspondiente
            const tabId = button.getAttribute('data-tab');
            const content = document.getElementById(`${tabId}-tab`);
            if (content) {
                content.classList.add('active');
            }
        });
    });
}

// 5. Formularios de respuestas
function initAnswerForms() {
    // Delegación de eventos para formularios dinámicos
    document.body.addEventListener('submit', (e) => {
        const form = e.target.closest('.answer-form');
        if (form) {
            e.preventDefault();
            const content = form.querySelector('textarea[name="content"]').value.trim();
            const questionId = form.querySelector('input[name="question_id"]').value;
            
            if (!content) {
                showNotification('Escribe una respuesta antes de publicar', 'error');
                return;
            }
            
            // Aquí podrías hacer una llamada AJAX o simplemente enviar el formulario
            form.submit();
        }
    });
}

// 6. Formularios de preguntas
function initQuestionForms() {
    // Validación específica para formulario de pregunta
    const questionForm = document.querySelector('.question-form');
    if (questionForm) {
        questionForm.addEventListener('submit', (e) => {
            const title = questionForm.querySelector('input[name="title"]').value.trim();
            const content = questionForm.querySelector('textarea[name="content"]').value.trim();
            
            if (title.length < 10) {
                e.preventDefault();
                showNotification('El título debe tener al menos 10 caracteres', 'error');
                questionForm.querySelector('input[name="title"]').focus();
                return;
            }
            
            if (content.length < 20) {
                e.preventDefault();
                showNotification('El contenido debe tener al menos 20 caracteres', 'error');
                questionForm.querySelector('textarea[name="content"]').focus();
                return;
            }
        });
    }
}

// 7. Función global para mostrar notificaciones
window.showNotification = function(message, type = 'error') {
    // Eliminar notificaciones anteriores del mismo tipo
    const existing = document.querySelector(`.notification.${type}`);
    if (existing) {
        closeNotification(existing);
    }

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
    
    // Auto-cerrar después de 5 segundos
    setTimeout(() => {
        closeNotification(notification);
    }, 5000);
};

// 8. Cerrar dropdowns al hacer scroll
let lastScrollTop = 0;
window.addEventListener('scroll', () => {
    const currentScrollTop = window.pageYOffset || document.documentElement.scrollTop;
    if (Math.abs(currentScrollTop - lastScrollTop) > 10) {
        document.querySelectorAll('.user-dropdown-content').forEach(content => {
            content.classList.remove('show');
        });
        lastScrollTop = currentScrollTop;
    }
});

console.log('Main.js initialized successfully');