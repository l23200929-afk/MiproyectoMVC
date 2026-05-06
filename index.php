<?php
// Configuración de zona horaria para que la fecha sea correcta
date_default_timezone_set('America/Mexico_City');

require_once 'controllers/MensajeController.php';

$app = new MensajeController();

// Determinar si es una carga inicial o un envío de formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $app->procesar();
} else {
    $app->mostrarFormulario();
}
?>