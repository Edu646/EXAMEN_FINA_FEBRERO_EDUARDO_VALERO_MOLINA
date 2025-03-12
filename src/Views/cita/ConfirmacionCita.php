
<div class="container">
    <h1>Confirmación de Cita Médica</h1>

    <p>Gracias por solicitar su cita. Los detalles de su cita son los siguientes:</p>

    <ul>
        <li><strong>Nombre del paciente:</strong> <?php echo htmlspecialchars($pacienteNombre); ?></li>
        <li><strong>Especialidad:</strong> <?php echo htmlspecialchars($especialidadNombre); ?></li>
        <li><strong>Médico:</strong> <?php echo htmlspecialchars($medicoNombre); ?></li>
        <li><strong>Fecha:</strong> <?php echo htmlspecialchars($fecha); ?></li>
        <li><strong>Hora:</strong> <?php echo htmlspecialchars($hora); ?></li>
        <li><strong>Servicios adicionales:</strong> <?php echo htmlspecialchars($serviciosAdicionales); ?></li>
    </ul>

    <?php if ($aseguradora): ?>
        <p><strong>Pago:</strong> Cubierto por aseguradora</p>
    <?php else: ?>
        <p><strong>Pago:</strong> Aplicable según tarifa</p>
    <?php endif; ?>

    <p>Un correo con la confirmación de la cita ha sido enviado a <?php echo htmlspecialchars($pacienteCorreo); ?>.</p>
</div>
<?php $this->endblock(); ?>
