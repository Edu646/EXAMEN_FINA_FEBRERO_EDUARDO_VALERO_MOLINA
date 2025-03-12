<?php

namespace Repositories;

use Models\Cita;
use PDO;
use PDOException;

class CitaRepository {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getAll(): array {
        try {
            $stmt = $this->pdo->query("SELECT * FROM citas");
            $citas = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $citas[] = Cita::fromArray($row);
            }
            return $citas;
        } catch (PDOException $e) {
            throw new \Exception("Error al obtener las citas: " . $e->getMessage());
        }
    }

    public function add(Cita $cita): bool {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO citas (paciente_id, medico_id, especialidad_id, fecha, hora, servicios_adicionales) VALUES (:paciente_id, :medico_id, :especialidad_id, :fecha, :hora, :servicios_adicionales)");
            return $stmt->execute([
                ':paciente_id' => $cita->getPacienteId(),
                ':medico_id' => $cita->getMedicoId(),
                ':especialidad_id' => $cita->getEspecialidadId(),
                ':fecha' => $cita->getFecha(),
                ':hora' => $cita->getHora(),
                ':servicios_adicionales' => $cita->getServiciosAdicionales()
            ]);
        } catch (PDOException $e) {
            throw new \Exception("Error al añadir la cita: " . $e->getMessage());
        }
    }
}
