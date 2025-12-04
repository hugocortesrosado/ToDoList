<?php

require_once __DIR__ . '/../model/User.php';
require_once __DIR__ . '/../config.php';

class UserController {
    private $con;

    public function __construct() {
        $this->con = obtenerConexion();
    }

    public function registrar($nombre, $email, $password, $passwordConfirm) {
        if ($password !== $passwordConfirm) {
            return ['success' => false, 'message' => 'Las contraseñas no coinciden.'];
        }

        if (strlen($password) < 6) {
            return ['success' => false, 'message' => 'La contraseña debe tener al menos 6 caracteres.'];
        }

        $user = new User($this->con);
        return $user->registrar($nombre, $email, $password);
    }

    public function autenticar($identificador, $password) {
        $user = new User($this->con);
        return $user->autenticar($identificador, $password);
    }
}
?>
