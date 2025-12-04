<?php
// Formulario reutilizable para crear/editar tareas

if (!isset($task)) {
	$task = null;
}

$isEdit = $task !== null;
$pageTitle = $isEdit ? 'Editar tarea' : 'Crear tarea';
$buttonText = $isEdit ? 'Actualizar tarea' : 'Crear tarea';
$titleValue = $isEdit ? htmlspecialchars($task['Titulo']) : htmlspecialchars($titulo ?? '');
$descValue = $isEdit ? htmlspecialchars($task['Descripcion']) : htmlspecialchars($descripcion ?? '');

?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo $pageTitle; ?></title>
	<link rel="stylesheet" href="../css/styles.css">
	<style>
		body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 20px; }
		.form-wrapper { max-width: 500px; width: 100%; }
	</style>
</head>
<body>
	<div class="form-wrapper">
		<div class="auth-container">
			<h2><?php echo $pageTitle; ?></h2>

			<?php if (!empty($error)): ?>
				<p class="error-message" style="text-align: center; margin-bottom: 20px;"><?php echo htmlspecialchars($error); ?></p>
			<?php endif; ?>

			<form method="post">
				<div class="form-group">
					<label for="titulo">Título</label>
					<input type="text" id="titulo" name="titulo" value="<?php echo $titleValue; ?>" required autofocus>
				</div>
				<div class="form-group">
					<label for="descripcion">Descripción</label>
					<textarea id="descripcion" name="descripcion"><?php echo $descValue; ?></textarea>
				</div>
				<div class="form-actions">
					<input type="submit" value="<?php echo $buttonText; ?>" class="btn-primary">
					<a href="task_list.php" class="btn-secondary" style="display: flex; align-items: center; justify-content: center; text-decoration: none;">Cancelar</a>
				</div>
			</form>
			<div class="auth-footer">
				<a href="task_list.php">← Volver a mis tareas</a>
			</div>
		</div>
	</div>

</body>
</html>

