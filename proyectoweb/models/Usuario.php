<?php
class Usuario {
    private $db;

    public function __construct($conexion) {
        $this->db = $conexion;
    }

    // 1. Obtener los datos actuales del usuario
    public function obtenerPorId($id) {
        $sql = "SELECT nombre, correo, telefono, intereses, biografia FROM usuarios WHERE id_usuario = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 2. Guardar los cambios
    public function actualizar($id, $nombre, $correo, $telefono, $intereses, $biografia) {
        $sql = "UPDATE usuarios SET nombre = ?, correo = ?, telefono = ?, intereses = ?, biografia = ? WHERE id_usuario = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$nombre, $correo, $telefono, $intereses, $biografia, $id]);
    }
}