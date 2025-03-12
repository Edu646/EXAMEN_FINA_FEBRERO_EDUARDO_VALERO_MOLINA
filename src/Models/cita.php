<?php

namespace Models;

class Cita {
    private $id;
    private $pacienteId;
    private $medicoId;
    private $especialidadId;
    private $fecha;
    private $hora;
    private $serviciosAdicionales;

    public function __construct($id, $pacienteId, $medicoId, $especialidadId, $fecha, $hora, $serviciosAdicionales) {
        $this->id = $id;
        $this->pacienteId = $pacienteId;
        $this->medicoId = $medicoId;
        $this->especialidadId = $especialidadId;
        $this->fecha = $fecha;
        $this->hora = $hora;
        $this->serviciosAdicionales = $serviciosAdicionales;
    }

    public static function fromArray(array $data) {
        return new self(
            $data['id'] ?? null,
            $data['paciente_id'] ?? null,
            $data['medico_id'] ?? null,
            $data['especialidad_id'] ?? null,
            $data['fecha'] ?? '',
            $data['hora'] ?? '',
            $data['servicios_adicionales'] ?? ''
        );
    }

    // Getters
    public function getId() { return $this->id; }
    public function getPacienteId() { return $this->pacienteId; }
    public function getMedicoId() { return $this->medicoId; }
    public function getEspecialidadId() { return $this->especialidadId; }
    public function getFecha() { return $this->fecha; }
    public function getHora() { return $this->hora; }
    public function getServiciosAdicionales() { return $this->serviciosAdicionales; }

    // Setters
    public function setId($id) { $this->id = $id; }
    public function setPacienteId($pacienteId) { $this->pacienteId = $pacienteId; }
    public function setMedicoId($medicoId) { $this->medicoId = $medicoId; }
    public function setEspecialidadId($especialidadId) { $this->especialidadId = $especialidadId; }
    public function setFecha($fecha) { $this->fecha = $fecha; }
    public function setHora($hora) { $this->hora = $hora; }
    public function setServiciosAdicionales($serviciosAdicionales) { $this->serviciosAdicionales = $serviciosAdicionales; }

    public function toArray() {
        return [
            'id' => $this->id,
            'paciente_id' => $this->pacienteId,
            'medico_id' => $this->medicoId,
            'especialidad_id' => $this->especialidadId,
            'fecha' => $this->fecha,
            'hora' => $this->hora,
            'servicios_adicionales' => $this->serviciosAdicionales,
        ];
    }
}
