<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Integrantes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h1 class="mb-4">Integrantes</h1>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <a href="<?= base_url('public/integrantes/create') ?>" class="btn btn-primary mb-3">Agregar nuevo integrante</a>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Fecha Nacimiento</th>
                    <th>Fecha Muerte</th>
                    <th>Web Oficial</th>
                    <th>País Nacimiento</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($integrantes) && is_array($integrantes)): ?>
                    <?php foreach($integrantes as $integrante): ?>
                        <tr>
                            <td><?= esc($integrante['integrante_id']) ?></td>
                            <td><?= esc($integrante['nombre']) ?></td>
                            <td><?= esc($integrante['apellido']) ?></td>
                            <td><?= esc($integrante['fecha_nacimiento']) ?></td>
                            <td><?= esc($integrante['fecha_muerte']) ?></td>
                            <td>
                                <?php if(!empty($integrante['web_oficial'])): ?>
                                    <a href="<?= esc($integrante['web_oficial']) ?>" target="_blank" rel="noopener noreferrer"><?= esc($integrante['web_oficial']) ?></a>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td><?= esc($integrante['pais_nacimiento']) ?></td>
                            <td>
                                <a href="<?= base_url('public/integrantes/edit/'.$integrante['integrante_id']) ?>" class="btn btn-sm btn-warning me-1">Editar</a>
                                <form action="<?= base_url('public/integrantes/delete/'.$integrante['integrante_id']) ?>" method="post" class="d-inline" onsubmit="return confirm('¿Seguro que deseas eliminar este integrante?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="8" class="text-center">No hay integrantes registrados.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
