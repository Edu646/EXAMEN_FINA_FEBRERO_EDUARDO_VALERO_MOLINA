<!-- PedirCita.php -->

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedir Cita Médica</title>
    <link rel="stylesheet" href="path/to/your/css/styles.css">
</head>
<body>

<h2>Pedir Cita Médica</h2>

<?php if (isset($error)): ?>
    <div class="error">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<form method="POST" action="crearc">
    <label for="especialidad">Especialidad</label>
    <select name="especialidad_id" id="especialidad">
        <?php foreach ($especialidades as $especialidad): ?>
            <option value="<?= $especialidad->getId() ?>"><?= htmlspecialchars($especialidad->getNombre()) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="medico">Médico</label>
    <select name="medico_id" id="medico">
        <?php foreach ($medicos as $medico): ?>
            <option value="<?= $medico->getId() ?>"><?= htmlspecialchars($medico->getNombre()) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="fecha">Fecha</label>
    <input type="date" name="fecha" id="fecha" required>

    <label for="hora">Hora</label>
    <input type="time" name="hora" id="hora" required>

    <label for="servicios_adicionales">Servicios Adicionales</label>
    <textarea name="servicios_adicionales" id="servicios_adicionales"></textarea>

    <label for="aseguradora">¿Tienes aseguradora?</label>
    <input type="checkbox" name="aseguradora" id="aseguradora">

    <button type="submit">Solicitar Cita</button>
</form>

</body>
</html>
