<?php
require_once __DIR__ . '/../middleware/session.php';
require_once __DIR__ . '/../middleware/authorize.php';
require_once __DIR__ . '/../lib/permissions.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/security.php';

requireLogin();
$user = $_SESSION['user'];
$pdo  = getPDOByRole($user['role_name']);
requirePermission($pdo, $user['role_id'], P_VIEW_SCHEDULE);

$sql = "SELECT c.code, c.name, s.day_of_week, s.start_time, s.end_time
        FROM enrollments e
        JOIN courses c ON c.id = e.course_id
        JOIN schedules s ON s.course_id = c.id
        WHERE e.student_id = :sid
        ORDER BY FIELD(s.day_of_week,'Lun','Mar','Mie','Jue','Vie','Sab'), s.start_time";
$st = $pdo->prepare($sql);
$st->execute([':sid'=>$user['id']]);
$rows = $st->fetchAll();
?>
<!doctype html>
<html lang="es"><head><meta charset="utf-8"><title>Mis horarios</title></head>
<body>
  <h1>Mis horarios</h1>
  <table border="1" cellpadding="6">
    <tr><th>Curso</th><th>Día</th><th>Inicio</th><th>Fin</th></tr>
    <?php foreach($rows as $r): ?>
      <tr>
        <td><?=sanitize($r['code'].' - '.$r['name'])?></td>
        <td><?=sanitize($r['day_of_week'])?></td>
        <td><?=sanitize($r['start_time'])?></td>
        <td><?=sanitize($r['end_time'])?></td>
      </tr>
    <?php endforeach; ?>
  </table>
</body></html>
