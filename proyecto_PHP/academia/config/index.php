<?php
require_once __DIR__ . '/middleware/session.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/security.php';

requireLogin();
$user = $_SESSION['user'];
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Panel</title>
</head>
<body>
  <h2>Bienvenido, <?=sanitize($user['name'])?> (<?=sanitize($user['role_name'])?>)</h2>
  <nav>
    <?php if ($user['role_name'] === 'Administrador'): ?>
      <a href="admin/users_create.php">Crear usuarios</a> |
      <a href="admin/courses_manage.php">Cursos y horarios</a>
    <?php endif; ?>

    <?php if ($user['role_name'] === 'Docente'): ?>
      <a href="docente/grades_save.php">Registrar notas</a> |
      <a href="docente/materials_upload.php">Subir materiales</a>
    <?php endif; ?>

    <?php if ($user['role_name'] === 'Estudiante'): ?>
      <a href="estudiante/grades_view.php">Ver calificaciones</a> |
      <a href="estudiante/schedule_view.php">Ver horarios</a>
    <?php endif; ?>

    | <a href="auth/logout.php">Salir</a>
  </nav>
</body>
</html>
