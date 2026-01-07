<?php
// Eliminamos el require y la llamada a auth_user porque index.php ya maneja la sesión
// require_once __DIR__ . '/../../controllers/sesion_controlador.php';
// $usuario = auth_user();

// Verificamos directamente si hay un usuario logueado usando la variable que tu login crea
$esta_logueado = isset($_SESSION['id_usuario']); 
?>

<!doctype html>
<html lang="es" data-tema="oscuro">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title><?php echo htmlspecialchars($tituloPagina ?? 'Eventos ESCOM'); ?></title>
  <link rel="stylesheet" href="assets/css/estilos.css" />
  <script src="assets/js/app.js" defer></script>
</head>
<body>

<header class="topbar">
  <div class="contenedor topbar__fila">
      <a class="marca" href="?vista=home">
        <span class="marca__punto">🦈</span>
        <span>Eventos ESCOM</span>
      </a>

    <nav class="nav">
      <a class="nav__link" href="?vista=home">Home</a>

      <?php if ($esta_logueado): ?>
        
        <a class="nav__link" href="?vista=perfil">Perfil</a>
        
        <?php if($_SESSION['rol'] == 3): ?>
            <a class="nav__link" href="?vista=dashboard_administrador">Admin</a>
        <?php elseif($_SESSION['rol'] == 2): ?>
             <a class="nav__link" href="?vista=dashboard_organizador">Panel</a>
        <?php else: ?>
             <a class="nav__link" href="?vista=dashboard_estudiante">Mis Eventos</a>
        <?php endif; ?>

        <a class="nav__link" href="?vista=logout">Salir</a>
        
      <?php else: ?>
        <a class="nav__link" href="?vista=login">Login</a>
        <a class="nav__link" href="?vista=register">Registro</a>
      <?php endif; ?>

      <button class="boton boton--suave" id="btnTema" type="button">Tema</button>
    </nav>
  </div>
</header>

<main class="contenedor">
  <?php 
    // Pequeña validación extra por si $vista no llega definida
    if(isset($vista)) {
        require $vista; 
    } else {
        echo "<p>Error: No se ha cargado ninguna vista.</p>";
    }
  ?>
</main>

<footer class="footer">
  <div class="contenedor footer__fila">
    <small>Proyecto TDAW · <?php echo date('Y'); ?></small>
    <small class="texto-suave">ESCOM · Plataforma de eventos</small>
  </div>
</footer>

</body>
</html>