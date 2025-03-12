<?php
namespace Controllers;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;
use Services\CitaService;
use Services\MedicoService;
use Services\EspService;
use Repositories\CitaRepository;
use Repositories\MedicoRepository;
use Repositories\EspRepository;
use Lib\Pages;
use Lib\Database;
use Models\Cita;
use Exception;

class CitaController {
    private $citaService;
    private $medicoService;
    private $espService;
    private $pages;

    public function __construct() {
        $db = new Database();
        $pdo = $db->getConnection();
        
        $citaRepository = new CitaRepository($pdo);
        $medicoRepository = new MedicoRepository($pdo);
        $especialidadRepository = new EspRepository($pdo);
        
        $this->citaService = new CitaService($citaRepository);
        $this->medicoService = new MedicoService($medicoRepository);
        $this->espService = new EspService($especialidadRepository);
        
        $this->pages = new Pages();
    }
    
    public function pedirCita() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $pacienteId = $_SESSION['usuario_id'] ?? null;
                $pacienteCorreo = $_SESSION['email'] ?? ($_POST['email'] ?? '');
                $pacienteNombre = $_SESSION['nombre'] ?? ($_POST['nombre'] ?? '');
                
                $especialidadId = $_POST['especialidad_id'] ?? '';
                $medicoId = $_POST['medico_id'] ?? '';
                $fecha = $_POST['fecha'] ?? '';
                $hora = $_POST['hora'] ?? '';
                $serviciosAdicionales = $_POST['servicios_adicionales'] ?? '';
                $aseguradora = isset($_POST['aseguradora']);
                
                if (empty($especialidadId) || empty($medicoId) || empty($fecha) || empty($hora) || empty($pacienteCorreo) || empty($pacienteNombre)) {
                    throw new Exception("Todos los campos son obligatorios");
                }
                
                // Crear la cita
                $cita = new Cita(null, $pacienteId, $medicoId, $especialidadId, $fecha, $hora, $serviciosAdicionales);
                
                var_dump($cita); // Debug
                $this->citaService->addCita($cita, $pacienteCorreo, $pacienteNombre, $aseguradora);
                echo "Cita guardada correctamente";
                
                // Enviar correo de confirmación
                $this->enviarCorreoConfirmacion($pacienteCorreo, $pacienteNombre, $cita);
                
                header('Location: /');
                exit();
            } catch (Exception $e) {
                error_log("Error en pedirCita: " . $e->getMessage());
                $especialidades = $this->espService->getAll();
                $medicos = $this->medicoService->getAllMedicos();
                $this->pages->render('Cita/PedirCita', [
                    'error' => $e->getMessage(),
                    'especialidades' => $especialidades,
                    'medicos' => $medicos
                ]);
            }
        } else {
            $especialidades = $this->espService->getAll();
            $medicos = $this->medicoService->getAllMedicos();
            $this->pages->render('Cita/PedirCita', [
                'especialidades' => $especialidades,
                'medicos' => $medicos
            ]);
        }
    }
    
    private function enviarCorreoConfirmacion($pacienteCorreo, $pacienteNombre, $cita) {
        $mail = new PHPMailer(true);
        
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.mailtrap.io';
            $mail->SMTPAuth = true;
            $mail->Username = '828a04b69cf388';
            $mail->Password = 'd5c6c03cad7d30';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;
            $mail->SMTPDebug = 2; // Debug
            
            $mail->setFrom('clinica@ejemplo.com', 'Cita Médica');
            $mail->addAddress($pacienteCorreo, $pacienteNombre);
            
            $especialidad = $this->espService->getById($cita->getEspecialidadId());
            $medico = $this->medicoService->getMedicoById($cita->getMedicoId());
            
            $mail->isHTML(true);
            $mail->Subject = 'Confirmación de Cita Médica';
            $mail->Body = "Estimado $pacienteNombre, su cita médica ha sido confirmada.<br>" .
                           "Detalles de la cita:<br>" .
                           "Especialidad: " . ($especialidad ? $especialidad->getNombre() : 'No disponible') . "<br>" .
                           "Médico: " . ($medico ? $medico->getNombre() : 'No disponible') . "<br>" .
                           "Fecha: " . $cita->getFecha() . "<br>" .
                           "Hora: " . $cita->getHora() . "<br>" .
                           "Servicios adicionales: " . $cita->getServiciosAdicionales() . "<br>";
    
            if (!$mail->send()) {
                error_log("Error al enviar el correo: " . $mail->ErrorInfo);
                throw new Exception("Error al enviar el correo de confirmación");
            } else {
                echo "Correo enviado correctamente";
            }
            exit();
        } catch (PHPMailerException $e) {
            error_log("Error de PHPMailer: {$mail->ErrorInfo}");
            throw new Exception("Error al enviar el correo de confirmación");
        } catch (Exception $e) {
            error_log("Error general: {$e->getMessage()}");
            throw new Exception("Error general al enviar el correo de confirmación");
        }
    }
}
