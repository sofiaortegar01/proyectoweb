<?php
/**
 * Lógica de conexión y mensajes
 */
$error = $_GET['error'] ?? null;
$mensaje = $_GET['mensaje'] ?? null;

// Adaptamos el error al formato de lista
$errores = [];
if ($error) {
    $errores[] = "Correo o contraseña incorrectos.";
}
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (isset($_GET['registro']) && $_GET['registro'] === 'exitoso'): ?>
    <div class="auth__alert" style="background: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
        <strong>¡Shark listo! 🦈</strong> Tu cuenta ha sido creada con éxito. Ya puedes entrar.
    </div>
<?php endif; ?>

<section class="auth auth--blue">
  <div class="auth__card">
    <header class="auth__header">
      <p class="auth__chip">🦈 ESCOM · IPN</p>
      <h1 class="auth__title">Iniciar sesión</h1>
      <p class="auth__subtitle">Accede y guarda tus eventos favoritos.</p>
    </header>
    
    <?php if ($mensaje == 'requiere_login'): ?>
        <div class="auth__alert" style="background-color: #e3f2fd; color: #0d47a1; border-color: #90caf9; margin-bottom: 20px;">
             <strong>Información:</strong> Para inscribirte a un evento, primero debes iniciar sesión.
        </div>
    <?php endif; ?>

    <?php if (!empty($errores)): ?>
      <div class="auth__alert">
        <strong>🦈 Revisa lo siguiente:</strong>
        <ul style="margin-top: 5px; padding-left: 20px;">
          <?php foreach ($errores as $e): ?>
            <li><?= htmlspecialchars((string)$e) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="POST" action="index.php?vista=procesar_login" class="auth__form">
      <label class="auth__label">Correo Institucional</label>
      <input 
        class="auth__input" 
        type="email" 
        name="correo" 
        placeholder="nombre@alumno.ipn.mx" 
        autocomplete="email" 
        required
      >

      <label class="auth__label">Contraseña</label>
      <input 
        class="auth__input" 
        type="password" 
        name="password" 
        placeholder="••••••••" 
        autocomplete="current-password" 
        required
      >

      <div style="text-align: right; margin-bottom: 15px;">
          <a href="index.php?vista=recuperar" style="color: #0d47a1; text-decoration: none; font-size: 0.9rem;">¿Olvidaste tu contraseña?</a>
      </div>

      <div class="auth__actions">
        <button class="auth__btn" name="login" type="submit">Entrar</button>
        <a class="auth__btn auth__btn--ghost" href="index.php?vista=home">Cancelar</a>
      </div>
    </form>

    <p class="auth__foot">
      ¿No tienes cuenta?
      <a class="auth__link" href="index.php?vista=register">Regístrate aquí 🦈</a>
    </p>
  </div>

  <aside class="auth__side" aria-hidden="true">
    <div class="auth__sideBg" style="background-image:url('assets/img/banner.jpeg')"></div>
    <div class="auth__sideOverlay"></div>
    <div class="auth__sideContent">
      <h2 class="auth__sideTitle">Plataforma de Eventos</h2>
      <p class="auth__sideText">Encuentra actividades por intereses y únete rápido.</p>
      <div class="auth__badges">
        <span class="auth__badge">🦈 Recomendados</span>
        <span class="auth__badge">📌 Intereses</span>
        <span class="auth__badge">🔔 Alertas</span>
      </div>
    </div>
  </aside>
</section>

<?php if ($mensaje == 'password_actualizado'): ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            title: '¡Todo listo! 🦈',
            text: 'Tu contraseña se ha actualizado correctamente. Ya puedes entrar.',
            icon: 'success',
            confirmButtonText: '¡A darle!',
            confirmButtonColor: '#003366',
            background: '#fff',
            backdrop: `rgba(0,0,123,0.4)`
        });
    });
</script>
<?php endif; ?>