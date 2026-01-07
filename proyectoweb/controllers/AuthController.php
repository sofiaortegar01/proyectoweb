<?php
// Si ya iniciaste sesión en el index.php, borra esta línea. 
// Si no, déjala, pero SOLO una vez al principio del archivo.


class AuthController {
    public function login() {
        global $pdo; 
        
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $correo = trim($_POST['correo']);
            $password = $_POST['password'];

            // Consultamos el usuario
            $sql = "SELECT id_usuario, nombre, correo, password, id_rol, foto_perfil 
                    FROM usuarios WHERE correo = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$correo]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            // --- INICIO DE CÓDIGO TEMPORAL DE PRUEBA ---




            // Verificamos contraseña con el hash
            if ($user && password_verify($password, $user['password'])) {
                
                // CORRECCION 1: Ya no hace falta session_start() aquí si está arriba
                
                // Guardamos datos en sesión
                $_SESSION['id_usuario'] = $user['id_usuario'];
                $_SESSION['nombre'] = $user['nombre'];
                $_SESSION['rol'] = $user['id_rol'];
                
                // CORRECCION 2: Usamos $user, no $usuario
                $_SESSION['foto_perfil'] = $user['foto_perfil']; 

                // Redirección
                if ($user['id_rol'] == 1) {
                    header("Location: index.php?vista=dashboard_estudiante");
                } elseif ($user['id_rol'] == 2) {
                    // Aquí entrará tu organizador
                    header("Location: index.php?vista=dashboard_organizador");
                } else {
                    header("Location: index.php?vista=dashboard_administrador");
                }
                exit();
            } else {
                header("Location: index.php?vista=login&error=1");
                exit();
            }
        }
    }
}
?>