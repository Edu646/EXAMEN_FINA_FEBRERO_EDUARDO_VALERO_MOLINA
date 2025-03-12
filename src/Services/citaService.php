<?php

namespace Services;

use Models\Cita;
use Repositories\CitaRepository;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class CitaService {
    private $citaRepository;

    public function __construct(CitaRepository $citaRepository) {
        $this->citaRepository = $citaRepository;
    }

    public function getAllCitas(): array {
        return $this->citaRepository->getAll();
    }

    public function addCita(Cita $cita, $pacienteCorreo, $pacienteNombre, $aseguradora): bool {
        $success = $this->citaRepository->add($cita);
        if ($success) {
            $this->enviarCorreoConfirmacion($pacienteCorreo, $pacienteNombre, $cita, $aseguradora);
        }
        return $success;
    }

    private function enviarCorreoConfirmacion($correo, $nombre, Cita $cita, $aseguradora) {
        $pdfContent = $this->generarPDFCita($cita, $aseguradora);
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.example.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'tuemail@example.com';
            $mail->Password = 'tupassword';
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('clinica@example.com', 'Clinica');
            $mail->addAddress($correo, $nombre);
            $mail->Subject = 'Confirmación de Cita Médica';
            $mail->Body = 'Estimado ' . $nombre . ', adjuntamos su cita médica en PDF.';
            $mail->addStringAttachment($pdfContent, 'Cita.pdf');

            $mail->send();
        } catch (Exception $e) {
            throw new \Exception("Error al enviar el correo: " . $mail->ErrorInfo);
        }
    }

    private function generarPDFCita(Cita $cita, $aseguradora) {
        $pdf = new \TCPDF();
        $pdf->AddPage();
        $pdf->SetFont('Helvetica', '', 12);
        $pdf->Cell(0, 10, 'Confirmación de Cita Médica', 0, 1, 'C');
        $pdf->Ln(10);
        $pdf->Cell(0, 10, 'Fecha: ' . $cita->getFecha(), 0, 1);
        $pdf->Cell(0, 10, 'Hora: ' . $cita->getHora(), 0, 1);
        $pdf->Cell(0, 10, 'Especialidad: ' . $cita->getEspecialidadId(), 0, 1);
        $pdf->Cell(0, 10, 'Médico: ' . $cita->getMedicoId(), 0, 1);
        $pdf->Cell(0, 10, 'Servicios Adicionales: ' . $cita->getServiciosAdicionales(), 0, 1);
        
        if ($aseguradora) {
            $pdf->Cell(0, 10, 'Pago: Cubierto por aseguradora', 0, 1);
        } else {
            $pdf->Cell(0, 10, 'Pago: Aplicable según tarifa', 0, 1);
        }
        
        return $pdf->Output('', 'S');
    }
}
