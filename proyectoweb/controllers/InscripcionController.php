<?php
// IMPORTANTE: Cargamos el ayudante de correo al inicio
// Usamos __DIR__ para salir de la carpeta 'controllers' y entrar a 'helpers'
require_once __DIR__ . '/../helpers/email_helper.php'; 

class InscripcionController {

    public function inscribir() {
        global $pdo; 

        if (!isset($_SESSION['id_usuario'])) {
            header("Location: index.php?vista=login");
            exit();
        }

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $id_usuario = $_SESSION['id_usuario'];
            $id_evento = $_POST['id_evento'] ?? null;

            if (!$id_evento) {
                header("Location: index.php?vista=home&error=evento_no_valido");
                exit();
            }

            // Verificar si ya está inscrito
            $check = $pdo->prepare("SELECT id_inscripcion FROM inscripciones WHERE id_usuario = ? AND id_evento = ?");
            $check->execute([$id_usuario, $id_evento]);

            if ($check->rowCount() > 0) {
                header("Location: index.php?vista=mis_inscripciones&mensaje=ya_inscrito");
                exit();
            }

            // Insertar inscripción
            $sql = "INSERT INTO inscripciones (id_usuario, id_evento) VALUES (?, ?)";
            $stmt = $pdo->prepare($sql);
            
            // AQUI COMIENZA LA MAGIA -----------------------------------------
            if ($stmt->execute([$id_usuario, $id_evento])) {

                // ... dentro del if ($stmt->execute(...)) {

    // 1. Obtener datos COMPLETOS
    // OJO: Corregí 'recibe_notificaciones' por 'recibir_notificaciones' (según lo que agregamos a la BD antes)
    $sqlDatos = "SELECT 
                    u.correo, 
                    u.nombre AS nombre_alumno,
                    u.recibir_notificaciones, 
                    e.titulo, 
                    e.fecha, 
                    e.hora, 
                    e.ubicacion,
                    e.id_organizador
                 FROM usuarios u
                 JOIN eventos e ON e.id_evento = ? 
                 WHERE u.id_usuario = ?";
     
    $stmtDatos = $pdo->prepare($sqlDatos);
    $stmtDatos->execute([$id_evento, $id_usuario]);
    $info = $stmtDatos->fetch(PDO::FETCH_ASSOC);

    if ($info) {
        // --- A. ENVIAR CORREO DE CONFIRMACIÓN AL ALUMNO ---
        // Verificamos si tiene activada la preferencia (1)
        if ($info['recibir_notificaciones'] == 1) {
            $asunto = "Registro Confirmado: " . $info['titulo'];
            
            $cuerpo = "
            <div style='font-family: Arial, sans-serif; color: #333;'>
                <h2 style='color: #0066cc;'>¡Estás dentro! 🦈</h2>
                <p>Hola <strong>{$info['nombre_alumno']}</strong>,</p>
                <p>Tu registro para el evento <strong>{$info['titulo']}</strong> ha sido exitoso.</p>
                <p><strong>📅 Fecha:</strong> ".date('d/m/Y', strtotime($info['fecha']))." a las {$info['hora']}</p>
                <p><strong>📍 Ubicación:</strong> {$info['ubicacion']}</p>
                <hr>
                <small>Sistema de Eventos ESCOM</small>
            </div>";

            // Usamos tu helper (asegúrate que email_helper.php esté funcionando)
            enviarCorreo($info['correo'], $asunto, $cuerpo);
        }

        // --- B. NOTIFICACIÓN INTERNA AL ALUMNO (NUEVO) ---
        // Esto hará que le salga la campanita al estudiante confirmando su inscripción
        $mensajeAlumno = "Te has inscrito correctamente al evento: " . $info['titulo'];
        $sqlNotifAlum = "INSERT INTO notificaciones (id_usuario, mensaje, tipo, leido, fecha_envio, id_evento) 
                         VALUES (?, ?, 'informativa', 0, NOW(), ?)";
        $pdo->prepare($sqlNotifAlum)->execute([$id_usuario, $mensajeAlumno, $id_evento]);


        // --- C. NOTIFICACIÓN INTERNA AL ORGANIZADOR ---
        // Le avisa al dueño del evento que alguien se inscribió
        $mensajeOrg = "El alumno {$info['nombre_alumno']} se ha inscrito a tu evento: {$info['titulo']}";
        $sqlNotifOrg = "INSERT INTO notificaciones (id_usuario, mensaje, tipo, leido, fecha_envio, id_evento) 
                        VALUES (?, ?, 'informativa', 0, NOW(), ?)";
        // Aquí el id_usuario es el del organizador
        $pdo->prepare($sqlNotifOrg)->execute([$info['id_organizador'], $mensajeOrg, $id_evento]);
    }

// ... continua la redirección header("Location: ...

                // Redirección final
                header("Location: index.php?vista=mis_inscripciones&mensaje=exito");
                exit();

            } else {
                header("Location: index.php?vista=home&error=db");
                exit();
            }
        }
    }
}
?>