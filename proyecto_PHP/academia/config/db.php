<?php
// config/db.php
function getPDOByRole(string $roleName): PDO {
    $map = [
        'Administrador' => ['user' => 'db_admin', 'pass' => 'Admin#2025!'],
        'Docente'       => ['user' => 'db_docente', 'pass' => 'Docente#2025!'],
        'Estudiante'    => ['user' => 'db_estudiante', 'pass' => 'Estudiante#2025!'],
    ];
    $dbUser = $map[$roleName]['user'] ?? 'db_estudiante';
    $dbPass = $map[$roleName]['pass'] ?? 'Estudiante#2025!';

    $dsn = 'mysql:host=127.0.0.1;dbname=academia;charset=utf8mb4';
    $pdo = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    return $pdo;
}