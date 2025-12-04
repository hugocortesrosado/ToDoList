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
$titulo = '';
$descripcion = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');

    if (empty($titulo)) {
        $error = 'El título es obligatorio.';
    } else {
        $controller = new TaskController();
        if ($controller->crearTarea($titulo, $descripcion, $userId)) {
            header('Location: task_list.php');
            exit;
        } else {
            $error = 'Error al crear la tarea.';
        }
    }
}

$task = null;
include 'task_form.php';
?>
