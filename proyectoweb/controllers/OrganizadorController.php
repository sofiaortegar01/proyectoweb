<?php
class OrganizadorController {

    // 1. Dashboard: Muestra los eventos creados por ESTE organizador
    public function index() {
        global $pdo;
        
        // Seguridad: Solo organizadores
        if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'organizador') {
            header("Location: index.php?vista=login");
            exit();
        }

        $id_organizador = $_SESSION['id_usuario'];

        // Obtener eventos
        $stmt = $pdo->prepare("SELECT * FROM eventos WHERE id_organizador = ? ORDER BY fecha DESC");
        $stmt->execute([$id_organizador]);
        $misEventos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Obtener notificaciones no leídas
        $stmtNotif = $pdo->prepare("SELECT * FROM notificaciones WHERE id_usuario = ? AND leido = 0 ORDER BY fecha DESC");
        $stmtNotif->execute([$id_organizador]);
        $notificaciones = $stmtNotif->fetchAll(PDO::FETCH_ASSOC);

        // Cargar vista
        require_once "views/organizador/dashboard.php"; 
    }

    // 2. Crear Evento (Guardar en BD)
    public function guardar_evento() {
        global $pdo;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titulo = $_POST['titulo'];
            $descripcion = $_POST['descripcion'];
            $fecha = $_POST['fecha'];
            $ubicacion = $_POST['ubicacion'];
            $cupo = $_POST['cupo'];
            $id_organizador = $_SESSION['id_usuario'];

            // Insertar
            $sql = "INSERT INTO eventos (titulo, descripcion, fecha, ubicacion, cupo, id_organizador) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            
            if ($stmt->execute([$titulo, $descripcion, $fecha, $ubicacion, $cupo, $id_organizador])) {
                header("Location: index.php?vista=organizador_dashboard&mensaje=creado");
            } else {
                header("Location: index.php?vista=organizador_dashboard&error=db");
            }
        }
    }

    // 3. RF-012: Ver listado de asistentes de un evento específico
    public function ver_asistentes() {
        global $pdo;

        if (!isset($_GET['id_evento'])) {
            header("Location: index.php?vista=organizador_dashboard");
            exit();
        }

        $id_evento = $_GET['id_evento'];
        $id_organizador = $_SESSION['id_usuario'];

        // Seguridad: Verificar que el evento pertenezca al organizador que intenta verlo
        $check = $pdo->prepare("SELECT titulo FROM eventos WHERE id_evento = ? AND id_organizador = ?");
        $check->execute([$id_evento, $id_organizador]);
        $evento = $check->fetch(PDO::FETCH_ASSOC);

        if (!$evento) {
            // Si no encuentra evento, es que no es suyo o no existe
            die("Acceso denegado: No eres el dueño de este evento.");
        }

        // Obtener los alumnos inscritos (JOIN con usuarios)
        $sql = "SELECT u.nombre, u.email, i.fecha_registro 
                FROM inscripciones i 
                JOIN usuarios u ON i.id_usuario = u.id_usuario 
                WHERE i.id_evento = ?";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id_evento]);
        $asistentes = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require_once "views/organizador/asistentes.php";
    }

    // 4. Eliminar Evento
    public function eliminar_evento() {
        global $pdo;
        $id_evento = $_GET['id'];
        $id_organizador = $_SESSION['id_usuario'];

        // Solo eliminar si es dueño
        $stmt = $pdo->prepare("DELETE FROM eventos WHERE id_evento = ? AND id_organizador = ?");
        $stmt->execute([$id_evento, $id_organizador]);
        
        header("Location: index.php?vista=organizador_dashboard&mensaje=eliminado");
    }
}