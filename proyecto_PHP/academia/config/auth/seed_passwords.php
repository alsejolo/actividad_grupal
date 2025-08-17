<?php
// auth/seed_passwords.php
require_once(__DIR__ . '/../db.php');


$pdo = getPDOByRole('Administrador'); // usa db_admin para actualizar

$users = [
  ['email' => 'admin@uni.test',     'pass' => 'Admin123!'],
  ['email' => 'docente@uni.test',   'pass' => 'Docente123!'],
  ['email' => 'estudiante@uni.test','pass' => 'Estu123!'],
];

foreach ($users as $u) {
    $hash = password_hash($u['pass'], PASSWORD_DEFAULT);
    $st = $pdo->prepare("UPDATE users SET password_hash=:h WHERE email=:e");
    $st->execute([':h'=>$hash, ':e'=>$u['email']]);
}

echo "Hecho. Usuarios:
admin@uni.test / Admin123!
docente@uni.test / Docente123!
estudiante@uni.test / Estu123!
";