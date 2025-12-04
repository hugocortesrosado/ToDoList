<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Requiere la configuración y obtiene la conexión PDO
require __DIR__ . '/../config.php';
$con = obtenerConexion();

// Comprobar que el usuario está logueado
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user_id'];

// Obtener tareas del usuario
$stmt = $con->prepare("SELECT ID, Titulo, Descripcion FROM Tasks WHERE UserID = ? ORDER BY ID DESC");
$stmt->execute([$userId]);
$tareas = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Tareas</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body class="task-page">
    <div class="task-content">
        <h2> Mis Tareas</h2>
        
        <div class="task-container">
            <div class="top-actions">
                <a href="logout.php">Cerrar sesión</a>
            </div>

            <?php if (empty($tareas)): ?>
                <div class="no-tasks">
                    <p>No tienes tareas todavía.</p>
                    <a href="create_task.php">Crea una ahora →</a>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th style="width: 10%;">ID</th>
                            <th style="width: 25%;">Título</th>
                            <th style="width: 50%;">Descripción</th>
                            <th style="width: 15%;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tareas as $t): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($t['ID']); ?></td>
                                <td><strong><?php echo htmlspecialchars($t['Titulo']); ?></strong></td>
                                <td><?php echo htmlspecialchars($t['Descripcion']); ?></td>
                                <td class="actions">
                                    <a href="edit_task.php?id=<?php echo urlencode($t['ID']); ?>">✏️ Editar</a>
                                    <a href="delete_task.php?id=<?php echo urlencode($t['ID']); ?>" onclick="return confirm('¿Eliminar esta tarea?');">🗑️ Eliminar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>
