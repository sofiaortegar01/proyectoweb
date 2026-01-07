<?php
// Ajusta estas rutas si es necesario, dependiendo de dónde llames al archivo.
// Usamos __DIR__ para que siempre busque desde la carpeta actual.
require_once __DIR__ . '/../libs/PHPMailer/Exception.php';
require_once __DIR__ . '/../libs/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/../libs/PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function enviarCorreo($destinatario, $asunto, $cuerpoHTML) {
    $mail = new PHPMailer(true);

    try {
        // --- CONFIGURACIÓN (La que ya probamos que funciona) ---
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'eventosescom49@gmail.com';
        $mail->Password   = 'yekq ecxm dxke oewf'; 
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // --- DATOS DEL CORREO ---
        $mail->setFrom('eventosescom49@gmail.com', 'Eventos ESCOM');
        $mail->addAddress($destinatario);

        $mail->isHTML(true);
        $mail->Subject = $asunto;
        $mail->Body    = $cuerpoHTML;
        
        // Para caracteres especiales (tildes, ñ)
        $mail->CharSet = 'UTF-8'; 

        $mail->send();
        return true; // Se envió bien
    } catch (Exception $e) {
        // Si falla, podrías guardar el error en un log: $mail->ErrorInfo
        return false; // Falló
    }
}
?>