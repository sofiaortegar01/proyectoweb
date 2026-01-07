<?php
class PerfilController {

    public $usuario; 

    // 1. Mostrar Perfil
    public function mostrar() {
        global $pdo;

        if (!isset($_SESSION['id_usuario'])) {
            header("Location: index.php?vista=login");
            exit;
        }

        $id_usuario = $_SESSION['id_usuario'];

        // <--- NUEVO: Agregamos 'recibir_notificaciones' a la consulta
        $sql = "SELECT nombre, correo, telefono, biografia, intereses, foto_perfil, recibir_notificaciones 
                FROM usuarios WHERE id_usuario = ?";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id_usuario]);
        
        $this->usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        // Apuntamos a la vista común
        return 'views/comun/perfil.php'; 
    }

    // 2. Guardar y Redirigir al Dashboard
    public function guardar() {
        global $pdo;

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $id = $_SESSION['id_usuario'];
            $rol = $_SESSION['rol']; 
            
            // Recibimos datos
            $nombre = $_POST['nombre'];
            $correo = $_POST['correo'];
            $telefono = $_POST['telefono'];
            $biografia = $_POST['biografia'];
            $intereses = $_POST['intereses'];

            // <--- NUEVO: Lógica del Checkbox
            // Si el checkbox está marcado llega en POST, si no, no llega.
            $recibir_notificaciones = isset($_POST['notificaciones']) ? 1 : 0;

            // <--- MODIFICADO: Agregamos recibir_notificaciones a la actualización base
            $sql = "UPDATE usuarios SET nombre=?, correo=?, telefono=?, biografia=?, intereses=?, recibir_notificaciones=? WHERE id_usuario=?";
            
            // <--- MODIFICADO: Agregamos la variable al array de parámetros
            $params = [$nombre, $correo, $telefono, $biografia, $intereses, $recibir_notificaciones, $id];

            // --- LÓGICA DE FOTO ---
            if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] === UPLOAD_ERR_OK) {
                
                $archivoTmp = $_FILES['foto_perfil']['tmp_name'];
                $nombreOriginal = $_FILES['foto_perfil']['name'];
                $tipo = $_FILES['foto_perfil']['type'];

                if ($tipo == "image/jpg" || $tipo == "image/jpeg" || $tipo == "image/png") {
                    
                    $nuevoNombre = "perfil_" . $id . "_" . time() . ".jpg";
                    $destino = "assets/img/perfiles/" . $nuevoNombre;

                    if (move_uploaded_file($archivoTmp, $destino)) {
                        // <--- MODIFICADO: Si hay foto, también actualizamos notificaciones aquí
                        $sql = "UPDATE usuarios SET nombre=?, correo=?, telefono=?, biografia=?, intereses=?, recibir_notificaciones=?, foto_perfil=? WHERE id_usuario=?";
                        
                        // <--- MODIFICADO: Ajustamos los parámetros incluyendo notificaciones y foto
                        $params = [$nombre, $correo, $telefono, $biografia, $intereses, $recibir_notificaciones, $nuevoNombre, $id];
                        
                        $_SESSION['foto_perfil'] = $nuevoNombre;
                    }
                }
            }
            // ---------------------

            $stmt = $pdo->prepare($sql);
            
            if ($stmt->execute($params)) {
                $_SESSION['nombre'] = $nombre;
                
                // --- REDIRECCIÓN INTELIGENTE ---
                $destinoDashboard = 'home';
                if ($rol == 1) $destinoDashboard = 'dashboard_estudiante';
                if ($rol == 2) $destinoDashboard = 'dashboard_organizador';
                if ($rol == 3) $destinoDashboard = 'dashboard_admin';

                header("Location: index.php?vista=" . $destinoDashboard . "&mensaje=perfil_actualizado");
                
            } else {
                header("Location: index.php?vista=perfil&mensaje=error");
            }
            exit;
        }
    }
}