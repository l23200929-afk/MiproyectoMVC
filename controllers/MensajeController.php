<?php
require_once 'models/MensajeModel.php';

class MensajeController {
    
    // Muestra el formulario inicial
    public function mostrarFormulario($error = null) {
        include 'views/formulario.php';
    }

    // Procesa el envío de datos
  public function procesar() {
    $telefono = $_POST['telefono'] ?? '';
    $mensaje = $_POST['mensaje'] ?? '';

    // VALIDACIÓN (Criterio 4)
    if (strlen(trim($mensaje)) < 10) {
        $error = "El mensaje debe tener mínimo 10 caracteres.";
        include 'views/formulario.php';
        return; // Detiene la ejecución aquí si hay error
    }

    // REGISTRO (Criterio 7 y 8)
    MensajeModel::guardar($telefono, $mensaje);
    
    // IMPORTANTE: Definir esta variable antes del include de resultado
    $fechaEnvio = date('d/m/Y H:i:s'); 

    // Criterio 9: Mostrar datos en la vista de resultado
    include 'views/resultado.php'; 
}
}
?>