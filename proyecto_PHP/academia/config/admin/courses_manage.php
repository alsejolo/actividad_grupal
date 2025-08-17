<?php
session_start();
require_once("../db.php"); // conexión a la BD

// Verificar que el usuario tenga rol administrador
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Crear curso
if (isset($_POST['add_course'])) {
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);

    $sql = "INSERT INTO cursos (nombre, descripcion) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $nombre, $descripcion);
    $stmt->execute();

    $_SESSION['msg'] = "Curso agregado con éxito.";
    header("Location: courses_manage.php");
    exit();
}

// Eliminar curso
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM cursos WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $_SESSION['msg'] = "Curso eliminado correctamente.";
    header("Location: courses_manage.php");
    exit();
}

// Listar cursos
$sql = "SELECT * FROM cursos ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Cursos</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
    <h1>Gestión de Cursos</h1>
    <?php if (isset($_SESSION['msg'])): ?>
        <p style="color: green;"><?php echo $_SESSION['msg']; unset($_SESSION['msg']); ?></p>
    <?php endif; ?>

    <!-- Formulario agregar curso -->
    <form method="POST">
        <label>Nombre del curso:</label><br>
        <input type="text" name="nombre" required><br>
        <label>Descripción:</label><br>
        <textarea name="descripcion" required></textarea><br>
        <button type="submit" name="add_course">Agregar Curso</button>
    </form>

    <h2>Lista de Cursos</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Acciones</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['nombre']); ?></td>
                <td><?php echo htmlspecialchars($row['descripcion']); ?></td>
                <td>
                    <a href="courses_manage.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('¿Seguro que quieres eliminar este curso?');">Eliminar</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
    <br>
    <a href="dashboard.php">⬅ Volver al panel de administrador</a>
</body>
</html>
