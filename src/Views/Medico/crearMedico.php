<?php if (isset($error)) : ?>
    <p style="color: red;"><?= $error ?></p>
<?php endif; ?>

<h2>Crear Médico</h2>
<form action="crearm" method="POST">
    <label for="nombre">Nombre:</label>
    <input type="text" name="nombre" id="nombre" required>
    
    <label for="apellidos">Apellidos:</label>
    <input type="text" name="apellidos" id="apellidos" required>
    
    <label for="especialidad_id">Especialidad:</label>
    <select name="especialidad_id" id="especialidad_id" required>
        <option value="">Seleccione una especialidad</option>
        <?php foreach ($especialidades as $especialidad) : ?>
            <option value="<?= $especialidad->getId() ?>">
                <?= $especialidad->getNombre() ?>
            </option>
        <?php endforeach; ?>
    </select>
    
    <button type="submit">Crear Médico</button>
</form>
