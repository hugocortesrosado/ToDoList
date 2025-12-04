<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/../config.php';
require __DIR__ . '/../controller/TaskController.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user_id'];
$taskId = $_GET['id'] ?? null;

if (!$taskId) {
    header('Location: task_list.php');
    exit;
}

// Verificar que la tarea pertenece al usuario
$con = obtenerConexion();
$stmt = $con->prepare("SELECT * FROM Tasks WHERE ID = ? AND UserID = ?");
$stmt->execute([$taskId, $userId]);
$task = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$task) {
    header('Location: task_list.php');
    exit;
}

$controller = new TaskController();
$controller->eliminarTarea($taskId, $userId);

header('Location: task_list.php');
exit;
?>
