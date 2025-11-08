<?php
// const base_url = "http://localhost/Essalud/";
// require_once base_url. 'vendor/autoload.php';
require_once __DIR__ . '/../../vendor/autoload.php';


require "conexion.php";

use Dompdf\Dompdf;
use Dompdf\Options;


    $mes = $_POST["mes"];
    $ano = $_POST["ano"];
    // Obtener la información de la cita
    $sql = "SELECT * FROM cita WHERE mes_relacion = ? AND anio_relacion = ? AND agrupado = 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $mes, $ano);
    $stmt->execute();
    $result = $stmt->get_result();
    $cita = $result->fetch_assoc();
    // var_dump($cita);
    // if (!$cita) {
    //     die('Cita no encontrada.');
    // }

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
        ON sd.id=r.serv_destino;
    ";

    $stmt = $conn->prepare($sql);
    $stmt->execute();

    $resultado = $stmt->get_result();

    $datosCita = $resultado->fetch_assoc();
    // if (!$datosCita) {
    //     die('No se encontró la cita.');
    // }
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

    // $logo_base64 = base64_encode(file_get_contents('C:/xampp/htdocs/Essalud/logo-essalud.png'));


    // Resto del código para generar el PDF
    $html = '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            margin-left: -40px;
        }
        .header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        .logo {
            width: 400px;
            height: auto;
            margin-top: -50px;
        }
        .title {
            background-color: #900909;
            color: white;
            text-align: center;
            padding: 10px;
            margin: 20px 0;
            font-size: 18px;
            font-weight: bold;
            margin-top: -20px;
        }
        .docente-label {
            font-weight: bold;
            margin-bottom: 10px;
            width: 100px !important;
        }
        .docente-input {
            width: 50%;
            padding: 5px;
            border: 1px solid #c1bab8;
            margin-bottom: 20px;
        }
        table {
            width: 98vw !important;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background-color: #d4b684;
            color: black;
            padding: 5px;
            text-align: left;
            border: 1px solid #997a4d;
        }
        td {
            padding: 8px;
            border: 1px solid #ddd;
        }
        tr:nth-child(even) {
            background-color: #f9f3e9;
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="data:image/jpeg;base64,'.$logo_base64.'" class="logo">
    </div>

    <div class="title">
        INFORME DE REPORTES DEL LABORATORIO
    </div>';

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $docente = $row['nombre_completo'];
    $result->data_seek(0);
}

$html .= '<div class="docente-input"> DOCENTE: '.$docente.'</div>
    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Día</th>
                <th>Hora Entrada</th>
                <th>Hora Salida</th>
                <th>Taller</th>
                <th>Grado</th>
                <th>Sección</th>
                <th>Tema</th>
                <th>Alumnos</th>
                <th>Horas Efectivas</th>
                <th>Horas No Efectivas</th>
                <th>Observaciones</th>
            </tr>
        </thead>
        <tbody>';

while ($row = $result->fetch_assoc()) {
    $html .= '<tr>
        <td>'.$row['fecha'].'</td>
        <td>'.$row['dia'].'</td>
        <td>'.$row['hora_entrada'].'</td>
        <td>'.$row['hora_salida'].'</td>
        <td>'.$row['taller'].'</td>
        <td>'.$row['grado'].'</td>
        <td>'.$row['seccion'].'</td>
        <td>'.$row['produccion_tema'].'</td>
        <td>'.$row['numero_alumnos'].'</td>
        <td>'.$row['horas_efectivas'].'</td>
        <td>'.$row['horas_no_efectivas'].'</td>
        <td>'.$row['observaciones'].'</td>
    </tr>';
}

$html .= '</tbody>
    </table>
</body>
</html>';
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
        $dompdf->setPaper('A4', 'landscape');

        $dompdf->render();

        // Mostrar el PDF en el navegador
        $dompdf->stream("Reporte_Cita.pdf", array("Attachment" => false));
    } catch (Exception $e) {
        die("Error al generar el PDF: " . $e->getMessage());
    }
?>
