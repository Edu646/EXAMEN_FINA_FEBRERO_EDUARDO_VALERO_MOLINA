<?php

namespace Repositories;

use Models\Medico;
use PDO;
use PDOException;

class MedicoRepository {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getAll(): array {
        try {
            $stmt = $this->pdo->query("SELECT m.*, e.nombre as especialidad_nombre 
                                       FROM medicos m 
                                       JOIN especialidades e ON m.especialidad_id = e.id");
            $medicos = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $medicos[] = Medico::fromArray($row);
            }
            return $medicos;
        } catch (PDOException $e) {
            throw new \Exception("Error al obtener los médicos: " . $e->getMessage());
        }
    }

    public function add(Medico $medico): bool {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO medicos (nombre, apellidos, especialidad_id) 
                                         VALUES (:nombre, :apellidos, :especialidad_id)");
            return $stmt->execute([
                ':nombre' => $medico->getNombre(),
                ':apellidos' => $medico->getApellidos(), // Corregido aquí
                ':especialidad_id' => $medico->getEspecialidadId()
            ]);
        } catch (PDOException $e) {
            throw new \Exception("Error al añadir médico: " . $e->getMessage());
        }
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM medicos WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$row) {
            return null;
        }
        
        return new Medico(
            $row['id'],
            $row['nombre'],
            $row['apellidos'],
            $row['especialidad_id'],
            $row['email'],
            $row['telefono'],
            $row['disponible']
        );
    }
}
