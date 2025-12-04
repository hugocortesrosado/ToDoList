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
$error = '';
$task = null;
$isEdit = false;

if (!$taskId) {
    header('Location: task_list.php');
    exit;
}

$con = obtenerConexion();
$stmt = $con->prepare("SELECT * FROM Tasks WHERE ID = ? AND UserID = ?");
$stmt->execute([$taskId, $userId]);
$task = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$task) {
    header('Location: task_list.php');
    exit;
}

$isEdit = true;
$titulo = $task['Titulo'];
$descripcion = $task['Descripcion'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');

    if (empty($titulo)) {
        $error = 'El título es obligatorio.';
    } else {
        $controller = new TaskController();
        if ($controller->actualizarTarea($taskId, $titulo, $descripcion, $userId)) {
            header('Location: task_list.php');
            exit;
        } else {
            $error = 'Error al actualizar la tarea.';
        }
    }
}

include 'task_form.php';
?>
