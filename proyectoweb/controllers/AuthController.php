<?php
session_start();
$_SESSION['foto_perfil'] = $usuario['foto_perfil'];

class AuthController {
    public function login() {
        global $pdo; // Para usar la conexión que ya cargó el index
        
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $correo = trim($_POST['correo']);
            $password = $_POST['password'];

            $sql = "SELECT id_usuario, nombre, correo, password, id_rol, foto_perfil 
                    FROM usuarios WHERE correo = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$correo]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                session_start();
                $_SESSION['id_usuario'] = $user['id_usuario'];
                $_SESSION['nombre'] = $user['nombre'];
                $_SESSION['rol'] = $user['id_rol'];
                $_SESSION['foto_perfil'] = $usuario['foto_perfil'];

                // Ajusta las rutas de redirección para que pasen por el index
                if ($user['id_rol'] == 1) {
                    header("Location: index.php?vista=dashboard_estudiante");
                } elseif ($user['id_rol'] == 2) {
                    header("Location: index.php?vista=dashboard_organizador");
                } else {
                    header("Location: index.php?vista=dashboard_admin");
                }
                exit();
            } else {
                header("Location: index.php?vista=login&error=1");
                exit();
            }
        }
    }
}