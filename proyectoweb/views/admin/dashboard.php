<?php
session_start();

if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 3) {
    header("Location: login.php");
    exit();
}
?>

echo "Bienvenida admin";
