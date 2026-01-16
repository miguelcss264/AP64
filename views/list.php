<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Censo de Criaturas</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        .danger-low { background: #e8f5e9; }
        .danger-mid { background: #fff3e0; }
        .danger-high { background: #ffebee; }
        .alert { background: #e3f2fd; padding: 10px; margin-bottom: 12px; }
    </style>
</head>
<body>
    <h1>Censo de Criaturas</h1>

    <?php if (!empty($flashSonido)): ?>
        <div class="alert">Sonido registrado: <strong><?= htmlspecialchars($flashSonido) ?></strong></div>
    <?php endif; ?>

    <a href="index.php?action=create">+ Avistamiento (Registrar)</a>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Especie</th>
                <th>Tipo</th>
                <th>Atributo Especial</th>
                <th>Peligrosidad</th>
                <th>Salud</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($criaturas)): ?>
            <tr><td colspan="7">No hay criaturas registradas.</td></tr>
        <?php endif; ?>
        <?php foreach ($criaturas as $id => $c): ?>
            <?php
                $class = 'danger-low';
                if ($c['peligrosidad'] >= 8) $class = 'danger-high';
                elseif ($c['peligrosidad'] >= 5) $class = 'danger-mid';

                $especial = '';
                if ($c['tipo'] === 'voladora') $especial = "Envergadura: {$c['envergadura']} m";
                if ($c['tipo'] === 'marina') $especial = "Profundidad: {$c['profundidad']} m";
                if ($c['tipo'] === 'terrestre') $especial = "Terreno: {$c['terreno']}";
            ?>
            <tr class="<?= $class ?>">
                <td><?= htmlspecialchars($c['nombre']) ?></td>
                <td><?= htmlspecialchars($c['especie']) ?></td>
                <td><?= htmlspecialchars($c['tipo']) ?></td>
                <td><?= htmlspecialchars($especial) ?></td>
                <td><?= htmlspecialchars($c['peligrosidad']) ?></td>
                <td><?= htmlspecialchars($c['salud']) ?></td>
                <td>
                    <a href="index.php?action=edit&id=<?= $id ?>">Sanación</a> |
                    <a href="index.php?action=delete&id=<?= $id ?>" onclick="return confirm('¿Liberar criatura?')">Liberación</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>