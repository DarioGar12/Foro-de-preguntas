<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Foro de preguntas y respuestas - Comunidad de ayuda mutua">
    <title>Foro QA - Comunidad de Conocimiento</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="icon" href="assets/images/favicon.ico" type="image/x-icon">
    <script src="assets/js/ajax.js" defer></script>
    <script src="assets/js/main.js" defer></script>
</head>
<body>
    <header>
        <h1>Foro de Preguntas y Respuestas</h1>
        <nav>
            <div class="nav-links">
                <?php if (isLoggedIn()): ?>
                    <?php 
                    // Determinar si estamos en la página de inicio para mostrar el formulario allí
                    $currentPage = $_GET['page'] ?? 'home';
                    $isHomePage = ($currentPage === 'home');
                    ?>
                    
                    <?php if (!$isHomePage): ?>
                        <a href="index.php?page=home">
                            <i>🏠</i> Inicio
                        </a>
                    <?php endif; ?>
                    
                    <a href="index.php?page=questions">
                        <i>📚</i> Todas las Preguntas
                    </a>
                    
                    <a href="index.php?page=questions&order=popular">
                        <i>⭐</i> Más Populares
                    </a>
                    
                    <?php if ($isHomePage): ?>
                        <a href="index.php?page=questions">
                            <i>🔍</i> Ver Todas
                        </a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="index.php?page=home">
                        <i>🏠</i> Inicio
                    </a>
                    <a href="index.php?page=questions">
                        <i>📚</i> Preguntas
                    </a>
                <?php endif; ?>
            </div>
            
            <?php if (isLoggedIn()): ?>
                <?php 
                $user = getCurrentUser();
                $first_letter = $user ? strtoupper(substr($user['username'], 0, 1)) : 'U';
                ?>
                <div class="user-menu">
                    <a href="index.php?page=question_create" class="btn-primary nav-create-btn">
                        <i>+</i> Nueva Pregunta
                    </a>
                    <div class="user-dropdown">
                        <div class="user-avatar"><?= $first_letter ?></div>
                        <div class="user-dropdown-content">
                            <a href="index.php?page=profile" class="user-dropdown-item">
                                <i>👤</i> Mi Perfil
                            </a>
                            <a href="index.php?page=profile_update" class="user-dropdown-item">
                                <i>⚙️</i> Configuración
                            </a>
                            <a href="index.php?page=logout" class="user-dropdown-item logout">
                                <i>🚪</i> Cerrar Sesión
                            </a>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="auth-buttons">
                    <a href="index.php?page=login" class="login">
                        <i>🔑</i> Login
                    </a>
                    <a href="index.php?page=register" class="register">
                        <i>✨</i> Register
                    </a>
                </div>
            <?php endif; ?>
        </nav>
    </header>
    <main>