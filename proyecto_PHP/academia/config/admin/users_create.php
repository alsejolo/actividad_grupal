<?php
require_once __DIR__ . '/../middleware/session.php';
require_once __DIR__ . '/../middleware/authorize.php';
require_once __DIR__ . '/../lib/permissions.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/security.php';

requireLogin();
$user = $_SESSION['user'];
$pdo  = getPDOByRole($user['role_name']);
requirePermission($pdo, $user['role_id'], P_MANAGE_USERS);

$msg = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $name = trim($_POST['name'] ?? '');
  $email= trim($_POST['email'] ?? '');
  $pass = $_POST['password'] ?? '';
  $role = (int)($_POST['role_id'] ?? 0);

  if ($name && filter_var($email,FILTER_VALIDATE_EMAIL) && $pass && $role) {
    // Para crear: necesitamos conexión con privilegios para insertar usuarios => db_admin
    $adminPdo = getPDOByRole('Administrador');
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $st = $adminPdo->prepare("INSERT INTO users (name,email,password_hash,role_id) VALUES (:n,:e,:h,:r)");
    $st->execute([':n'=>$name,':e'=>$email,':h'=>$hash,':r'=>$role]);
    $msg = 'Usuario creado';
  } else {
    $msg = 'Datos inválidos';
  }
}

$roles = $pdo->query("SELECT id, name FROM roles ORDER BY id")->fetchAll();
?>
<!doctype html>
<html lang="es"><head><meta charset="utf-8"><title>Crear usuario</title></head>
<body>
  <h1>Crear usuario</h1>
  <?php if($msg): ?><p><?=sanitize($msg)?></p><?php endif; ?>
  <form method="post">
    <input name="name" placeholder="Nombre" required>
    <input name="email" type="email" placeholder="Email" required>
    <input name="password" type="password" placeholder="Contraseña" required>
    <select name="role_id" required>
      <option value="">-- Rol --</option>
      <?php foreach($roles as $r): ?>
        <option value="<?=$r['id']?>"><?=sanitize($r['name'])?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit">Crear</button>
  </form>
</body></html>
