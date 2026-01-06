<?php
require_once '../app/controladores/perfil_controlador.php';
?>

<h2>Perfil</h2>
<p><b>Correo:</b> <?= $user['correo'] ?></p>
<p><b>Rol:</b> <?= $user['rol'] ?></p>

<form method="POST">
    <input name="nombre" value="<?= $user['nombre'] ?>"><br>
    <input name="intereses" value="<?= implode(',', $user['intereses']) ?>" placeholder="IA,Eventos"><br>
    <button>Guardar</button>
</form>

<a href="index.php?vista=logout">Cerrar sesión</a>
