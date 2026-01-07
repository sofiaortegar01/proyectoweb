<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Moderación de Eventos</h2>
        <a href="index.php?vista=dashboard_administrador" class="btn btn-secondary">Volver al Panel</a>
    </div>

    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'estatus_actualizado'): ?>
        <div class="alert alert-success">Estatus del evento actualizado.</div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Moderación de Eventos</h2>
    <div>
        <a href="index.php?vista=admin_crear_evento" class="btn btn-primary me-2">
            + Nuevo Evento
        </a>
        <a href="index.php?vista=dashboard_administrador" class="btn btn-secondary">Volver al Panel</a>
    </div>
</div>

    <div class="card">
        <div class="card-body">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Evento</th>
                        <th>Organizador</th>
                        <th>Fecha</th>
                        <th>Estatus Actual</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($lista_eventos)): ?>
                        <?php foreach ($lista_eventos as $evento): ?>
                        <tr>
                            <td><?= htmlspecialchars($evento['titulo']) ?></td>
                            <td><?= htmlspecialchars($evento['organizador']) ?></td>
                            <td><?= date('d/m/Y', strtotime($evento['fecha'])) ?> 
                            <small class="text-muted"><?= date('H:i', strtotime($evento['hora'])) ?></small>
                            </td>
                            
                            <td>
                                <?php if($evento['estado'] == 'pendiente'): ?>
                                    <span class="badge bg-warning text-dark">Pendiente</span>
                                <?php elseif($evento['estado'] == 'aprobado'): ?>
                                    <span class="badge bg-success">Aprobado</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Cancelado</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <form action="index.php?vista=admin_cambiar_estatus" method="POST" class="d-flex gap-2">
                                    <input type="hidden" name="id_evento" value="<?= $evento['id_evento'] ?>">
                                    
                                    <select name="nuevo_estatus" class="form-select form-select-sm" style="width: 130px;">
                                        <option value="pendiente" <?= $evento['estado'] == 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                                        <option value="aprobado" <?= $evento['estado'] == 'aprobado' ? 'selected' : '' ?>>Aprobado</option>
                                        <option value="cancelado" <?= $evento['estado'] == 'cancelado' ? 'selected' : '' ?>>Cancelado</option>
                                    </select>
                                    
                                    <button type="submit" class="btn btn-sm btn-primary">Ok</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center">No hay eventos registrados.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>