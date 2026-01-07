<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Panel de Administración</h2>
        
        <a href="index.php?vista=perfil" class="btn btn-primary">
            ✏️ Editar Mi Perfil
        </a>
    </div>

    <p>Gestiona usuarios y permisos del sistema.</p>

    <div class="mb-4">
    <a href="index.php?vista=admin_eventos" class="btn btn-success btn-lg w-100">
        📅 Gestionar y Aprobar Eventos
    </a>
</div>

    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'rol_actualizado'): ?>
        <div class="alert alert-success">Rol actualizado correctamente.</div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header bg-dark text-white">Listado de Usuarios</div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Rol Actual</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($lista_usuarios)): ?>
                        <?php foreach ($lista_usuarios as $usr): ?>
                        <tr>
                            <td><?= $usr['id_usuario'] ?></td>
                            <td><?= htmlspecialchars($usr['nombre']) ?></td>
                            <td><?= htmlspecialchars($usr['correo']) ?></td>
                            <td>
                                <span class="badge 
                                    <?= ($usr['id_rol'] == 3) ? 'bg-danger' : 
                                       (($usr['id_rol'] == 2) ? 'bg-warning text-dark' : 'bg-primary') ?>">
                                    <?= ucfirst($usr['nombre_rol']) ?>
                                </span>
                            </td>
                            <td>
                                <form action="index.php?vista=admin_cambiar_rol" method="POST" class="d-flex gap-2">
                                    <input type="hidden" name="id_usuario" value="<?= $usr['id_usuario'] ?>">
                                    
                                    <select name="nuevo_rol" class="form-select form-select-sm" style="width: 120px;">
                                        <option value="1" <?= ($usr['id_rol'] == 1) ? 'selected' : '' ?>>Estudiante</option>
                                        <option value="2" <?= ($usr['id_rol'] == 2) ? 'selected' : '' ?>>Organizador</option>
                                        <option value="3" <?= ($usr['id_rol'] == 3) ? 'selected' : '' ?>>Admin</option>
                                    </select>
                                    
                                    <button type="submit" class="btn btn-sm btn-outline-success">Guardar</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5">No hay usuarios registrados.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>