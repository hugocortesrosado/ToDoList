<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Conexión a la base de datos (misma convención que en register.php)
require __DIR__ . '/../config.php';

// Obtener conexión PDO
$con = obtenerConexion();

$identificador = '';
$password = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identificador = trim($_POST['identificador'] ?? $_POST['username'] ?? $_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($identificador) || empty($password)) {
        $error = 'Rellena todos los campos.';
    } else {
        $sql = "SELECT ID, Nombre, Email, PasswordHash FROM Users WHERE Email = ? OR Nombre = ? LIMIT 1";

        if ($stmt = $con->prepare($sql)) {
            if ($stmt->execute([$identificador, $identificador])) {
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($user) {
                    if (password_verify($password, $user['PasswordHash'])) {
                        // Login correcto: establecer sesión y redirigir
                        $_SESSION['user_id'] = $user['ID'];
                        $_SESSION['user_name'] = $user['Nombre'];
                        header('Location: ../index.php');
                        exit;
                    } else {
                        $error = 'Contraseña incorrecta.';
                    }
                } else {
                    $error = 'Usuario no encontrado.';
                }
            } else {
                $error = 'Error en la base de datos.';
            }
            $stmt = null;
        } else {
            $error = 'Error preparando la consulta.';
        }
    }
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <div class="auth-container">
        <h2>Iniciar Sesión</h2>
        <?php if (!empty($error)): ?>
            <p class="error-message" style="text-align: center; margin-bottom: 20px;">⚠️ <?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
            <div class="form-group">
                <label for="identificador">Nombre de usuario o Email</label>
                <input type="text" id="identificador" name="identificador" value="<?php echo htmlspecialchars($identificador); ?>" required>
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-actions">
                <input type="submit" value="Iniciar sesión" class="btn-primary">
            </div>
        </form>
        <div class="auth-footer">
            ¿No tienes una cuenta? <a href="register.php">Regístrate aquí</a>.
        </div>
    </div>
</body>
</html>