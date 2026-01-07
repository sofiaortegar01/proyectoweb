<?php
// 1. Incluimos la conexión y PHPMailer
// Asegúrate de que la ruta a conexion.php sea la correcta según tu estructura
require_once __DIR__ . '/../config/conexion.php'; 
// Carga manual (asegúrate que la carpeta se llame PHPMailer y esté junto a controllers)
require_once __DIR__ . '/../libs/PHPmailer/Exception.php';
require_once __DIR__ . '/../libs/PHPmailer/PHPMailer.php';
require_once __DIR__ . '/../libs/PHPmailer/SMTP.php';

// Si LO INSTALASTE MANUALMENTE (sin Composer), comenta la línea de arriba y descomenta estas:
// require_once __DIR__ . '/../PHPMailer/src/Exception.php';
// require_once __DIR__ . '/../PHPMailer/src/PHPMailer.php';
// require_once __DIR__ . '/../PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class RecordatorioController {

    public function enviarRecordatorios() {
        global $pdo;

        echo "<h1>Iniciando proceso de recordatorios...</h1>";

        // 2. Consulta Maestra
        // Busca:
        // - Eventos que son MAÑANA (CURDATE + 1 día)
        // - Que estén aprobados
        // - Que NO se les haya enviado correo aún (recordatorio_enviado = 0)
        // - Y IMPORTANTE: Que el usuario tenga activada la opción (recibir_notificaciones = 1)
        
        $sql = "SELECT 
                    i.id_inscripcion,
                    i.id_usuario,    
                    i.id_evento,
                    u.nombre, 
                    u.correo, 
                    e.titulo, 
                    e.fecha, 
                    e.hora, 
                    e.ubicacion
                FROM inscripciones i
                JOIN usuarios u ON i.id_usuario = u.id_usuario
                JOIN eventos e ON i.id_evento = e.id_evento
                WHERE e.fecha = CURDATE() + INTERVAL 1 DAY
                AND e.estado = 'aprobado'
                AND i.recordatorio_enviado = 0
                AND u.recibe_notificaciones = 1";

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            $pendientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $cantidad = count($pendientes);
            echo "<p>Se encontraron <strong>$cantidad</strong> usuarios para notificar.</p>";

            $enviados = 0;

            // 3. Recorremos cada inscripción encontrada
            foreach ($pendientes as $fila) {
                
                // Intentamos enviar el correo
                if ($this->enviarCorreo($fila)) {
                    
                    // 4. Si se envió bien, actualizamos la base de datos para no repetirlo
                    $update = $pdo->prepare("UPDATE inscripciones SET recordatorio_enviado = 1 WHERE id_inscripcion = ?");
                    $update->execute([$fila['id_inscripcion']]);
                    
                    echo "<div style='color: green;'>✔ Correo enviado a: {$fila['correo']}</div>";
                    $enviados++;
                } else {
                    echo "<div style='color: red;'>✘ Error enviando a: {$fila['correo']}</div>";
                }
            }

            echo "<h3>Resumen: Se enviaron $enviados correos exitosamente.</h3>";

        } catch (PDOException $e) {
            echo "Error en la base de datos: " . $e->getMessage();
        }
    }

    // Función privada auxiliar para configurar y enviar el mail
    private function enviarCorreo($datos) {
        $mail = new PHPMailer(true);
        try {
            // --- CONFIGURACIÓN DEL SERVIDOR SMTP (GMAIL) ---
            // Usa los mismos datos que en tu recuperación de contraseña
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com'; 
            $mail->SMTPAuth   = true;
            $mail->Username   = 'eventosescom49@gmail.com';      // <--- PON TU CORREO AQUÍ
            $mail->Password   = 'Syekq ecxm dxke oewf'; // <--- PON TU CONTRASEÑA DE APLICACIÓN AQUÍ
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            // --- REMITENTE ---
            $mail->setFrom('tucorreo@gmail.com', 'Eventos ESCOM');
            
            // --- DESTINATARIO ---
            $mail->addAddress($datos['correo'], $datos['nombre']);

            // --- CONTENIDO DEL CORREO ---
            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';
            $mail->Subject = '🔔 Recordatorio: Tu evento es mañana';

            // Damos formato a la fecha para que se vea bonita (ej. 15/10/2025)
            $fechaFormato = date('d/m/Y', strtotime($datos['fecha']));
            
            $cuerpo = "
            <div style='font-family: Arial, sans-serif; color: #333;'>
                <h1 style='color: #0056b3;'>¡Hola {$datos['nombre']}!</h1>
                <p>Te recordamos que te inscribiste al siguiente evento que se realizará mañana:</p>
                
                <div style='background-color: #f8f9fa; padding: 20px; border-left: 5px solid #0056b3; margin: 20px 0;'>
                    <h2 style='margin-top: 0;'>{$datos['titulo']}</h2>
                    <p><strong>📅 Fecha:</strong> $fechaFormato</p>
                    <p><strong>⏰ Hora:</strong> {$datos['hora']}</p>
                    <p><strong>📍 Ubicación:</strong> {$datos['ubicacion']}</p>
                </div>

                <p>Te esperamos. ¡No faltes!</p>
                <hr>
                <small style='color: #777;'>Si no deseas recibir estos correos, puedes desactivarlos en tu perfil.</small>
            </div>
            ";

            $mail->Body = $cuerpo;
            $mail->AltBody = "Hola {$datos['nombre']}, recuerda que mañana tienes el evento: {$datos['titulo']} a las {$datos['hora']}.";

            $mail->send();
            return true;

        } catch (Exception $e) {
            // Si falla PHPMailer, retornamos false
            return false;
        }
    }
}
?>