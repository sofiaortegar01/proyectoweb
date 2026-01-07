<?php
session_start();
require_once("../config/conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $token = $_POST['token'];
    $password = $_POST['password'];

    // 1. Volver a validar el token en la tabla tokens_recuperacion
    $sql = "SELECT id_usuario FROM tokens_recuperacion WHERE token = ? AND expiracion > NOW()";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$token]);
    $datosToken = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($datosToken) {
        $id_usuario = $datosToken['id_usuario'];

        // 2. Encriptar password
        $newHash = password_hash($password, PASSWORD_DEFAULT);

        // 3. ACTUALIZAR LA TABLA USUARIOS
        $update = $pdo->prepare("UPDATE usuarios SET password = ? WHERE id_usuario = ?");
        $update->execute([$newHash, $id_usuario]);

        // 4. BORRAR EL TOKEN USADO (Para que no se use otra vez)
        $delete = $pdo->prepare("DELETE FROM tokens_recuperacion WHERE token = ?");
        $delete->execute([$token]);

        // 5. Redirigir al login
        header("Location: ../index.php?vista=login&mensaje=password_actualizado");
        exit();

    } else {
        die("Error: El tiempo expiró o el token es inválido.");
    }
}
?>