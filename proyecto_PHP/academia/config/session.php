<?php
// Inicia la sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Verifica si el usuario ha iniciado sesión.
 * Si no, lo redirige al login.
 */
function requireLogin() {
    if (!isset($_SESSION['user'])) {
        header('Location: ../auth/login.php');
        exit();
    }
}
