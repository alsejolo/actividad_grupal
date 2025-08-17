<?php
// config/security.php

session_start();

// Sanitiza entradas para evitar XSS
function sanitize($s) {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

// Conexión única a la base de datos
function getPDO() {
    $host = 'localhost';
    $db   = 'academia';
    $user = 'root';       // ← Cambia esto si usas otro usuario
    $pass = '12345';           // ← Agrega tu contraseña si aplica
    $port = 3306;         // ← Ajusta si usas otro puerto, como 3307

    $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4;port=$port";
    try {
        return new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
    } catch (PDOException $e) {
        die("Error de conexión: " . $e->getMessage());
    }
}

// Autenticación de usuario por email y contraseña
function authenticate($email, $password) {
    $pdo = getPDO();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role_id'] = $user['role_id'];
        $_SESSION['user_email'] = $user['email'];
        return true;
    }

    return false;
}

// Verifica si el usuario tiene el rol requerido
function checkRole($requiredRoleId) {
    return isset($_SESSION['role_id']) && $_SESSION['role_id'] == $requiredRoleId;
}

// Cierra sesión
function logout() {
    session_unset();
    session_destroy();
}
