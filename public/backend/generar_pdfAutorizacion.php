<?php

// require_once URL_SITE . '/vendor/autoload.php';
require_once __DIR__ . '/../../vendor/autoload.php';

require "conexion.php"; 

use Dompdf\Dompdf;
use Dompdf\Options;

if (isset($_POST['id'])) {
    $id = $_POST['id'];

    $sql_autorizacion = "SELECT a.id_paciente, a.fecha_desde, a.fecha_hasta, a.motivo, a.observaciones, a.id_cie, a.pdf_generado, a.codigo_autorizacion
                         FROM autorizaciones a WHERE a.id = ?";
    if ($stmt = $conn->prepare($sql_autorizacion)) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result_autorizacion = $stmt->get_result();

        if ($result_autorizacion->num_rows > 0) {
            $row_autorizacion = $result_autorizacion->fetch_assoc();
            $id_paciente = $row_autorizacion['id_paciente'];
            $fecha_desde = $row_autorizacion['fecha_desde'];
            $fecha_hasta = $row_autorizacion['fecha_hasta'];
            $motivo = $row_autorizacion['motivo'];
            $observaciones = $row_autorizacion['observaciones'];
            $id_cie = $row_autorizacion['id_cie'];
            $pdf_generado = $row_autorizacion['pdf_generado'];
            $codigo_autogenerado = $row_autorizacion['codigo_autorizacion'];

            $pdf_generado++;
            $sql_update_pdf = "UPDATE autorizaciones SET pdf_generado = ? WHERE id = ?";
            if ($stmt_update = $conn->prepare($sql_update_pdf)) {
                $stmt_update->bind_param("ii", $pdf_generado, $id);
                $stmt_update->execute();
            }

            $sql_paciente = "
                SELECT p.nombre, p.sexo, p.telefono, p.direccion, u.ubigeo, c.nombre_condicion, p.n_documento, p.fecha_nacimiento 
                FROM pacientes p 
                JOIN ubicaciones u ON p.ubicacion_id = u.id 
                JOIN condicion c ON p.id_condicion = c.id_condicion 
                WHERE p.id_paciente = ?";

            if ($stmt_paciente = $conn->prepare($sql_paciente)) {
                $stmt_paciente->bind_param("i", $id_paciente);
                $stmt_paciente->execute();
                $result_paciente = $stmt_paciente->get_result();

                if ($result_paciente->num_rows > 0) {
                    $row_paciente = $result_paciente->fetch_assoc();

                    $sql_diagnostico = "SELECT d.clave, d.descripcion 
                                        FROM diagnosticoscie10 d 
                                        WHERE d.id = ?";
                    if ($stmt_diagnostico = $conn->prepare($sql_diagnostico)) {
                        $stmt_diagnostico->bind_param("i", $id_cie);
                        $stmt_diagnostico->execute();
                        $result_diagnostico = $stmt_diagnostico->get_result();

                        if ($result_diagnostico->num_rows > 0) {
                            $row_diagnostico = $result_diagnostico->fetch_assoc();
                            $clave_diagnostico = $row_diagnostico['clave'];
                            $descripcion_diagnostico = $row_diagnostico['descripcion'];

                            $dompdf = new Dompdf();
                            $options = new Options();
                            $options->set('isHtml5ParserEnabled', true);
                            $options->set('isPhpEnabled', true);
                            $dompdf->setOptions($options);

                            $html = '
                            <html>
                            <head>
                                <style>
                                    @page {
                                        margin: 1.5cm 1.5cm 1.5cm 1.5cm;
                                    }
                                    body {
                                        font-family: "Helvetica", "Arial", sans-serif;
                                        color: #2c3e50;
                                        line-height: 1.4;
                                        padding: 10px;
                                        display: flex;
                                        flex-direction: column;
                                        justify-content: space-between;
                                        height: 100vh;
                                    }
                                    .content {
                                        display: flex;
                                        flex-direction: column;
                                        justify-content: flex-start;
                                        align-items: center;
                                        width: 100%;
                                        max-width: 800px;
                                        margin: 0 auto;
                                    }
                                    .header {
                                        text-align: center;
                                        margin-bottom: 15px;
                                        border-bottom: 2px solid #3498db;
                                        padding-bottom: 5px;
                                    }
                                    .header h1 {
                                        color: #2980b9;
                                        font-size: 20px;
                                        margin: 0;
                                        padding: 5px 0;
                                        text-transform: uppercase;
                                        letter-spacing: 2px;
                                    }
                                    .section {
                                        width: 100%;
                                        background: white;
                                        border-radius: 8px;
                                        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
                                        padding: 15px;
                                        margin-bottom: 15px;
                                    }
                                    .section-title {
                                        color: #3498db;
                                        font-size: 14px;
                                        margin-bottom: 10px;
                                        padding-bottom: 5px;
                                        border-bottom: 1px solid #e0e0e0;
                                    }
                                    table {
                                        width: 100%;
                                        border-collapse: separate;
                                        border-spacing: 0 4px;
                                    }
                                    th {
                                        text-align: left;
                                        color: #7f8c8d;
                                        font-weight: normal;
                                        padding: 4px 6px;
                                        width: 40%;
                                        font-size: 12px;
                                    }
                                    td {
                                        padding: 4px 6px;
                                        background: #f8f9fa;
                                        border-radius: 4px;
                                        color: #2c3e50;
                                        font-size: 12px;
                                    }
                                    .footer {
                                        text-align: center;
                                        margin-top: 15px;
                                        padding-top: 10px;
                                        border-top: 1px solid #e0e0e0;
                                        color: #7f8c8d;
                                        font-size: 10px;
                                    }
                                    .important-note {
                                        background: #e8f4f8;
                                        padding: 8px 10px;
                                        border-radius: 4px;
                                        margin-top: 15px;
                                        font-size: 10px;
                                        color: #2980b9;
                                        text-align: center;
                                    }
                                </style>
                            </head>
                            <body>
                                <div class="content">
                                    <div class="header">
                                        <h1>Autorización con Acompañante</h1>
                                        <p>Autorización generado ' . $pdf_generado . ' veces.</p>
                                        <p>N° ' . $codigo_autogenerado . '</p>


                                    </div>
                                    <div class="section">
                                        <div class="section-title">Información del Paciente</div>
                                        <table>
                                            <tr><th>Paciente</th><td>' . htmlspecialchars($row_paciente['nombre']) . '</td></tr>
                                            <tr><th>DNI</th><td>' . htmlspecialchars($row_paciente['n_documento']) . '</td></tr>
                                            <tr><th>Fecha de Nacimiento</th><td>' . htmlspecialchars($row_paciente['fecha_nacimiento']) . '</td></tr>
                                            <tr><th>Dirección</th><td>' . htmlspecialchars($row_paciente['direccion']) . '</td></tr>
                                            <tr><th>Condición</th><td>' . htmlspecialchars($row_paciente['nombre_condicion']) . '</td></tr>
                                            <tr><th>Ubigeo</th><td>' . htmlspecialchars($row_paciente['ubigeo']) . '</td></tr>
                                        </table>
                                    </div>
                                    <div class="section">
                                        <div class="section-title">Información de la Autorización</div>
                                        <table>
                                            <tr><th>Fecha Desde</th><td>' . htmlspecialchars($fecha_desde) . '</td></tr>
                                            <tr><th>Fecha Hasta</th><td>' . htmlspecialchars($fecha_hasta) . '</td></tr>
                                            <tr><th>Motivo</th><td>' . htmlspecialchars($motivo) . '</td></tr>
                                            <tr><th>Observaciones</th><td>' . htmlspecialchars($observaciones) . '</td></tr>
                                        </table>
                                    </div>
                                    <div class="section">
                                        <div class="section-title">Diagnóstico</div>
                                        <table>
                                            <tr><th>Clave Diagnóstico</th><td>' . htmlspecialchars($clave_diagnostico) . '</td></tr>
                                            <tr><th>Diagnóstico</th><td>' . htmlspecialchars($descripcion_diagnostico) . '</td></tr>
                                        </table>
                                    </div>
                                    <div class="footer">
                                        <p>Este es un documento generado automáticamente.</p>
                                    </div>
                                </div>
                            </body>
                            </html>';

                            $dompdf->loadHtml($html);
                            $dompdf->render();

                            $dompdf->stream('datos_paciente_' . $id_paciente . '.pdf', array('Attachment' => 0));
                        } else {
                            echo "No se encontró el diagnóstico con el ID proporcionado.";
                        }
                    } else {
                        echo "Error en la consulta del diagnóstico: " . $conn->error;
                    }
                } else {
                    echo "No se encontró el paciente con el ID proporcionado.";
                }
            } else {
                echo "Error en la consulta del paciente: " . $conn->error;
            }
        } else {
            echo "No se encontró la autorización con el ID proporcionado.";
        }
    } else {
        echo "Error en la consulta de autorización: " . $conn->error;
    }
} else {
}

$conn->close();
