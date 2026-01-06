<h2>Asistentes inscritos al evento</h2>
<a href="index.php?controller=Organizador&action=index">Volver</a>

<?php if (empty($asistentes)): ?>
    <p>Aún no hay inscritos en este evento.</p>
<?php else: ?>
    <ul>
        <?php foreach ($asistentes as $persona): ?>
            <li>
                <strong><?= $persona['nombre'] ?></strong> 
                (<?= $persona['email'] ?>) - 
                Inscrito el: <?= $persona['fecha_registro'] ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>