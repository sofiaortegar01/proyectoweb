<?php
session_start(); // OBLIGATORIO: Iniciar sesión para manejar mensajes entre páginas
require_once("../config/conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $password = $_POST['password'];
    
    $errores = [];

    // 1. Validar dominio institucional
    // Verifica que termine exactamente en @alumno.ipn.mx
    if (!preg_match('/@alumno\.ipn\.mx$/', $correo)) {
        $errores[] = "Debes usar un correo con terminación @alumno.ipn.mx";
    }

    // 2. Verificar si el correo ya existe en la BD
    $check = $pdo->prepare("SELECT id_usuario FROM usuarios WHERE correo = ?");
    $check->execute([$correo]);

    if ($check->rowCount() > 0) {
        $errores[] = "Este correo ya está registrado en el sistema";
    }

    // 3. SI HAY ERRORES: Guardar en sesión y redirigir
    if (!empty($errores)) {
        $_SESSION['errores'] = $errores;
        // Redirige DE VUELTA al formulario (ajusta la ruta si es necesario)
        header("Location: ../index.php?vista=register");
        exit();
    }

    // 4. SI NO HAY ERRORES: Registrar
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $id_rol_alumno = 1; 

    $sql = "INSERT INTO usuarios (nombre, correo, password, id_rol) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    
    try {
        $stmt->execute([$nombre, $correo, $passwordHash, $id_rol_alumno]);
        
        // ÉXITO: Mandar al login
        header("Location: ../index.php?vista=login");
        exit();
        
    } catch (PDOException $e) {
        // ERROR DE BD: Guardar mensaje y regresar al formulario
        $_SESSION['errores'] = ["Error en la base de datos: " . $e->getMessage()];
        header("Location: ../index.php?vista=register");
        exit();
    }
}
?>