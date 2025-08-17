<?php
// middleware/authorize.php
require_once __DIR__ . '/../config/db.php';

function userHasPermission(PDO $pdo, int $roleId, string $permissionCode): bool {
    $sql = "SELECT 1
            FROM role_permissions rp
            JOIN permissions p ON p.id = rp.permission_id
            WHERE rp.role_id = :rid AND p.code = :code
            LIMIT 1";
    $st = $pdo->prepare($sql);
    $st->execute([':rid' => $roleId, ':code' => $permissionCode]);
    return (bool)$st->fetchColumn();
}

function requirePermission(PDO $pdo, int $roleId, string $permissionCode) {
    if (!userHasPermission($pdo, $roleId, $permissionCode)) {
        http_response_code(403);
        echo "Acceso denegado";
        exit;
    }
}