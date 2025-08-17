<?php
require_once __DIR__ . '/../middleware/session.php';
require_once __DIR__ . '/../middleware/authorize.php';
require_once __DIR__ . '/../lib/permissions.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/security.php';

requireLogin();
$user = $_SESSION['user'];
$pdo  = getPDOByRole($user['role_name']);
requirePermission($pdo, $user['role_id'], P_RECORD_GRADES);

$msg = '';
// Listado de cursos del docente
$sqlCourses = "SELECT c.id, c.code, c.name
               FROM teacher_courses tc
               JOIN courses c ON c.id = tc.course_id
               WHERE tc.teacher_id = :tid";
$st = $pdo->prepare($sqlCourses);
$st->execute([':tid' => $user['id']]);
$courses = $st->fetchAll();

if ($_SERVER['REQUEST_METHOD']==='POST') {
  $courseId = (int)$_POST['course_id'];
  $studentId= (int)$_POST['student_id'];
  $partial  = trim($_POST['partial'] ?? 'Parcial 1');
  $grade    = (float)$_POST['grade'];

  // Verificar que el curso le pertenece al docente
  $ok = false;
  foreach($courses as $c){ if((int)$c['id']===$courseId){ $ok=true; break; } }
  if(!$ok){ http_response_code(403); exit('Curso no asignado a usted.'); }

  // Encontrar la matrícula
  $st = $pdo->prepare("SELECT e.id FROM enrollments e WHERE e.student_id=:sid AND e.course_id=:cid");
  $st->execute([':sid'=>$studentId, ':cid'=>$courseId]);
  $enr = $st->fetch();
  if(!$enr){ $msg = 'El estudiante no está matriculado en este curso.'; }
  else {
    // Insertar/actualizar nota
    $st = $pdo->prepare("INSERT INTO grades (enrollment_id, partial, grade, updated_by)
                         VALUES (:eid, :p, :g, :uid)");
    $st->execute([':eid'=>$enr['id'], ':p'=>$partial, ':g'=>$grade, ':uid'=>$user['id']]);
    $msg = 'Nota registrada';
  }
}

// Listado simple de estudiantes del curso elegido
$students = [];
$selectedCourse = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;
if ($selectedCourse) {
  $st = $pdo->prepare("SELECT u.id, u.name
                       FROM enrollments e
                       JOIN users u ON u.id = e.student_id
                       WHERE e.course_id = :cid");
  $st->execute([':cid'=>$selectedCourse]);
  $students = $st->fetchAll();
}
?>
<!doctype html>
<html lang="es"><head><meta charset="utf-8"><title>Registrar notas</title></head>
<body>
  <h1>Registrar notas</h1>
  <?php if($msg): ?><p><?=sanitize($msg)?></p><?php endif; ?>

  <form method="get">
    <label>Curso:
      <select name="course_id" onchange="this.form.submit()">
        <option value="">-- Seleccione --</option>
        <?php foreach($courses as $c): ?>
          <option value="<?=$c['id']?>" <?=$selectedCourse===$c['id']?'selected':''?>>
            <?=sanitize($c['code'].' - '.$c['name'])?>
          </option>
        <?php endforeach; ?>
      </select>
    </label>
  </form>

  <?php if($selectedCourse): ?>
  <form method="post">
    <input type="hidden" name="course_id" value="<?=$selectedCourse?>">
    <label>Estudiante:
      <select name="student_id" required>
        <?php foreach($students as $s): ?>
          <option value="<?=$s['id']?>"><?=sanitize($s['name'])?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Parcial: <input name="partial" value="Parcial 1"></label>
    <label>Nota: <input name="grade" type="number" min="0" max="10" step="0.01" required></label>
    <button type="submit">Guardar</button>
  </form>
  <?php endif; ?>
</body></html>
