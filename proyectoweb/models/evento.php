<?php
class Evento {
    private $db;

    public function __construct($conexion) {
        $this->db = $conexion;
    }

    public function obtenerEventosHome() {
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
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerEventoPorId($id) {
    // Hacemos JOINs para obtener el nombre de la categoría y del organizador
    // Usamos alias (AS) para que coincidan con lo que tu vista espera
    $sql = "SELECT 
                e.id_evento as id,
                e.titulo,
                e.descripcion,
                e.fecha,
                e.hora,
                e.ubicacion as lugar, 
                e.imagen_url,
                c.nombre_categoria as categoria, -- Obtenemos el nombre, no el ID
                u.nombre as organiza -- Obtenemos el nombre del usuario
            FROM eventos e
            LEFT JOIN categorias c ON e.id_categoria = c.id_categoria
            LEFT JOIN usuarios u ON e.id_organizador = u.id_usuario
            WHERE e.id_evento = :id";
    
    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(':id', $id);
    $stmt->execute();
    
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

    public function obtenerPorOrganizador($id_organizador) {
        $query = "SELECT * FROM eventos WHERE id_organizador = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id_organizador]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerAsistentes($id_evento) {
        // OJO: Verifica si en tu tabla usuarios la llave es 'id' o 'id_usuario'
        // Basado en obtenerEventosHome, parece que es 'id_usuario'. 
        // Si falla, cambia u.id por u.id_usuario abajo:
        $query = "SELECT u.nombre, u.email, i.fecha_registro 
                  FROM inscripciones i
                  JOIN usuarios u ON i.id_usuario = u.id_usuario 
                  WHERE i.id_evento = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id_evento]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // --- POSIBLE ERROR DETECTADO ---
    public function crear($datos) {
        // En obtenerEventosHome llamas a la columna 'titulo', pero aquí intentas insertar en 'nombre'.
        // He cambiado 'nombre' por 'titulo' para ser consistente.
        $query = "INSERT INTO eventos (titulo, descripcion, fecha, cupo, id_organizador) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($query);
        // Asegúrate que en $datos venga como 'titulo'
        return $stmt->execute([$datos['titulo'], $datos['descripcion'], $datos['fecha'], $datos['cupo'], $datos['id_organizador']]);
    }
    
    // --- CORRECCIÓN SECUNDARIA ---
    public function eliminar($id_evento, $id_organizador) {
        // Aquí también tenías 'WHERE id', lo cambié por 'id_evento'
        $query = "DELETE FROM eventos WHERE id_evento = ? AND id_organizador = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$id_evento, $id_organizador]);
    }
}