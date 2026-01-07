<?php
// OJO: Como este archivo se carga desde index.php, la ruta a conexion cambia
require_once("config/conexion.php"); 

$token = $_GET['token'] ?? '';

if (empty($token)) {
    die("Error: No hay token.");
}

// 1. Buscamos el token en la tabla tokens_recuperacion
// Verificamos que coincida el token Y que la fecha de expiración sea mayor a AHORA
$sql = "SELECT id_usuario FROM tokens_recuperacion WHERE token = ? AND expiracion > NOW()";
$stmt = $pdo->prepare($sql);
$stmt->execute([$token]);
$datosToken = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$datosToken) {
    die("<h1 style='color:red; text-align:center;'>Enlace inválido o expirado</h1>");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva Contraseña</title>
    <link rel="stylesheet" href="assets/css/estilos.css"> 
</head>
<body>
<section class="auth auth--blue">
  <div class="auth__card">
    <h1 class="auth__title">Nueva Contraseña</h1>
    <p class="auth__subtitle">Escribe tu nueva clave segura.</p>
    
    <form action="/proyectoweb/controllers/GuardarPasswordController.php" method="POST" class="auth__form">
      
      <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

      <label class="auth__label">Nueva Contraseña</label>
      <input class="auth__input" type="password" name="password" required minlength="6" placeholder="Mínimo 6 caracteres">
      
      <div class="auth__actions">
        <button class="auth__btn" type="submit">Guardar Cambios</button>
      </div>
    </form>
  </div>
</section>
</body>
</html>