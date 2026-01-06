<?php
session_start();
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 1) {
    header("Location: /proyectoweb/views/login.php");
    exit();
}

require_once("../../config/conexion.php");

$sql = "SELECT * FROM eventos ORDER BY fecha ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$eventos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo de eventos</title>
</head>
<body>

<h2>Catálogo de Eventos</h2>

<?php if (count($eventos) == 0): ?>
    <p>No hay eventos disponibles</p>
<?php endif; ?>

<?php foreach ($eventos as $evento): ?>
    <hr>
    <h3><?php echo $evento['titulo']; ?></h3>
    <p><?php echo $evento['descripcion']; ?></p>
    <p><b>Fecha:</b> <?php echo $evento['fecha']; ?></p>
    <p><b>Ubicación:</b> <?php echo $evento['ubicacion']; ?></p>

    <form action="../../controllers/InscripcionController.php" method="POST">
        <input type="hidden" name="id_evento" value="<?php echo $evento['id_evento']; ?>">
        <button type="submit">Inscribirse</button>
    </form>
<?php endforeach; ?>

<br>
<a href="dashboard_estudiante.php">⬅ Volver</a>

</body>
</html>
