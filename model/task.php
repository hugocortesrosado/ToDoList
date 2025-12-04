<?php

class Task {
    private $con;
    private $ID;
    private $UserID;
    private $Titulo;
    private $Descripcion;

    public function __construct($con) {
        $this->con = $con;
    }

    // Getters
    public function getId() { return $this->ID; }
    public function getUserId() { return $this->UserID; }
    public function getTitulo() { return $this->Titulo; }
    public function getDescripcion() { return $this->Descripcion; }

    // Obtener todas las tareas del usuario
    public function obtenerTodasLasTareasPorUsuario($userId) {
        try {
            $sql = "SELECT ID, Titulo, Descripcion FROM Tasks WHERE UserID = ? ORDER BY ID DESC";
            $stmt = $this->con->prepare($sql);
            $stmt->execute([$userId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return ['error' => $e->getMessage()];
        }
    }

    // Obtener una tarea específica
    public function obtenerTareaPorIdYUsuario($taskId, $userId) {
        try {
            $sql = "SELECT ID, Titulo, Descripcion FROM Tasks WHERE ID = ? AND UserID = ?";
            $stmt = $this->con->prepare($sql);
            $stmt->execute([$taskId, $userId]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return ['error' => $e->getMessage()];
        }
    }

    // Crear tarea
    public function crearTarea($title, $description, $userId) {
        try {
            $sql = "INSERT INTO Tasks (UserID, Titulo, Descripcion) VALUES (?, ?, ?)";
            $stmt = $this->con->prepare($sql);
            return $stmt->execute([$userId, $title, $description]);
        } catch (PDOException $e) {
            return false;
        }
    }

    // Actualizar tarea
    public function actualizarTarea($taskId, $title, $description, $userId) {
        try {
            $sql = "UPDATE Tasks SET Titulo = ?, Descripcion = ? WHERE ID = ? AND UserID = ?";
            $stmt = $this->con->prepare($sql);
            return $stmt->execute([$title, $description, $taskId, $userId]);
        } catch (PDOException $e) {
            return false;
        }
    }

    // Eliminar tarea
    public function eliminarTarea($taskId, $userId) {
        try {
            $sql = "DELETE FROM Tasks WHERE ID = ? AND UserID = ?";
            $stmt = $this->con->prepare($sql);
            return $stmt->execute([$taskId, $userId]);
        } catch (PDOException $e) {
            return false;
        }
    }
}
?>
?>