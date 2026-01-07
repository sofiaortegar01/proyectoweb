<?php
// 1. Cargar las librerías
require 'libs/PHPMailer/Exception.php';
require 'libs/PHPMailer/PHPMailer.php';
require 'libs/PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// 2. Crear instancia
$mail = new PHPMailer(true);

try {
    // --- CONFIGURACIÓN GMAIL ---
    $mail->SMTPDebug = 2;                      // Debug activo para ver errores
    $mail->isSMTP();                           // Protocolo SMTP
    $mail->Host       = 'smtp.gmail.com';      // Host de Gmail
    $mail->SMTPAuth   = true;                  // Autenticación activada
    
    // TUS CREDENCIALES
    $mail->Username   = 'eventosescom49@gmail.com'; // Tu correo real
    $mail->Password   = 'yekq ecxm dxke oewf';      // Tu contraseña de aplicación (sin espacios extra)
    
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; 
    $mail->Port       = 587;

    // --- REMITENTE Y DESTINATARIO ---
    // Quien envía (debe ser el mismo correo de Username)
    $mail->setFrom('eventosescom49@gmail.com', 'Sistema Eventos ESCOM'); 
    
    // Quien recibe (te lo mandas a ti mismo para probar)
    $mail->addAddress('eventosescom49@gmail.com'); 

    // --- CONTENIDO DEL CORREO ---
    $mail->isHTML(true);
    $mail->Subject = 'Prueba Gmail Exitoso 🦈';
    $mail->Body    = '<h1>¡Hola!</h1><p>Si lees esto, tu configuración de Gmail ya funciona perfecto.</p>';

    $mail->send();
    echo '<h1>¡CORREO ENVIADO CON ÉXITO! ✅</h1>';

} catch (Exception $e) {
    echo "<h1>Error al enviar:</h1> <pre>{$mail->ErrorInfo}</pre>";
}
?>