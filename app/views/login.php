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
    <h2>Iniciar Sesión</h2>
    <!-- ✅ CORRECTO: action="index.php?page=authenticate" -->
    <form method="POST" action="index.php?page=authenticate">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required 
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <button type="submit" class="btn-primary">Iniciar Sesión</button>
        </div>
    </form>
    <p class="auth-link">
        ¿No tienes cuenta? <a href="index.php?page=register">Regístrate aquí</a>
    </p>
</div>
