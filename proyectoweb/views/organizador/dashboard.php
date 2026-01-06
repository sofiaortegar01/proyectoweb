<!DOCTYPE html>
<html>
<head>
    <title>Panel Organizador</title>
</head>
<body>
    <h1>Bienvenido, Organizador</h1>
    
    <a href="index.php?controller=Perfil&action=index" class="btn">Editar Mi Perfil</a>
    
    <h2>Mis Eventos</h2>
    <button onclick="mostrarFormularioCrear()">Crear Nuevo Evento</button>

    <table border="1">
        <thead>
            <tr>
                <th>Evento</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($misEventos as $evento): ?>
            <tr>
                <td><?= $evento['nombre'] ?></td>
                <td><?= $evento['fecha'] ?></td>
                <td>
                    <a href="index.php?controller=Organizador&action=editar&id=<?= $evento['id'] ?>">Editar</a>
                    
                    <a href="index.php?controller=Organizador&action=eliminar&id=<?= $evento['id'] ?>">Eliminar</a>
                    
                    <a href="index.php?controller=Organizador&action=verAsistentes&id=<?= $evento['id'] ?>">Ver Inscritos</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>