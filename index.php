<?php
session_start();

// Si el usuario no está logueado, muestra página de bienvenida con opciones
if (!isset($_SESSION['user_id'])) {
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Bienvenida - Gestor de Tareas</title>
        <link rel="stylesheet" href="css/styles.css">
    </head>
    <body>
        <div class="welcome-container">
            <h1>Gestor de Tareas</h1>
            <p>Organiza y gestiona tus tareas de forma sencilla y eficiente.</p>
            <div class="button-group">
                <a href="view/login.php" class="btn-login">Iniciar Sesión</a>
                <a href="view/register.php" class="btn-register">Registrarse</a>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Si el usuario está logueado, redirige a la lista de tareas
header('Location: view/task_list.php');
exit;

?>
