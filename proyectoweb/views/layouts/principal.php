<?php
require_once __DIR__ . '/../../controllers/sesion_controlador.php';
$usuario = auth_user();
?>

<!doctype html>
<html lang="es" data-tema="oscuro">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title><?php echo htmlspecialchars($tituloPagina ?? 'Eventos ESCOM'); ?></title>

  <!-- CSS -->
  <link rel="stylesheet" href="assets/css/estilos.css" />

  <!-- JS -->
  <script src="assets/js/app.js" defer></script>
</head>
<body>

<header class="topbar">
  <div class="contenedor topbar__fila">
      <a class="marca" href="?vista=home">
  <span class="marca__punto">🦈</span>
  <span>Eventos ESCOM</span>
</a>
    </a>

    <nav class="nav">
      <a class="nav__link" href="?vista=home">Home</a>

      <?php if ($usuario): ?>
        <a class="nav__link" href="?vista=perfil">Perfil</a>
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
  <?php require $vista; ?>
</main>

<footer class="footer">
  <div class="contenedor footer__fila">
    <small>Proyecto TDAW · <?php echo date('Y'); ?></small>
    <small class="texto-suave">ESCOM · Plataforma de eventos</small>
  </div>
</footer>

</body>
</html>
