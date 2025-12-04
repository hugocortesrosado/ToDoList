<?php

require_once __DIR__ . '/../model/Task.php';
require_once __DIR__ . '/../config.php';

class TaskController {
    private $con;

    public function __construct() {
        $this->con = obtenerConexion();
    }

    public function listarTareas($userId) {
        $task = new Task($this->con);
        return $task->obtenerTodasLasTareasPorUsuario($userId);
    }

    public function obtenerTarea($taskId, $userId) {
        $task = new Task($this->con);
        return $task->obtenerTareaPorIdYUsuario($taskId, $userId);
    }

    public function crearTarea($title, $description, $userId) {
        $task = new Task($this->con);
        return $task->crearTarea($title, $description, $userId);
    }

    public function actualizarTarea($taskId, $title, $description, $userId) {
        $task = new Task($this->con);
        return $task->actualizarTarea($taskId, $title, $description, $userId);
    }

    public function eliminarTarea($taskId, $userId) {
        $task = new Task($this->con);
        return $task->eliminarTarea($taskId, $userId);
    }
}
?>