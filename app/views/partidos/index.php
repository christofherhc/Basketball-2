<?php
/** @var array $equipos */
/** @var array $partidos */
/** @var int|null $equipoId */
?>
<h1>Listado de Partidos</h1>

<div class="actions">
    <a href="<?= BASE_URL ?>?controller=Partidos&action=crear" class="btn">+ Registrar Partido</a>
</div>

<form action="<?= BASE_URL ?>" method="GET" class="filtro-partidos">
    <input type="hidden" name="controller" value="Partidos">
    <input type="hidden" name="action" value="index">

    <div class="form-group">
        <label for="equipo_id">Filtrar por equipo</label>
        <select id="equipo_id" name="equipo_id" onchange="this.form.submit()">
            <option value="">-- Todos los equipos --</option>
            <?php foreach ($equipos as $equipo): ?>
                <option value="<?= (int)$equipo['id'] ?>" <?= ($equipoId ?? null) === (int)$equipo['id'] ? 'selected' : '' ?>>
                    <?= e($equipo['nombre']) ?> (<?= e($equipo['ciudad']) ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <button type="submit" class="btn">Filtrar</button>

    <?php if (!empty($equipoId)): ?>
        <a href="<?= BASE_URL ?>?controller=Partidos&action=index" class="btn btn-secondary">Limpiar filtro</a>
    <?php endif; ?>
</form>

<?php if (empty($partidos)): ?>
    <p class="text-center">
        <?= !empty($equipoId) ? 'No hay partidos registrados para el equipo seleccionado.' : 'No hay partidos registrados.' ?>
    </p>
<?php else: ?>
    <div class="tabla-scroll" role="region" aria-label="Partidos" tabindex="0">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Fecha</th>
                <th>Local</th>
                <th>Visitante</th>
                <th>Marcador</th>
                <th>Resultado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($partidos as $p): ?>
                <?php
                    $pl = (int)$p['puntos_local'];
                    $pv = (int)$p['puntos_visitante'];
                    if ($pl > $pv) {
                        $res = 'Gana Local';
                    } elseif ($pv > $pl) {
                        $res = 'Gana Visitante';
                    } else {
                        $res = 'Empate';
                    }
                ?>
                <tr>
                    <td><?= e($p['id']) ?></td>
                    <td><?= e($p['fecha']) ?></td>
                    <td><?= e($p['nombre_local']) ?></td>
                    <td><?= e($p['nombre_visitante']) ?></td>
                    <td><?= $pl ?> - <?= $pv ?></td>
                    <td><?= $res ?></td>
                    <td>
                        <a href="<?= BASE_URL ?>?controller=Partidos&action=editar&id=<?= (int)$p['id'] ?>" class="btn btn-secondary">Editar</a>
                        <form action="<?= BASE_URL ?>?controller=Partidos&action=eliminar" method="POST" class="inline-form"
                              onsubmit="return confirm('¿Eliminar este partido?');">
                            <?= csrfCampo() ?>
                            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                            <button type="submit" class="btn btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    </div>
<?php endif; ?>