<?php
// Necesitamos el modelo para consultar la BD
require_once 'models/Inscripcion.php';

class EstudianteController {
    
    // Aquí guardaremos los datos para que la vista los use
    public $inscripciones = [];

    public function mis_inscripciones() {
        global $pdo;

        // 1. Seguridad: Solo estudiantes
        if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 1) {
            header("Location: index.php?vista=login");
            exit;
        }

        // 2. Consultar el modelo
        $modelo = new Inscripcion($pdo);
        $this->inscripciones = $modelo->obtenerEventosPorUsuario($_SESSION['id_usuario']);

        // 3. Devolver la vista que queremos mostrar
        return 'views/estudiante/mis_inscripciones.php';
    }
}