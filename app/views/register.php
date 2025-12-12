<?php if (isset($_SESSION['error'])): ?>
    <div class="notification error show">
        <div class="notification-content">
            <?= htmlspecialchars($_SESSION['error']) ?>
            <button class="notification-close">×</button>
        </div>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<div class="auth-container">
    <h2>Crear Cuenta</h2>
    <form method="POST" action="index.php?page=create_account">
        <div class="form-group">
            <label for="username">Nombre de Usuario</label>
            <input type="text" id="username" name="username" required 
                   value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
            <small class="form-text">Mínimo 3 caracteres</small>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required 
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required>
            <small class="form-text">Mínimo 6 caracteres</small>
        </div>
        <div class="form-group">
            <label for="confirm_password">Confirmar Contraseña</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
        </div>
        <div class="form-group">
            <button type="submit" class="btn-primary">Crear Cuenta</button>
        </div>
    </form>
    <p class="auth-link">
        ¿Ya tienes cuenta? <a href="index.php?page=login">Inicia sesión aquí</a>
    </p>
</div>
