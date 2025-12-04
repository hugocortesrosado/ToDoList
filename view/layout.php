<?php
// layout.php - Plantilla HTML compartida
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Gestor de Tareas'; ?></title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <?php if (isset($content)): ?>
        <?php echo $content; ?>
    <?php endif; ?>
</body>
</html>
