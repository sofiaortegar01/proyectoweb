<div class="container mt-5 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>✨ Crear Evento Oficial</h2>
        <a href="index.php?vista=admin_eventos" class="btn btn-outline-secondary">Cancelar</a>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <form action="index.php?vista=admin_guardar_nuevo_evento" method="POST" enctype="multipart/form-data">
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Título del Evento</label>
                        <input type="text" name="titulo" class="form-control" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Categoría</label>
                        <select name="categoria" class="form-select" required>
                            <option value="">Seleccione una...</option>
                            <?php foreach ($categorias as $cat): ?>
                                <option value="<?= $cat['id_categoria'] ?>"><?= $cat['nombre_categoria'] ?? $cat['id_categoria'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="4" required></textarea>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Fecha</label>
                        <input type="date" name="fecha" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Hora</label>
                        <input type="time" name="hora" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Ubicación</label>
                        <input type="text" name="ubicacion" class="form-control" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Imagen del Evento</label>
                    <input type="file" name="imagen" class="form-control" accept="image/*">
                </div>

                <div class="alert alert-info">
                    ℹ️ <strong>Nota:</strong> Al ser administrador, este evento se publicará automáticamente con estado <strong>Aprobado</strong>.
                </div>

                <button type="submit" class="btn btn-primary w-100 btn-lg">Publicar Evento</button>
            </form>
        </div>
    </div>
</div>