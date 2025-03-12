<?php 

namespace Controllers;

use Services\MedicoService;
use Services\EspService;
use Repositories\MedicoRepository;
use Repositories\EspRepository;
use Lib\Pages;
use Lib\Database;
use Models\Medico;
use PDO;
use Exception;

class MedicoController {
    private $medicoService;
    private $EspService;
    private $pages;

    public function __construct() {
        $db = new Database();
        $pdo = $db->getConnection();
        
        $medicoRepository = new MedicoRepository($pdo);
        $this->medicoService = new MedicoService($medicoRepository);
        
        $EspRepository = new EspRepository($pdo);
        $this->EspService = new EspService($EspRepository);
        
        $this->pages = new Pages();
    }

    public function verMedicos() {
        $medicos = $this->medicoService->getAllMedicos();
        $this->pages->render('Medico/VerMedicos', ['medicos' => $medicos]);
    }

    public function crearMedico() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $nombre = $_POST['nombre'] ?? '';
                $apellidos = $_POST['apellidos'] ?? '';
                $especialidadId = $_POST['especialidad_id'] ?? '';

                if (empty($nombre) || empty($apellidos) || empty($especialidadId)) {
                    throw new Exception("Todos los campos son obligatorios");
                }

                $medico = new Medico(null, $nombre, $apellidos, $especialidadId);
                $this->medicoService->addMedico($medico);

                header('Location: /');
                exit();
            } catch (Exception $e) {
                $especialidades = $this->EspService->getAll();
                $this->pages->render('Medico/crearMedico', ['error' => $e->getMessage(), 'especialidades' => $especialidades]);
            }
        } else {
            $especialidades = $this->EspService->getAll();
            $this->pages->render('Medico/crearMedico', ['especialidades' => $especialidades]);
        }
    }
}