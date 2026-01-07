<?php
session_start();
require_once("../config/conexion.php");
date_default_timezone_set('America/Mexico_City'); // Importante para que la hora coincida

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = trim($_POST['correo']);

    // 1. Verificar si el correo existe en la tabla USUARIOS
    $stmt = $pdo->prepare("SELECT id_usuario, nombre FROM usuarios WHERE correo = ?");
    $stmt->execute([$correo]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario) {
        $id_usuario = $usuario['id_usuario'];
        
        // 2. Generar Token único y fecha de expiración (1 hora)
        $token = bin2hex(random_bytes(50)); 
        $expira = date('Y-m-d H:i:s', strtotime('+1 hour'));

        // 3. INSERTAR EN TU TABLA "tokens_recuperacion"
        // Primero borramos si ya tenía tokens viejos para no llenar basura
        $borrarViejos = $pdo->prepare("DELETE FROM tokens_recuperacion WHERE id_usuario = ?");
        $borrarViejos->execute([$id_usuario]);

        // Insertamos el nuevo
        $sql = "INSERT INTO tokens_recuperacion (id_usuario, token, expiracion) VALUES (?, ?, ?)";
        $insertar = $pdo->prepare($sql);
        $insertar->execute([$id_usuario, $token, $expira]);

        // 4. SIMULACIÓN DE CORREO (Para que lo veas en pantalla)
        $enlace = "http://localhost/proyectoweb/index.php?vista=restablecer&token=" . $token;

        echo "<div style='background:#d4edda; padding:20px; text-align:center; font-family:sans-serif; margin: 50px;'>";
        echo "<h2>📧 Simulación de Correo</h2>";
        echo "<p>Hola " . htmlspecialchars($usuario['nombre']) . ".</p>";
        echo "<p>Se ha generado un token en tu tabla <strong>tokens_recuperacion</strong>.</p>";
        echo "<p>Haz clic abajo para cambiar tu contraseña:</p>";
        echo "<a href='$enlace' style='background:#007bff; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;'>Recuperar Contraseña</a>";
        echo "</div>";
        exit(); 

    } else {
        // Si el correo no existe, igual decimos que se envió por seguridad
        echo "<script>alert('Si el correo existe, se han enviado instrucciones.'); window.location.href='../index.php?vista=login';</script>";
    }
}
?>