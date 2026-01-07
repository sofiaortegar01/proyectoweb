<?php
require_once "../config/conexion.php";
session_start();

/* 🔒 OPCIONAL: validar que sea admin */
if ($_SESSION['rol'] != 'administrador') {
    header("Location: ../login.php");
    exit;
}

$nombre  = $_POST['nombre'];
$correo  = $_POST['correo'];
$password = $_POST['password'];

$password_hash = password_hash($password, PASSWORD_DEFAULT);

$idRolOrganizador = 2; // AJUSTA según tu BD

$sql = "INSERT INTO usuarios (nombre, correo, password, id_rol)
        VALUES (?, ?, ?, ?)";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("sssi", $nombre, $correo, $password_hash, $idRolOrganizador);

if ($stmt->execute()) {
    header("Location: ../views/admin_dashboard.php?ok=1");
} else {
    echo "Error al crear organizador";
}
