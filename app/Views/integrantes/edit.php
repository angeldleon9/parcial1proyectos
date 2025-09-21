<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Integrante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h1>Editar integrante</h1>

    <?php if(session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach(session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('/public/integrantes/update/'.$integrante['integrante_id']) ?>" method="post" novalidate>
        <?= csrf_field() ?>

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="nombre" name="nombre" value="<?= old('nombre', $integrante['nombre']) ?>" maxlength="50" required>
        </div>

        <div class="mb-3">
            <label for="apellido" class="form-label">Apellido <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="apellido" name="apellido" value="<?= old('apellido', $integrante['apellido']) ?>" maxlength="50" required>
        </div>

        <div class="mb-3">
            <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento <span class="text-danger">*</span></label>
            <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" value="<?= old('fecha_nacimiento', $integrante['fecha_nacimiento']) ?>" required>
        </div>

        <div class="mb-3">
            <label for="fecha_muerte" class="form-label">Fecha de Muerte</label>
            <input type="date" class="form-control" id="fecha_muerte" name="fecha_muerte" value="<?= old('fecha_muerte', $integrante['fecha_muerte']) ?>">
        </div>

        <div class="mb-3">
            <label for="web_oficial" class="form-label">Web Oficial</label>
            <input type="url" class="form-control" id="web_oficial" name="web_oficial" value="<?= old('web_oficial', $integrante['web_oficial']) ?>" placeholder="https://ejemplo.com">
        </div>

        <div class="mb-3">
            <label for="pais_nacimiento" class="form-label">País de Nacimiento <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="pais_nacimiento" name="pais_nacimiento" value="<?= old('pais_nacimiento', $integrante['pais_nacimiento']) ?>" maxlength="50" required>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="<?= base_url('integrantes') ?>" class="btn btn-secondary ms-2">Cancelar</a>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
