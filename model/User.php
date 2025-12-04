<?php

class User {
    private $con;
    private $ID;
    private $Nombre;
    private $Email;
    private $PasswordHash;

    public function __construct($con) {
        $this->con = $con;
    }

    // Getters
    public function getId() { return $this->ID; }
    public function getNombre() { return $this->Nombre; }
    public function getEmail() { return $this->Email; }

    // Registrar usuario
    public function registrar($nombre, $email, $password) {
        try {
            // Verificar si el nombre ya existe
            $sql = "SELECT ID FROM Users WHERE Nombre = ?";
            $stmt = $this->con->prepare($sql);
            $stmt->execute([$nombre]);
            if ($stmt->fetchColumn()) {
                return ['success' => false, 'message' => 'Este nombre de usuario ya está en uso.'];
            }

            // Verificar si el email ya existe
            $sql = "SELECT ID FROM Users WHERE Email = ?";
            $stmt = $this->con->prepare($sql);
            $stmt->execute([$email]);
            if ($stmt->fetchColumn()) {
                return ['success' => false, 'message' => 'Este email ya está registrado.'];
            }

            // Insertar usuario
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO Users (Nombre, Email, PasswordHash) VALUES (?, ?, ?)";
            $stmt = $this->con->prepare($sql);
            if ($stmt->execute([$nombre, $email, $passwordHash])) {
                return ['success' => true, 'message' => 'Usuario registrado correctamente.'];
            } else {
                return ['success' => false, 'message' => 'Error al registrar el usuario.'];
            }
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }

    // Autenticar usuario
    public function autenticar($identificador, $password) {
        try {
            $sql = "SELECT ID, Nombre, Email, PasswordHash FROM Users WHERE Email = ? OR Nombre = ? LIMIT 1";
            $stmt = $this->con->prepare($sql);
            $stmt->execute([$identificador, $identificador]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['PasswordHash'])) {
                $this->ID = $user['ID'];
                $this->Nombre = $user['Nombre'];
                $this->Email = $user['Email'];
                return ['success' => true, 'user_id' => $user['ID'], 'user_name' => $user['Nombre']];
            } else {
                return ['success' => false, 'message' => 'Credenciales incorrectas.'];
            }
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
}
?>
