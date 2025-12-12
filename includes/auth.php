<?php
// includes/auth.php

require_once __DIR__ . '/session.php';

function isLoggedIn() {
    return session()->has('user_id') && !empty(session()->get('user_id'));
}

function getCurrentUserId() {
    return session()->get('user_id', 0);
}

function getCurrentUser() {
    $user_id = getCurrentUserId();
    if (!$user_id) return null;
    
    require_once __DIR__ . '/../app/models/User.php';
    return \User::findById($user_id);
}

function login($user_id) {
    session()->set('user_id', $user_id);
    session()->set('last_activity', time());
    session()->set('user_agent', $_SERVER['HTTP_USER_AGENT'] ?? '');
    
    // Regenerar ID de sesión para seguridad
    session()->regenerateId();
}

function logout() {
    session()->destroy();
}

function requireLogin($redirect_after_login = null) {
    if (!isLoggedIn()) {
        $currentUrl = $_SERVER['REQUEST_URI'] ?? '/';
        
        if ($redirect_after_login) {
            session()->set('redirect_after_login', $redirect_after_login);
        } elseif (!session()->has('redirect_after_login')) {
            session()->set('redirect_after_login', $currentUrl);
        }
        
        header('Location: index.php?page=login');
        exit;
    }
}

function requireAdmin() {
    requireLogin();
    $user = getCurrentUser();
    if (!$user || !isset($user['is_admin']) || !$user['is_admin']) {
        session()->flash('error', 'No tienes permisos de administrador');
        header('Location: index.php?page=home');
        exit;
    }
}

// Verificar sesión automáticamente en cada carga
if (session()->has('user_id') && !isset($_SESSION['fingerprint'])) {
    // Sesión antigua sin fingerprint - forzar logout para seguridad
    logout();
}