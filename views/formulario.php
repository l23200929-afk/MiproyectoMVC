<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contacto - Registro</title>
    <!-- Criterio 6: Enlace a CSS externo -->
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="container">
        <h2>Enviar Mensaje</h2>

        <!-- Criterio 5: Mostrar mensaje de error si existe -->
        <?php if (isset($error) && $error): ?>
            <div class="error-box">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form action="index.php" method="POST">
            <div class="form-group">
                <label for="telefono">Teléfono:</label>
                <!-- Criterio 2: Campo teléfono agregado -->
                <input type="text" id="telefono" name="telefono" required placeholder="Ej: 5512345678">
            </div>

            <div class="form-group">
                <label for="mensaje">Mensaje:</label>
                <textarea id="mensaje" name="mensaje" required placeholder="Mínimo 10 caracteres..."></textarea>
            </div>

            <button type="submit" class="btn-submit">Enviar Datos</button>
        </form>
    </div>
</body>
</html>