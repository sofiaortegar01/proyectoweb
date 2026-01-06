<?php
class InscripcionController {

    public function inscribir() {
        global $pdo; // Usamos la conexión del index

        // 1. Verificar si hay sesión activa (Doble seguridad)
        if (!isset($_SESSION['id_usuario'])) {
            header("Location: index.php?vista=login");
            exit();
        }

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $id_usuario = $_SESSION['id_usuario'];
            $id_evento = $_POST['id_evento'] ?? null;

            if (!$id_evento) {
                // Si no enviaron ID, regresar al home
                header("Location: index.php?vista=home&error=evento_no_valido");
                exit();
            }

            // 2. Verificar si ya está inscrito
            $check = $pdo->prepare("SELECT id_inscripcion FROM inscripciones WHERE id_usuario = ? AND id_evento = ?");
            $check->execute([$id_usuario, $id_evento]);

            if ($check->rowCount() > 0) {
                // REDIRECCIÓN INTELIGENTE:
                // Lo mandamos de regreso a "Mis Inscripciones" con un mensaje de error
                header("Location: index.php?vista=mis_inscripciones&mensaje=ya_inscrito");
                exit();
            }

            // 3. Insertar inscripción
            $sql = "INSERT INTO inscripciones (id_usuario, id_evento) VALUES (?, ?)";
            $stmt = $pdo->prepare($sql);
            
            if ($stmt->execute([$id_usuario, $id_evento])) {
// 1. Obtener ID del organizador y nombre del evento
                $sqlOrg = "SELECT id_organizador, titulo FROM eventos WHERE id_evento = ?";
                $stmtOrg = $pdo->prepare($sqlOrg);
                $stmtOrg->execute([$id_evento]);
                $evento = $stmtOrg->fetch(PDO::FETCH_ASSOC);

                if ($evento) {
                    $id_organizador = $evento['id_organizador'];
                    $nombre_evento = $evento['titulo'];
                    
                    // 2. Crear el mensaje
                    $mensaje = "Un nuevo usuario se ha inscrito en tu evento: " . $nombre_evento;

                    // 3. Insertar en tabla notificaciones
                    // Asegúrate de crear esta tabla en tu BD (te dejo el SQL abajo)
                    $sqlNotif = "INSERT INTO notificaciones (id_usuario, mensaje, leido, fecha) VALUES (?, ?, 0, NOW())";
                    $stmtNotif = $pdo->prepare($sqlNotif);
                    $stmtNotif->execute([$id_organizador, $mensaje]);
                }


                // ¡Éxito! Lo mandamos a ver su lista actualizada
                header("Location: index.php?vista=mis_inscripciones&mensaje=exito");
                exit();
            } else {
                // Error de base de datos
                header("Location: index.php?vista=home&error=db");
                exit();
            }
        }
    }
}