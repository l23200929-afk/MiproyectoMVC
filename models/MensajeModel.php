<?php
class MensajeModel {
    /**
     * Guarda los datos del formulario en un archivo de texto plano.
     * Criterio 7 y 8: Guarda en .txt y registra fecha/hora.
     */
    public static function guardar($telefono, $mensaje) {
        $fechaHora = date('Y-m-d H:i:s');
        // Formato de la línea: Fecha | Teléfono | Mensaje
        $contenido = "Registro: $fechaHora | Tel: $telefono | Mensaje: $mensaje" . PHP_EOL;
        
        // Escribe en el archivo. Si no existe, lo crea. FILE_APPEND evita sobreescribir.
        return file_put_contents('mensajes.txt', $contenido, FILE_APPEND);
    }
}
?>