<?php
// register.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/../config.php';
$con = obtenerConexion();

$nombre = $email = $contrasena = "";
$nombre_err = $email_err = $contrasena_err = "";

// Procesa el formulario cuando se envía
if($_SERVER["REQUEST_METHOD"] == "POST"){

    // 1. Validar Nombre (Cambiado de 'usuario' a 'nombre')
    if(empty(trim($_POST["nombre"]))){
        $nombre_err = "Por favor, ingrese un nombre.";
    } else {
        // Prepara una consulta para verificar si el nombre ya existe
        // Se usa la columna 'Nombre' de la tabla Users
        $sql = "SELECT ID FROM Users WHERE Nombre = ?"; 
        
        if($stmt = $con->prepare($sql)){
            $param_nombre = trim($_POST["nombre"]);
            
            if($stmt->execute([$param_nombre])){
                // fetchColumn() devuelve el valor de la primera columna o false si no hay.
                if($stmt->fetchColumn()){
                    $nombre_err = "Este nombre de usuario ya está en uso.";
                } else{
                    $nombre = trim($_POST["nombre"]);
                }
            } else{
                echo "Algo salió mal. Por favor, inténtelo de nuevo más tarde.";
            }
            $stmt = null;
        }
    }

    // 2. Validar Email (Añadimos validación de unicidad, ya que el email es UNIQUE en la BBDD)
    if(empty(trim($_POST["email"]))){
        $email_err = "Por favor, ingrese un email.";
    } else {
        // Validación de unicidad para el email
        $sql_email = "SELECT ID FROM Users WHERE Email = ?";
        if($stmt_email = $con->prepare($sql_email)){
            $param_email_check = trim($_POST["email"]);
            if($stmt_email->execute([$param_email_check])){
                if($stmt_email->fetchColumn()){
                    $email_err = "Este email ya está registrado.";
                } else{
                    $email = trim($_POST["email"]);
                }
            }
            $stmt_email = null;
        }
    }
    
    // 3. Validar Contraseña
    if(empty(trim($_POST["contrasena"]))){
        $contrasena_err = "Por favor, ingrese una contraseña.";     
    } elseif(strlen(trim($_POST["contrasena"])) < 6){
        $contrasena_err = "La contraseña debe tener al menos 6 caracteres.";
    } else{
        $contrasena = trim($_POST["contrasena"]);
    }
    
    // 4. Comprobar errores e insertar en la base de datos
    if(empty($nombre_err) && empty($email_err) && empty($contrasena_err)){
        
        // Se usan las columnas 'Nombre', 'Email' y 'PasswordHash' de la tabla Users
        $sql = "INSERT INTO Users (Nombre, Email, PasswordHash) VALUES (?, ?, ?)";
         
        if($stmt = $con->prepare($sql)){
            // Asigna parámetros y hashea la contraseña
            $param_nombre = $nombre;
            $param_email = $email;
            $param_contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT); // Uso de hash seguro
            
            if($stmt->execute([$param_nombre, $param_email, $param_contrasena_hash])){
                // Éxito
                header("location: login.php"); // Redirige a la página de login
                exit();
            } else{
                echo "Algo salió mal. Por favor, inténtelo de nuevo más tarde.";
            }
            $stmt = null;
        }
    }
    
    // Cierra la conexión
    $con = null;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <div class="auth-container">
        <h2>Registro</h2>
        <p>Complete este formulario para crear una cuenta.</p>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group">
                <label for="nombre">Nombre de Usuario</label>
                <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($nombre); ?>" required>
                <?php if ($nombre_err): ?>
                    <span class="error-message"><?php echo htmlspecialchars($nombre_err); ?></span>
                <?php endif; ?>
            </div>    
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                <?php if ($email_err): ?>
                    <span class="error-message"><?php echo htmlspecialchars($email_err); ?></span>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="contrasena">Contraseña</label>
                <input type="password" id="contrasena" name="contrasena" required>
                <?php if ($contrasena_err): ?>
                    <span class="error-message"><?php echo htmlspecialchars($contrasena_err); ?></span>
                <?php endif; ?>
            </div>
            <div class="form-actions">
                <input type="submit" value="Registrarse" class="btn-primary">
                <input type="reset" value="Limpiar" class="btn-secondary">
            </div>
        </form>
        <div class="auth-footer">
            ¿Ya tienes una cuenta? <a href="login.php">Inicia sesión aquí</a>.
        </div>
    </div>
</body>
</html>