<?php
$errores = $errores ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro | ESCOM IPN</title>
    <link rel="stylesheet" href="style.css"> </head>
<body>

<section class="auth auth--blue">
  <div class="auth__card">
    <header class="auth__header">
      <p class="auth__chip">🦈 ESCOM · IPN</p>
      <h1 class="auth__title">Crear cuenta</h1>
      <p class="auth__subtitle">Tu perfil, tus intereses, tus eventos.</p>
    </header>

    <?php if (!empty($errores)): ?>
      <div class="auth__alert">
        <strong>🦈 Revisa lo siguiente:</strong>
        <ul>
          <?php foreach ($errores as $e): ?>
            <li><?= htmlspecialchars((string)$e) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="POST" action="/proyectoweb/controllers/RegistroAlumnoController.php" class="auth__form">
      <label class="auth__label">Nombre</label>
      <input class="auth__input" type="text" name="nombre" placeholder="Tu nombre completo" required>

      <label class="auth__label">Correo</label>
      <input class="auth__input" type="email" name="correo" placeholder="correo@alumno.ipn.mx" required>

      <label class="auth__label">Contraseña</label>
      <input class="auth__input" type="password" name="password" placeholder="Mínimo 6 caracteres" required>

      <div class="auth__actions">
        <button class="auth__btn" name="registrar" type="submit">Registrarse</button>
        <a class="auth__btn auth__btn--ghost" href="index.php">Cancelar</a>
      </div>
    </form>

    <p class="auth__foot">
      ¿Ya tienes cuenta?
      <a class="auth__link" href="login.php">Inicia sesión 🦈</a>
    </p>
  </div>

  <aside class="auth__side">
    <div class="auth__sideBg" style="background-image:url('https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=800&q=80')"></div>
    <div class="auth__sideOverlay"></div>
    <div class="auth__sideContent">
      <h2 class="auth__sideTitle">Modo tiburón</h2>
      <p class="auth__sideText">Agrega intereses (IA, robótica, cultura) y atrapa eventos buenos.</p>
      <div class="auth__badges">
        <span class="auth__badge">🦈 IA</span>
        <span class="auth__badge">🤖 Robótica</span>
        <span class="auth__badge">🎭 Cultura</span>
      </div>
    </div>
  </aside>
</section>

</body>
</html>