<?php
class AdminModel {
    private $pdo;

    public function __construct() {
        // Asumiendo que usas la variable global $pdo de conexion.php
        global $pdo; 
        $this->pdo = $pdo;
    }

    // Obtener todos los usuarios con sus roles
    public function obtenerUsuarios() {
        $sql = "SELECT u.id_usuario, u.nombre, u.correo, r.nombre_rol, u.id_rol 
                FROM usuarios u 
                JOIN roles r ON u.id_rol = r.id_rol 
                ORDER BY u.id_usuario DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Cambiar rol
    public function actualizarRol($id_usuario, $id_nuevo_rol) {
        $sql = "UPDATE usuarios SET id_rol = :rol WHERE id_usuario = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':rol' => $id_nuevo_rol, ':id' => $id_usuario]);
    }
    
    // Aquí podrías agregar métodos para aprobar eventos en el futuro...

public function obtenerTodosLosEventos() {
        // Hacemos JOIN con usuarios para saber quién creó el evento
        $sql = "SELECT e.id_evento, e.titulo, e.fecha, e.hora, e.estado, u.nombre as organizador 
                FROM eventos e 
                JOIN usuarios u ON e.id_organizador = u.id_usuario 
                ORDER BY e.fecha DESC, e.hora DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Actualizar estatus del evento
    public function cambiarEstatusEvento($id_evento, $nuevo_estatus) {
        $sql = "UPDATE eventos SET estatus = :estatus WHERE id_evento = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':estatus' => $nuevo_estatus, ':id' => $id_evento]);
    }
    
    // Obtener categorías para el formulario
    public function obtenerCategorias() {
        $stmt = $this->pdo->prepare("SELECT * FROM categorias");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Registrar evento directamente como APROBADO
    public function crearEventoAprobado($datos) {
        $sql = "INSERT INTO eventos (
                    titulo, descripcion, fecha, hora, ubicacion, 
                    imagen_url, id_categoria, id_organizador, estado
                ) VALUES (
                    :titulo, :descripcion, :fecha, :hora, :ubicacion, 
                    :imagen, :categoria, :organizador, 'aprobado'
                )";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':titulo'      => $datos['titulo'],
            ':descripcion' => $datos['descripcion'],
            ':fecha'       => $datos['fecha'],
            ':hora'        => $datos['hora'],
            ':ubicacion'   => $datos['ubicacion'],
            ':imagen'      => $datos['imagen_url'],
            ':categoria'   => $datos['id_categoria'],
            ':organizador' => $datos['id_organizador']
        ]);
    }
}
    ?>