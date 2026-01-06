<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once("../config/conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $password = $_POST['password'];
    
    // Arreglo para acumular errores y enviarlos a la vista
    $errores = [];

    // 1. Validar dominio institucional
    if (!preg_match('/@alumno\.ipn\.mx$/', $correo)) {
        $errores[] = "Debes usar un correo con terminación @alumno.ipn.mx";
    }

    // 2. Verificar si el correo ya existe
    $check = $pdo->prepare("SELECT id_usuario FROM usuarios WHERE correo = ?");
    $check->execute([$correo]);

    if ($check->rowCount() > 0) {
        $errores[] = "Este correo ya está registrado en el sistema";
    }

    // 3. Si hay errores, volvemos a la vista sin registrar
    if (!empty($errores)) {
        // Aquí podrías usar sesiones o incluir la vista. 
        // Para este ejemplo, incluimos la vista de registro pasando la variable $errores.
        include("../views/registro_alumno.php");
        exit();
    }

    // 4. Si no hay errores, procedemos al registro
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $id_rol_alumno = 1; // Asumiendo que 1 es el rol de alumno

    $sql = "INSERT INTO usuarios (nombre, correo, password, id_rol) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    
    try {
        $stmt->execute([$nombre, $correo, $passwordHash, $id_rol_alumno]);
        // Registro exitoso -> Al login
        header("Location: ../index.php?vista=login&registro=exitoso");
        exit();
    } catch (PDOException $e) {
        $errores[] = "Error en la base de datos: " . $e->getMessage();
        include("../views/registro_alumno.php");
        exit();
    }
}
