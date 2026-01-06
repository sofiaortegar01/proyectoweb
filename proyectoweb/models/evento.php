<?php
class Evento {
    private $db;

    // Recibimos la instancia de $pdo desde el controlador
    public function __construct($conexion) {
        $this->db = $conexion;
    }

    public function obtenerEventosHome() {
        // SQL adaptado a tus tablas y columnas reales
        $sql = "SELECT 
                    e.id_evento as id, 
                    e.titulo, 
                    e.descripcion, 
                    e.fecha, 
                    e.hora, 
                    e.ubicacion as lugar, 
                    e.imagen_url,
                    c.nombre_categoria as categoria,
                    u.nombre as organizador
                FROM eventos e
                INNER JOIN categorias c ON e.id_categoria = c.id_categoria
                INNER JOIN usuarios u ON e.id_organizador = u.id_usuario
                WHERE e.estado = 'aprobado' 
                ORDER BY e.fecha ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        
        // Retorna todos los registros como un array asociativo
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener solo los eventos creados por ESTE organizador
    public function obtenerPorOrganizador($id_organizador) {
        $query = "SELECT * FROM eventos WHERE id_organizador = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id_organizador]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // RF-012: Ver asistentes de un evento específico
    public function obtenerAsistentes($id_evento) {
        // Hacemos JOIN para obtener los nombres de los alumnos
        $query = "SELECT u.nombre, u.email, i.fecha_registro 
                  FROM inscripciones i
                  JOIN usuarios u ON i.id_usuario = u.id
                  WHERE i.id_evento = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id_evento]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Crear Evento
    public function crear($datos) {
        $query = "INSERT INTO eventos (nombre, descripcion, fecha, cupo, id_organizador) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$datos['nombre'], $datos['descripcion'], $datos['fecha'], $datos['cupo'], $datos['id_organizador']]);
    }
    
    // Eliminar Evento (Solo si eres el dueño)
    public function eliminar($id_evento, $id_organizador) {
        $query = "DELETE FROM eventos WHERE id = ? AND id_organizador = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$id_evento, $id_organizador]);
    }
}
}