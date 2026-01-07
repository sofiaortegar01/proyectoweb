<?php
// Verificamos si hay algún mensaje en la URL (por ejemplo, si se envió el correo)
$mensaje = $_GET['mensaje'] ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña | ESCOM</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
    </head>
<body>

<section class="auth auth--blue">
  <div class="auth__card">
    <header class="auth__header">
      <p class="auth__chip">🦈 ESCOM · IPN</p>
      <h1 class="auth__title">Recuperar Acceso</h1>
      <p class="auth__subtitle">Ingresa tu correo y te enviaremos un enlace.</p>
    </header>

    <?php if ($mensaje == 'enviado'): ?>
      <div class="auth__alert" style="background: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
        <strong>¡Listo!</strong> Si el correo existe, recibirás las instrucciones.
      </div>
    <?php endif; ?>

    <form method="POST" action="/proyectoweb/controllers/RecuperarController.php" class="auth__form">
      
      <label class="auth__label">Correo Institucional</label>
      <input 
        class="auth__input" 
        type="email" 
        name="correo" 
        placeholder="nombre@alumno.ipn.mx" 
        required
      >

      <div class="auth__actions">
        <button class="auth__btn" type="submit">Enviar enlace</button>
        <a class="auth__btn auth__btn--ghost" href="index.php?vista=login">Volver al Login</a>
      </div>
    </form>

  </div>

  <aside class="auth__side" aria-hidden="true">
    <div class="auth__sideBg" style="background-image:url('assets/img/banner.jpeg')"></div>
    <div class="auth__sideOverlay"></div>
    <div class="auth__sideContent">
      <h2 class="auth__sideTitle">¿Olvidaste tu clave?</h2>
      <p class="auth__sideText">No te preocupes, suele pasar. Recupérala rápido y vuelve a los eventos.</p>
    </div>
  </aside>
</section>

</body>
</html>