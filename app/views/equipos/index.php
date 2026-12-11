<h1>Listado de Equipos</h1>

<div class="actions">
    <a href="<?= BASE_URL ?>?controller=Equipos&action=crear" class="btn">+ Nuevo Equipo</a>
    <form action="<?= BASE_URL ?>" method="GET" class="inline-form">
        <input type="hidden" name="controller" value="Equipos">
        <input type="hidden" name="action" value="index">
        <input type="text" name="q" value="<?= e($busqueda ?? '') ?>" placeholder="Buscar por nombre o ciudad...">
        <button type="submit" class="btn">Buscar</button>
        <?php if (!empty($busqueda)): ?>
            <a href="<?= BASE_URL ?>?controller=Equipos&action=index" class="btn btn-secondary">Limpiar</a>
        <?php endif; ?>
    </form>
</div>

<?php if (empty($equipos)): ?>
    <?php if (!empty($busqueda)): ?>
        <p class="text-center">No se encontraron equipos que coincidan con "<?= e($busqueda) ?>".</p>
    <?php else: ?>
        <p class="text-center">No hay equipos registrados aún.</p>
    <?php endif; ?>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Ciudad</th>
                <th>Año de Fundación</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($equipos as $equipo): ?>
                <tr>
                    <td><?= e($equipo['id']) ?></td>
                    <td><?= e($equipo['nombre']) ?></td>
                    <td><?= e($equipo['ciudad']) ?></td>
                    <td><?= e($equipo['fundacion'] ?? '-') ?></td>
                    <td>
                        <a href="<?= BASE_URL ?>?controller=Equipos&action=editar&id=<?= $equipo['id'] ?>" class="btn btn-secondary">Editar</a>
                                                <form action="<?= BASE_URL ?>?controller=Equipos&action=eliminar" method="POST" class="inline-form"
                              onsubmit="return confirm('¿Eliminar este equipo?');">
                            <?= csrfCampo() ?>
                            <input type="hidden" name="id" value="<?= $equipo['id'] ?>">
                            <button type="submit" class="btn btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
