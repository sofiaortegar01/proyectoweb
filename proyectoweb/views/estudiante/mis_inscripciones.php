<?php


if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 1) {
    header("Location: ?vista=login");
    exit();
}

require_once __DIR__ . "/../../config/conexion.php";

$id_usuario = $_SESSION['id_usuario'];

$sql = "
    SELECT e.titulo, e.descripcion, e.fecha, e.ubicacion
    FROM inscripciones i
    INNER JOIN eventos e ON i.id_evento = e.id_evento
    WHERE i.id_usuario = ?
    ORDER BY e.fecha ASC
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id_usuario]);
$eventos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="seccion">
  <div class="seccion__encabezado">
    <div>
      <h2 class="h2">📋 Mis inscripciones</h2>
      <p class="texto-suave">Eventos en los que estás registrada</p>
    </div>

    <a class="boton boton--suave" href="index.php?vista=dashboard_estudiante">
      ⬅ Volver al panel
    </a>
  </div>

  <?php if (empty($eventos)): ?>
    <div class="estado">
      <strong>No estás inscrita en ningún evento.</strong>
      <p class="texto-suave">Explora el catálogo y regístrate.</p>
      <a class="boton" href="?vista=home">Ver eventos</a>
    </div>
  <?php else: ?>
    <div class="rejilla">
      <?php foreach ($eventos as $evento): ?>
        <article class="tarjeta">
          <div class="tarjeta__barra" aria-hidden="true"></div>

          <div class="tarjeta__contenido">
            <h3 class="h3">
              <?php echo htmlspecialchars($evento['titulo']); ?>
            </h3>

            <p class="tarjeta__descripcion">
              <?php echo htmlspecialchars($evento['descripcion']); ?>
            </p>

            <div class="tarjeta__pie">
              <span class="texto-suave">
                📅 <?php echo htmlspecialchars($evento['fecha']); ?>
              </span>
              <span class="texto-suave">
                📍 <?php echo htmlspecialchars($evento['ubicacion']); ?>
              </span>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
<script>
    <?php if (isset($_GET['mensaje']) && $_GET['mensaje'] == 'ya_inscrito'): ?>
        // Esta alerta nativa del navegador saltará en cuanto cargue la página
        alert("⚠️ AVISO:\n\nYa te habías inscrito a este evento anteriormente.\nPor favor, revisa la lista para confirmar tus registros.");
        
        // Opcional: Limpia la URL para que no salga la alerta si recarga la página
        window.history.replaceState(null, null, window.location.pathname + "?vista=mis_inscripciones");
    <?php endif; ?>

    <?php if (isset($_GET['mensaje']) && $_GET['mensaje'] == 'exito'): ?>
        alert("✅ ¡ÉXITO!\n\nTe has inscrito correctamente al evento.");
        window.history.replaceState(null, null, window.location.pathname + "?vista=mis_inscripciones");
    <?php endif; ?>
</script>
