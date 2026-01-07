<?php
// 1. Lógica para el botón "Volver"
$rutaVolver = 'index.php?vista=home';
if (isset($_SESSION['rol'])) {
    if ($_SESSION['rol'] == 1) $rutaVolver = 'index.php?vista=dashboard_estudiante';
    if ($_SESSION['rol'] == 2) $rutaVolver = 'index.php?vista=dashboard_organizador';
    if ($_SESSION['rol'] == 3) $rutaVolver = 'index.php?vista=dashboard_admin';
}

// 2. CORRECCIÓN IMPORTANTE:
// Usamos '$controller' en lugar de '$this->controller'.
// Esto conecta con la variable que creaste en el index.php
if (isset($controller->usuario)) {
    $u = $controller->usuario;
} else {
    $u = []; // Evita error si falla la carga
}
// Lógica para mostrar la foto actual o una por defecto
$fotoActual = !empty($u['foto_perfil']) ? $u['foto_perfil'] : 'default.jpg';
$rutaFoto = "assets/img/perfiles/" . $fotoActual;
// Si el archivo no existe físicamente, mostramos uno genérico
if (!file_exists($rutaFoto)) {
    $rutaFoto = "https://via.placeholder.com/150?text=Sin+Foto";
}
?>


<section class="seccion" style="max-width: 800px; margin: 0 auto;">
    
    <div class="seccion__encabezado">
        <h2 class="h2">Editar Perfil Completo</h2>
        <p class="texto-suave">Actualiza toda tu información personal.</p>
    </div>

    <script>
        <?php if (isset($_GET['mensaje']) && $_GET['mensaje'] == 'guardado'): ?>
            alert(" ¡Perfil actualizados correctamente!");
            window.history.replaceState(null, null, window.location.pathname + "?vista=perfil");
        <?php endif; ?>
    </script>

    <article class="tarjeta">
        <div class="tarjeta__contenido">
            
            <form method="POST" action="index.php?vista=guardar_perfil" enctype="multipart/form-data">
                
                <div style="text-align: center; margin-bottom: 30px;">
                    <div style="width: 120px; height: 120px; margin: 0 auto 15px auto; border-radius: 50%; overflow: hidden; border: 3px solid var(--principal);">
                        <img src="<?php echo $rutaFoto; ?>" alt="Foto Perfil" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    
                    <label class="boton boton--chico" style="cursor: pointer; background: #eee; color: #333;">
                        📷 Cambiar Foto
                        <input type="file" name="foto_perfil" accept="image/*" style="display: none;">
                    </label>
                    <p class="texto-suave" style="font-size: 0.8rem; margin-top: 5px;">Formatos: JPG, PNG (Máx 2MB)</p>
                </div>
                <div class="auth__field">
  <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
    <input 
      type="checkbox" 
      name="notificaciones" 
      value="1" 
      <?php echo ($usuario['recibir_notificaciones'] == 1) ? 'checked' : ''; ?>
    >
    <span>Quiero recibir recordatorios por correo electrónico </span>
  </label>
</div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div>
                        <label class="texto-suave" style="display:block; margin-bottom:5px;">Nombre Completo</label>
                        <input type="text" name="nombre" 
                               value="<?php echo htmlspecialchars($u['nombre'] ?? ''); ?>" 
                               required class="input-estilo" 
                               style="width: 100%; padding: 10px; border: 1px solid var(--borde); border-radius: 6px;">
                    </div>
                    <div>
                        <label class="texto-suave" style="display:block; margin-bottom:5px;">Correo Electrónico</label>
                        <input type="email" name="correo" 
                               value="<?php echo htmlspecialchars($u['correo'] ?? ''); ?>" 
                               required class="input-estilo" 
                               style="width: 100%; padding: 10px; border: 1px solid var(--borde); border-radius: 6px;">
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <label class="texto-suave" style="display:block; margin-bottom:5px;">Teléfono</label>
                    <input type="tel" name="telefono" 
                           value="<?php echo htmlspecialchars($u['telefono'] ?? ''); ?>" 
                           placeholder="Ej: 55 1234 5678"
                           class="input-estilo" 
                           style="width: 100%; padding: 10px; border: 1px solid var(--borde); border-radius: 6px;">
                </div>

                <div style="margin-bottom: 20px;">
                    <label class="texto-suave" style="display:block; margin-bottom:5px;">Biografía</label>
                    <textarea name="biografia" rows="3" class="input-estilo" 
                              style="width: 100%; padding: 10px; border: 1px solid var(--borde); border-radius: 6px;" 
                              placeholder="Cuéntanos sobre ti..."><?php echo htmlspecialchars($u['biografia'] ?? ''); ?></textarea>
                </div>

                <div style="margin-bottom: 30px;">
                    <label class="texto-suave" style="display:block; margin-bottom:5px;">Intereses</label>
                    <textarea name="intereses" rows="3" class="input-estilo" 
                              style="width: 100%; padding: 10px; border: 1px solid var(--borde); border-radius: 6px;" 
                              placeholder="Tus áreas de interés..."><?php echo htmlspecialchars($u['intereses'] ?? ''); ?></textarea>
                </div>

                <div style="display: flex; gap: 15px; align-items: center; border-top: 1px solid var(--borde); padding-top: 20px;">
                    <button type="submit" class="boton">💾 Guardar Cambios</button>
                    <a href="<?php echo $rutaVolver; ?>" style="color: #666; text-decoration: none;">Cancelar y volver</a>
                </div>

            </form>
        </div>
    </article>
</section>