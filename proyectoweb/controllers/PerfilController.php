<?php
class PerfilController {

    public $usuario; 

    // 1. Mostrar Perfil (Igual que antes)
    public function mostrar() {
        global $pdo;

        if (!isset($_SESSION['id_usuario'])) {
            header("Location: index.php?vista=login");
            exit;
        }

        $id_usuario = $_SESSION['id_usuario'];

        // Pedimos también la foto
        $sql = "SELECT nombre, correo, telefono, biografia, intereses, foto_perfil FROM usuarios WHERE id_usuario = ?";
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
            $rol = $_SESSION['rol']; // Obtenemos el rol para saber a dónde regresar
            
            // Recibimos datos
            $nombre = $_POST['nombre'];
            $correo = $_POST['correo'];
            $telefono = $_POST['telefono'];
            $biografia = $_POST['biografia'];
            $intereses = $_POST['intereses'];

            // Lógica Base (Sin foto)
            $sql = "UPDATE usuarios SET nombre=?, correo=?, telefono=?, biografia=?, intereses=? WHERE id_usuario=?";
            $params = [$nombre, $correo, $telefono, $biografia, $intereses, $id];

            // --- LÓGICA DE FOTO ---
            if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] === UPLOAD_ERR_OK) {
                
                $archivoTmp = $_FILES['foto_perfil']['tmp_name'];
                $nombreOriginal = $_FILES['foto_perfil']['name'];
                $tipo = $_FILES['foto_perfil']['type'];

                // Validamos que sea imagen
                if ($tipo == "image/jpg" || $tipo == "image/jpeg" || $tipo == "image/png") {
                    
                    // Nombre único: perfil_ID_hora.jpg
                    $nuevoNombre = "perfil_" . $id . "_" . time() . ".jpg";
                    
                    // Asegúrate de crear la carpeta: assets/img/perfiles/
                    $destino = "assets/img/perfiles/" . $nuevoNombre;

                    if (move_uploaded_file($archivoTmp, $destino)) {
                        // Si se movió bien, actualizamos la consulta para incluir la foto
                        $sql = "UPDATE usuarios SET nombre=?, correo=?, telefono=?, biografia=?, intereses=?, foto_perfil=? WHERE id_usuario=?";
                        $params = [$nombre, $correo, $telefono, $biografia, $intereses, $nuevoNombre, $id];
                        $_SESSION['foto_perfil'] = $nuevoNombre;
                    }
                }
            }
            // ---------------------

            $stmt = $pdo->prepare($sql);
            
            if ($stmt->execute($params)) {
                $_SESSION['nombre'] = $nombre;
                
                // --- REDIRECCIÓN INTELIGENTE ---
                // Dependiendo del rol, lo mandamos a su casa
                $destinoDashboard = 'home';
                if ($rol == 1) $destinoDashboard = 'dashboard_estudiante';
                if ($rol == 2) $destinoDashboard = 'dashboard_organizador';
                if ($rol == 3) $destinoDashboard = 'dashboard_admin';

                // Redirigimos al dashboard con mensaje de éxito
                header("Location: index.php?vista=" . $destinoDashboard . "&mensaje=perfil_actualizado");
                
            } else {
                // Si falla, lo regresamos al perfil para que intente de nuevo
                header("Location: index.php?vista=perfil&mensaje=error");
            }
            exit;
        }
    }
}