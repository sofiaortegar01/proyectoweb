<?php
session_start();

if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 1) {
    header("Location: /proyectoweb/views/login.php");
    exit();
}

require_once("../../config/conexion.php");

$id_usuario = $_SESSION['id_usuario'];

// Obtener datos actuales
$sql = "SELECT nombre, correo FROM usuarios WHERE id_usuario = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id_usuario]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

// Actualizar nombre
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nuevoNombre = trim($_POST['nombre']);

    $update = $pdo->prepare(
        "UPDATE usuarios SET nombre = ? WHERE id_usuario = ?"
    );
    $update->execute([$nuevoNombre, $id_usuario]);

    $_SESSION['nombre'] = $nuevoNombre;
    header("Location: perfil.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Perfil</title>
</head>
<body>

<h2>Mi Perfil</h2>

<form method="POST">
    <label>Nombre:</label><br>
    <input type="text" name="nombre"
           value="<?php echo $usuario['nombre']; ?>" required><br><br>

    <label>Correo:</label><br>
    <input type="email"
           value="<?php echo $usuario['correo']; ?>" disabled><br><br>

    <button type="submit">Guardar cambios</button>
</form>

<br>
<a href="dashboard.php">⬅ Volver</a>

</body>
</html>
