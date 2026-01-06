<?php
session_start();

if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != '2') {
    header("Location: login.php");
    exit();
}
 
$categorias =$conexion->query("SELECT * FROM categorias");

$mensaje ="";

if (isset($_POST['guardar'])) {

    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];
    $ubicacion = $_POST['ubicacion'];
    $id_categoria = $_POST['id_categoria'];
    $id_organizador = $_SESSION['id_usuario'];

    $imagen_nombre = null;

    if (!empty($_FILES['imagen']['name'])) {
        $imagen_nombre = time() . "_" . $_FILES['imagen']['name'];
        move_uploaded_file(
            $_FILES['imagen']['tmp_name'],
            "imagenes/" . $imagen_nombre
        );
    }
$sql = "INSERT INTO eventos
        (titulo, descripcion, fecha, hora, ubicacion, imagen_url, id_categoria, id_organizador)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param(
        "ssssssii",
        $titulo,
        $descripcion,
        $fecha,
        $hora,
        $ubicacion,
        $imagen_nombre,
        $id_categoria,
        $id_organizador
    );

    if ($stmt->execute()) {
        $mensaje = "✅ Evento creado correctamente";
    } else {
        $mensaje = "❌ Error al crear el evento";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Evento</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
        }
        .contenedor {
            width: 500px;
            margin: 40px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }
        input, textarea, select, button {
            width: 100%;
            margin-bottom: 12px;
            padding: 8px;
        }
        button {
            background: #6c63ff;
            color: white;
            border: none;
            cursor: pointer;
        }
        .mensaje {
            text-align: center;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="contenedor">
    <h2>📅 Crear nuevo evento</h2>

    <?php if ($mensaje != ""): ?>
        <p class="mensaje"><?= $mensaje ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="titulo" placeholder="Título del evento" required>

        <textarea name="descripcion" placeholder="Descripción del evento" required></textarea>

        <input type="date" name="fecha" required>
        <input type="time" name="hora">

        <input type="text" name="ubicacion" placeholder="Ubicación">

        <select name="id_categoria" required>
            <option value="">-- Selecciona categoría --</option>
            <?php while($cat = $categorias->fetch_assoc()): ?>
                <option value="<?= $cat['id_categoria'] ?>">
                    <?= $cat['nombre_categoria'] ?>
                </option>
            <?php endwhile; ?>
        </select>

        <input type="file" name="imagen">

        <button type="submit" name="guardar">Crear evento</button>
    </form>

    <a href="dashboard_organizador.php">⬅ Volver al dashboard</a>
</div>

</body>
</html>