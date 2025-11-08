<?php
session_start();
// require_once $_SERVER['DOCUMENT_ROOT'] . '/Essalud/vendor/autoload.php';
require_once __DIR__ . '/../../vendor/autoload.php';
include 'referencia/conexion.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $mes = $_POST['mes'];
    $anio = $_POST['anio'];

    $sql = "SELECT c.codigo_autogenerado AS codigo, p.nombre, p.n_documento AS dni, s_origen.codigo AS serv_origen, s_destino.codigo AS serv_destino, c.f_cita, c.costo, c.f_emicion_cita AS emision, c.id_aconpanante FROM cita c INNER JOIN referencia r ON c.id_referencias = r.id INNER JOIN pacientes p ON r.id_pas = p.id_paciente INNER JOIN servicios s_origen ON r.serv_origen = s_origen.id INNER JOIN servicios s_destino ON r.serv_destino = s_destino.id WHERE c.mes_relacion = ? AND c.anio_relacion = ? AND c.agrupado = 0;";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ii', $mes, $anio);
    $stmt->execute();
    $result = $stmt->get_result();
    $pdf = new TCPDF();
    $pdf->SetCreator(PDF_CREATOR);
    $pdf->SetAuthor('Essalud');
    $pdf->SetTitle('Reporte de Vales desagrupados');
    $pdf->SetMargins(5, 10, 5);
    $pdf->AddPage('L');
    // $azulMarino = array(28, 40, 81);
    $azulMarino = array(8, 61, 85);

    $grisTexto = array(88, 89, 91);
    $pdf->SetFont('helvetica', 'B', 18);
    $pdf->SetTextColor($azulMarino[0], $azulMarino[1], $azulMarino[2]);
    $pdf->Cell(0, 10, 'REPORTE DE VALES DESAGRUPADOS', 0, 1, 'C');
    $pdf->SetFont('helvetica', '', 10);
    $pdf->SetTextColor($grisTexto[0], $grisTexto[1], $grisTexto[2]);
    $pdf->Cell(70, 5, '', 0, 0);
    $pdf->Cell(0, 5, 'Responsable: ' . $_SESSION['nombre_completo'], 0, 1, 'R');
    $pdf->Cell(70, 5, '', 0, 0);
    $pdf->Cell(0, 5, 'Fecha de Generación: ' . date('d/m/Y'), 0, 1, 'R');
    $pdf->Cell(70, 5, '', 0, 0);
    $pdf->Cell(0, 5, 'Periodo: ' . $mes . '/' . $anio, 0, 1, 'R');
    $pdf->SetLineWidth(0.2);
    $pdf->SetDrawColor($azulMarino[0], $azulMarino[1], $azulMarino[2]);
    $pdf->Line(15, 35, 290, 35);
    $pdf->Ln(10);
    $pdf->SetFont('helvetica', 'B', 10);
    $pdf->SetFillColor($azulMarino[0], $azulMarino[1], $azulMarino[2]);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->Cell(25, 8, 'Código', 1, 0, 'C', true);
    $pdf->Cell(20, 8, 'DNI', 1, 0, 'C', true);
    $pdf->Cell(70, 8, 'Nombre', 1, 0, 'C', true);
    $pdf->Cell(35, 8, 'Servicio Origen', 1, 0, 'C', true);
    $pdf->Cell(35, 8, 'Servicio Destino', 1, 0, 'C', true);
    $pdf->Cell(10, 8, 'P/A', 1, 0, 'C', true);
    $pdf->Cell(30, 8, 'Fecha Cita', 1, 0, 'C', true);
    $pdf->Cell(30, 8, 'F. Emisión', 1, 0, 'C', true);
    $pdf->Cell(30, 8, 'Costo', 1, 1, 'C', true);
    $pdf->SetTextColor($grisTexto[0], $grisTexto[1], $grisTexto[2]);
    $pdf->SetFont('helvetica', '', 9);
    $totalValor = 0;
    while ($row = $result->fetch_assoc()) {
        $pdf->Cell(25, 7, $row['codigo'], 1, 0, 'C');
        $pdf->Cell(20, 7, $row['dni'], 1, 0, 'C');
        $pdf->Cell(70, 7, $row['nombre'], 1, 0, 'C');
        $pdf->Cell(35, 7, $row['serv_origen'], 1, 0, 'C');
        $pdf->Cell(35, 7, $row['serv_destino'], 1, 0, 'C');
        $pdf->Cell(10, 7, $row['id_aconpanante'] ? 'P' : '', 1, 0, 'C');
        $pdf->Cell(30, 7, date('d/m/Y', strtotime($row['f_cita'])), 1, 0, 'C');
        $pdf->Cell(30, 7, date('d/m/Y', strtotime($row['emision'])), 1, 0, 'C');
        $pdf->Cell(30, 7, 'S/ ' . number_format($row['costo'], 2), 1, 1, 'C');
        $totalValor += $row['costo'];
    }
    $pdf->Ln(5);
    $pdf->SetFont('helvetica', 'B', 11);
    $pdf->SetTextColor($azulMarino[0], $azulMarino[1], $azulMarino[2]);
    $pdf->Cell(245, 8, 'Total:', 0, 0, 'R');
    $pdf->Cell(30, 8, 'S/ ' . number_format($totalValor, 2), 0, 1, 'R');
    $currentY = $pdf->GetY();
    $pageHeight = $pdf->getPageHeight();
    $footerHeight = 20;
    if ($currentY > ($pageHeight - $footerHeight - 30)) {
        $pdf->AddPage('L');
    }
    $pdf->SetY($pageHeight - $footerHeight);
    $pdf->SetFont('helvetica', 'I', 8);
    $pdf->SetTextColor($grisTexto[0], $grisTexto[1], $grisTexto[2]);
    $pdf->Cell(0, 10, 'Documento generado automáticamente por el sistema de gestión de citas', 0, 1, 'C');
    $pdf->Line(15, $pdf->GetY(), 290, $pdf->GetY());
    $pdf->Output('reporte_citas_' . $mes . '_' . $anio . '.pdf', 'I');
    $stmt->close();
}
