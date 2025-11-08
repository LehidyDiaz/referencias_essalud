<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../config/config.php';
// const base_url = "http://localhost/Essalud/";
// require_once base_url. 'vendor/autoload.php';
// require_once $_SERVER['DOCUMENT_ROOT'] . '/Essalud/vendor/autoload.php';
// require_once $_SERVER['DOCUMENT_ROOT'] . '/Essalud/vendor/autoload.php';
require_once __DIR__ . '/../../vendor/autoload.php';

require "conexion.php"; 

use Dompdf\Dompdf;
use Dompdf\Options;


if (!isset($_POST['id_cita'])) {
    die('No se proporcionó un ID de cita.');
}

    $id_cita = $_POST['id_cita'];
    // Obtener la información de la cita
    $sql = "SELECT pdf_generado FROM cita WHERE id_cita = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_cita);
    $stmt->execute();
    $result = $stmt->get_result();
    $cita = $result->fetch_assoc();

    if (!$cita) {
        die('Cita no encontrada.');
    }

    // Determinar etiqueta (ORIGINAL o COPIA con número de copia)
    if ($cita['pdf_generado'] == 0) {
        $etiqueta = "ORIGINAL";
    } else {
        $etiqueta = "COPIA #" . $cita['pdf_generado'];
    }

    // Actualizar el contador de PDFs generados
    $sql_update = "UPDATE cita SET pdf_generado = pdf_generado + 1 WHERE id_cita = ?";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->bind_param("i", $id_cita);
    if (!$stmt_update->execute()) {
        die('Error al actualizar el contador de PDFs: ' . $conn->error);
    }

    $sql = "
        SELECT c.codigo_autogenerado, 
        c.cant_pasajes, 
        p.nombre AS nombre_paciente, 
        TIMESTAMPDIFF(YEAR, p.fecha_nacimiento, CURDATE()) AS edad_paciente, 
        p.sexo, 
        d.tipo_documento, 
        p.n_documento AS dni_paciente, 
        con.nombre_condicion,
        so.codigo AS codigo_servicioOrigen,
        so.descripcion AS nombre_servicioOrigen, 
        sd.codigo AS codigo_servicioDestino,
        sd.descripcion AS nombre_servicioDestino,
        ct.descripcion AS ubicacion_hospital, 
        c.f_cita, 
        ct.destino, 
        r.nro_referencia, 
        r.fecha_referencia AS fecha_proceso_referencia, 
        r.motivo_referencia, 
        c.h_cita,
        c.observacion
        FROM cita c
        JOIN referencia r
        ON c.id_referencias=r.id
        JOIN pacientes p
        ON r.id_pas=p.id_paciente
        JOIN documentos d
        ON d.id= p.tipo_documento_id
        JOIN condicion con
        ON con.id_condicion=p.id_condicion
        JOIN centros_destino ct
        ON ct.id=r.ccaa_destino
        JOIN servicios so
        ON so.id=r.serv_origen
        JOIN servicios sd
        ON sd.id=r.serv_destino
        WHERE c.id_cita = ?;
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_cita);
    $stmt->execute();

    $resultado = $stmt->get_result();

    $datosCita = $resultado->fetch_assoc();
    if (!$datosCita) {
        die('No se encontró la cita.');
    }
    //regcuperar los datos para almacenarlos en una variable y depues colocarlo en el html
    $codigo_autogenerado = $datosCita['codigo_autogenerado'];
    $cant_pasajes = $datosCita['cant_pasajes'];
    $nombre_paciente = $datosCita['nombre_paciente'];
    $edad_paciente = $datosCita['edad_paciente'];
    $sexo = $datosCita['sexo'];
    $tipo_documento = $datosCita['tipo_documento'];
    $dni_paciente = $datosCita['dni_paciente'];
    $nombre_condicion = $datosCita['nombre_condicion'];

    $codigoServ_origen = $datosCita['codigo_servicioOrigen'];
    $nombreServ_origen = $datosCita['nombre_servicioOrigen'];

    $codigoServ_Des = $datosCita["codigo_servicioDestino"];
    $nombreServ_Des = $datosCita["nombre_servicioDestino"];

    $ubicacion_hospital = $datosCita['ubicacion_hospital'];
    $f_cita = $datosCita['f_cita'];
    $destino = $datosCita['destino'];
    $nro_referencia = $datosCita['nro_referencia'];
    $fecha_proceso_referencia = $datosCita['fecha_proceso_referencia'];
    $motivo_referencia = $datosCita['motivo_referencia'];
    $h_cita = $datosCita['h_cita'];
    $observacion = $datosCita['observacion'];

    $dni = $_SESSION['dni'];
    date_default_timezone_set('America/Lima');

    $fechaHoraActual = date('Y-m-d H:i:s');
    $logo_base64 = base64_encode(file_get_contents(URL_SITE . 'logo-essalud.png'));
    

    // Resto del código para generar el PDF
    $html = "
    <!DOCTYPE html>
<html lang='es'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Reporte de Cita </title>
   <style>
    body {
        position: relative;
        font-family: Arial, sans-serif;
        font-size: 11.2px; /* Reducido en un 20% */
        line-height: 1.2; /* Ajustado proporcionalmente */
        margin: 0;
        padding: 0;
    }

    h1 {
        font-size: 16px; /* Reducido en un 20% */
        text-align: center;
        margin-bottom: 8px; /* Reducido en un 20% */
    }

    .contenedor {
        width: 50%; /* Reducido en un 20% */
        margin-bottom: 10px; /* Reducido en un 20% */
        margin-left: auto;
        margin-right: auto;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .conten-codigo {
        margin-top:0px;
        text-align: center;
        border: 1px solid black;
        padding: 10px; /* Reducido en un 20% */
        border-radius: 20px; /* Reducido en un 20% */
    }

    .conten-codigo p {
        margin: 0;
    }

    .datos_paciente,
    .datos_cita {
        width: 100%; /* Reducido en un 20% */
        margin: 0 auto 16px; /* Reducido en un 20% */
        border: 1px solid black;
        border-radius: 12px; /* Reducido en un 20% */
        padding: 12px; /* Reducido en un 20% */
    }

    .datos_paciente div,
    .datos_cita div {
        display: flex;
        justify-content: space-between;
        margin-bottom: 2px;
    }

    img {
        top: 0%; /* Reducido en un 20% */
        left: 3.2%; /* Reducido en un 20% */
        max-width: 100px; /* Reducido en un 20% */
        height: auto;
        position: absolute;
    }

    .datos_paciente div:last-child,
    .datos_cita div:last-child {
        margin-bottom: 0;
    }

    .datos_paciente div span,
    .datos_cita div span {
        display: inline-block;
        width: 36%; /* Reducido en un 20% */
    }

    .etiqueta {
        top: 1.6%; /* Reducido en un 20% */
        right: 3.2%; /* Reducido en un 20% */
        position: absolute;
        font-size: 14.4px; /* Reducido en un 20% */
        font-weight: bold;
        color: #333;
        text-align: right;
    }

    .cantidad_pasajes {
        padding-left: 10px; 
        font-weight: bold;
        margin-bottom: 5px; 
        text-align: left;
    }

    .observacion {
        font-weight: bold;
        margin-top: 8px; /* Reducido en un 20% */
    }

    .text_observacion {
        margin-top: 4px; /* Reducido en un 20% */
        border: 1px solid black;
        padding: 8px; /* Reducido en un 20% */
        height: 20px; /* Reducido en un 20% */
        overflow: hidden;
        text-align: justify;
    }
    #userEmit {
        margin-top:0px;
        padding-top:0px;
        padding-left: 10px;
    }

</style>

</head>
<body>
    <div class='contenedor'>
        <img src='data:image/png;base64,<?= $logo_base64 ?>' alt='Logo'>
        <div class='etiqueta'>
            $etiqueta
        </div>
        <div class='conten-codigo'>
            <h1>VALE DE PASAJE - PACIENTE REFERIDO</h1>
            <p>Nº {$codigo_autogenerado}</p>
        </div>
    </div>
    <div class='cantidad_pasajes'>
        CANTIDAD DE PASAJES: ({$cant_pasajes})
    </div>
    <div class='datos_paciente'>
    <table style='width: 100%; border-collapse: collapse;'>
        <tr>
            <td style='text-align: left; width: 50%;'><strong>PACIENTE:</strong> {$nombre_paciente}</td>
            <td style='text-align: left; width: 50%;'><strong>TIPO PACIENTE:</strong> {$nombre_condicion}</td>
        </tr>
        <tr>
            <td style='text-align: left;'><strong>SEXO:</strong> {$sexo}</td>
            <td style='text-align: left;'><strong>H. Clínica:</strong></td>
        </tr>
        <tr>
            <td style='text-align: left;'><strong>DOCUMENTO:</strong> {$tipo_documento}</td>
            <td style='text-align: left;'><strong>N. DOC:</strong> {$dni_paciente}</td>
        </tr>
    </table>
</div>

    <div class='datos_cita' style='width: 100%; margin-bottom: 20px; font-size: 12px;'>
    <table style='width: 100%; border-collapse: collapse; table-layout: fixed;'>
        <tr>
            <td style='text-align: left; width: 50%;'><strong>SERVICIO DE ORIGEN:</strong> {$codigoServ_origen} - {$nombreServ_origen}</td>
            <td style='text-align: left; width: 50%;'><strong>Nº REFERENCIA:</strong> {$nro_referencia}</td>
        </tr>
        <tr>
            <td style='text-align: left; width: 50%;'><strong>SERVICIO DE DESTINO:</strong> {$codigoServ_Des} - {$nombreServ_Des}</td>
            <td></td>
        </tr>
        <tr>
            <td style='text-align: left; width: 50%;'><strong>HOSPITAL DESTINO:</strong> {$ubicacion_hospital}</td>
            <td style='text-align: left; width: 50%;'><strong>MOTIVO:</strong> {$motivo_referencia}</td>
        </tr>
        <tr>
            <td style='text-align: left; width: 50%;'><strong>FECHA DE ATENCIÓN:</strong> {$f_cita}</td>
            <td style='text-align: left; width: 50%;'><strong>HORA DE ATENCIÓN:</strong> {$h_cita}</td>
        </tr>
        <tr>
            <td style='text-align: left; width: 50%;'><strong>UBICACIÓN:</strong> {$destino}</td>
            <td style='text-align: left; width: 50%;'><strong>ORIGEN:</strong> CHINCHA - ICA - CHINCHA</td>
        </tr>
    </table>

    <div class='observacion' style='margin-top: 10px; font-weight: bold; text-align: left;'>
        OBSERVACIONES:
    </div>
    <div class='text_observacion' style='margin-top: 5px; border: 1px solid black; padding: 10px; height: 20px; overflow: hidden; text-align: justify;'>
        {$observacion}
    </div>
</div>

    <p id='userEmit'>Emitido por: <b>{$dni}</b> / {$fechaHoraActual}</p>
</body>
</html>";
    // <div class='img'>
    // <img src='data:image/png;base64,'.$logo_base64.'' class='logo_essalud'>
    // </div>
    // Generar PDF con Dompdf
    // $options = new Options();
    // $options->set('defaultFont', 'Arial');
    // $dompdf = new Dompdf($options);

    // $dompdf->loadHtml($html);
    // $dompdf->setPaper('A4', 'landscape');

    // // Cargar y renderizar el HTML en Dompdf
    // $dompdf->loadHtml($html);

    // // Renderizar el PDF
    // $dompdf->setPaper('A4', 'landscape');

    // $dompdf->render();

    // // Salida directa al navegador
    // $dompdf->stream("reporte_cita_{$datos_cita['id_cita']}.pdf", ["Attachment" => false]);
    
    try {
        $options = new Options();
        $options->set('defaultFont', 'Arial');
        $options->set('isRemoteEnabled', true); 
        $dompdf = new Dompdf($options);
        
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A5', 'landscape');
        
        $dompdf->render();
    
        // Mostrar el PDF en el navegador
         $dompdf->stream("Reporte_Cita.pdf", array("Attachment" => false));
    } catch (Exception $e) {
        die("Error al generar el PDF: " . $e->getMessage());
    }
?>
