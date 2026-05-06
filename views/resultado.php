<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado del Envío</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="container result-page">
        <h2 class="success-title">¡Datos Registrados!</h2>
        <div class="data-summary">
            <!-- Criterio 9: Mostrar datos en la vista de resultado -->
            <p><strong>Teléfono recibido:</strong> <?php echo htmlspecialchars($telefono); ?></p>
            <p><strong>Mensaje:</strong> <?php echo htmlspecialchars($mensaje); ?></p>
            <p><strong>Fecha y hora de registro:</strong> <?php echo $fechaEnvio; ?></p>
        </div>
        <a href="index.php" class="btn-back">Volver al formulario</a>
    </div>
</body>
</html>