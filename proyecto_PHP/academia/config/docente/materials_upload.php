<?php
require_once __DIR__ . '/../middleware/session.php';
require_once __DIR__ . '/../middleware/authorize.php';
require_once __DIR__ . '/../lib/permissions.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/security.php';

requireLogin();
$user = $_SESSION['user'];
$pdo  = getPDOByRole($user['role_name']);
requirePermission($pdo, $user['role_id'], P_UPLOAD_MATERIALS);

$msg = '';
$courses = $pdo->prepare("SELECT c.id, c.code, c.name
                          FROM teacher_courses tc
                          JOIN courses c ON c.id = tc.course_id
                          WHERE tc.teacher_id=:tid");
$courses->execute([':tid'=>$user['id']]);
$courses = $courses->fetchAll();

if($_SERVER['REQUEST_METHOD']==='POST'){
  $courseId = (int)$_POST['course_id'];
  $title = trim($_POST['title'] ?? '');
  $url   = trim($_POST['url'] ?? '');
  if($courseId && $title && filter_var($url, FILTER_VALIDATE_URL)){
    $st = $pdo->prepare("INSERT INTO materials (course_id, title, url, uploaded_by) VALUES (:c,:t,:u,:me)");
    $st->execute([':c'=>$courseId, ':t'=>$title, ':u'=>$url, ':me'=>$user['id']]);
    $msg = 'Material subido';
  } else { $msg = 'Datos inválidos'; }
}
?>
<!doctype html>
<html lang="es"><head><meta charset="utf-8"><title>Materiales</title></head>
<body>
  <h1>Subir material</h1>
  <?php if($msg): ?><p><?=sanitize($msg)?></p><?php endif; ?>
  <form method="post">
    <label>Curso:
      <select name="course_id" required>
        <?php foreach($courses as $c): ?>
          <option value="<?=$c['id']?>"><?=sanitize($c['code'].' - '.$c['name'])?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Título: <input name="title" required></label>
    <label>URL: <input name="url" type="url" required></label>
    <button type="submit">Subir</button>
  </form>
</body></html>
