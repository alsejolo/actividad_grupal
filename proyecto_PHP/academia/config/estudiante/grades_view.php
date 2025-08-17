<?php
require_once __DIR__ . '/../middleware/session.php';
require_once __DIR__ . '/../middleware/authorize.php';
require_once __DIR__ . '/../lib/permissions.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/security.php';

requireLogin();
$user = $_SESSION['user'];
$pdo  = getPDOByRole($user['role_name']);
requirePermission($pdo, $user['role_id'], P_VIEW_GRADES);

$sql = "SELECT c.code, c.name, g.partial, g.grade, g.updated_at
        FROM enrollments e
        JOIN courses c ON c.id = e.course_id
        LEFT JOIN grades g ON g.enrollment_id = e.id
        WHERE e.student_id = :sid
        ORDER BY c.code, g.updated_at DESC";
$st = $pdo->prepare($sql);
$st->execute([':sid'=>$user['id']]);
$rows = $st->fetchAll();
?>
<!doctype html>
<html lang="es"><head><meta charset="utf-8"><title>Mis calificaciones</title></head>
<body>
  <h1>Mis calificaciones</h1>
  <table border="1" cellpadding="6">
    <tr><th>Curso</th><th>Parcial</th><th>Nota</th><th>Actualizado</th></tr>
    <?php foreach($rows as $r): ?>
      <tr>
        <td><?=sanitize($r['code'].' - '.$r['name'])?></td>
        <td><?=sanitize($r['partial'] ?? '-')?></td>
        <td><?=sanitize($r['grade'] ?? '-')?></td>
        <td><?=sanitize($r['updated_at'] ?? '-')?></td>
      </tr>
    <?php endforeach; ?>
  </table>
</body></html>
