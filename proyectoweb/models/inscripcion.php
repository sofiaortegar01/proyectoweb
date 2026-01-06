<?php
class Inscripcion {
    private $db;

    // Recibimos la instancia de $pdo desde el controlador
    public function __construct($conexion) {
        $this->db = $conexion;
    }

    public function obtenerEventosPorUsuario($id_usuario) {
        // SQL adaptado a tus tablas y columnas reales
        $sql = "SELECT 
                    e.id_evento as id, 
                    e.titulo, 
                    e.descripcion, 
                    e.fecha, 
                    e.hora, 
                    e.ubicacion as lugar, 
                    e.imagen_url,
                    i.fecha_inscripcion
                FROM inscripciones i
                INNER JOIN eventos e ON i.id_evento = e.id_evento
                WHERE i.id_usuario = ? 
                ORDER BY i.fecha_inscripcion ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_usuario]);
        
        // Retorna todos los registros como un array asociativo
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}