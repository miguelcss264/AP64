<?php
$isEdit = isset($criatura);
$action = $isEdit ? "update&id={$id}" : "store";
$title = $isEdit ? "Sanación (Actualizar)" : "Avistamiento (Registrar)";
$old = $old ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .error { color: #b00020; }
        .field { margin-bottom: 12px; }
        label { display: block; font-weight: bold; }
    </style>
</head>
<body>
    <h1><?= $title ?></h1>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?= htmlspecialchars($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="index.php?action=<?= $action ?>">
        <div class="field">
            <label>Nombre</label>
            <input type="text" name="nombre" value="<?= htmlspecialchars($old['nombre'] ?? $criatura['nombre'] ?? '') ?>" <?= $isEdit ? 'readonly' : '' ?>>
        </div>
        <div class="field">
            <label>Especie</label>
            <input type="text" name="especie" value="<?= htmlspecialchars($old['especie'] ?? $criatura['especie'] ?? '') ?>" <?= $isEdit ? 'readonly' : '' ?>>
        </div>

        <?php if (!$isEdit): ?>
        <div class="field">
            <label>Tipo de criatura</label>
            <select name="tipo" id="tipo">
                <option value="">Selecciona</option>
                <option value="voladora">Voladora</option>
                <option value="marina">Marina</option>
                <option value="terrestre">Terrestre</option>
            </select>
        </div>

        <div class="field" id="extra-voladora" style="display:none;">
            <label>Envergadura de alas (m)</label>
            <input type="text" name="envergadura" value="<?= htmlspecialchars($old['envergadura'] ?? '') ?>">
        </div>

        <div class="field" id="extra-marina" style="display:none;">
            <label>Profundidad máxima (m)</label>
            <input type="text" name="profundidad" value="<?= htmlspecialchars($old['profundidad'] ?? '') ?>">
        </div>

        <div class="field" id="extra-terrestre" style="display:none;">
            <label>Tipo de terreno</label>
            <input type="text" name="terreno" value="<?= htmlspecialchars($old['terreno'] ?? '') ?>">
        </div>
        <?php endif; ?>

        <div class="field">
            <label>Nivel de peligrosidad (1-10)</label>
            <input type="number" name="peligrosidad" min="1" max="10" value="<?= htmlspecialchars($old['peligrosidad'] ?? $criatura['peligrosidad'] ?? '') ?>">
        </div>
        <div class="field">
            <label>Estado de salud</label>
            <input type="text" name="salud" value="<?= htmlspecialchars($old['salud'] ?? $criatura['salud'] ?? '') ?>">
        </div>

        <button type="submit"><?= $isEdit ? 'Actualizar' : 'Registrar' ?></button>
        <a href="index.php">Volver</a>
    </form>

    <script>
        const tipo = document.getElementById('tipo');
        const voladora = document.getElementById('extra-voladora');
        const marina = document.getElementById('extra-marina');
        const terrestre = document.getElementById('extra-terrestre');

        function toggleExtra() {
            voladora.style.display = 'none';
            marina.style.display = 'none';
            terrestre.style.display = 'none';

            if (tipo.value === 'voladora') voladora.style.display = 'block';
            if (tipo.value === 'marina') marina.style.display = 'block';
            if (tipo.value === 'terrestre') terrestre.style.display = 'block';
        }

        if (tipo) {
            tipo.addEventListener('change', toggleExtra);
            toggleExtra();
        }
    </script>
</body>
</html>