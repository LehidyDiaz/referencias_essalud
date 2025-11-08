<?php
require_once '../vendor/autoload.php';
require_once '../db.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Definir variables de filtro
$fechaDesde = $_POST['fechaDesde'] ?? null;
$fechaHasta = $_POST['fechaHasta'] ?? null;
$sede = $_POST['sede'] ?? null;

// Array de hospitales por sede
$hospitalPorSede = [
   'ICA' => [
       'HOSP. I FELIX TORREALVA GUTIERREZ',
       'HOSP. IV AUGUSTO HERNANDEZ MENDOZA'
   ],
   'LIMA' => [
       'H. N. EDGARDO REBAGLIATI MARTINS',
       'H. N. GUILLERMO ALMENARA IRIGOYEN',
       'H. N. ALBERTO SABOGAL SOLOGUREN', 
       'HOSP II ANGAMOS',
       'INST. NACIONAL DEL CORAZON - INCOR',
       'CENTROS DE HEMODIALISIS',
       'HOSP II EMERGENCIAS GRAU'
   ]
];

// Construir consulta SQL
$sql = "SELECT 
   pt.fecha_emision,
   pt.num_boleto,
   pt.nombre_apellido,
   cd.descripcion AS hospital,
   pt.fecha_cita,
   pt.destino AS destino_pasaje,
   1 AS tipo_atencion,
   1 AS cantidad_pasajes,
   pt.valor
FROM pasajes_transporte pt
LEFT JOIN pacientes p ON pt.DNI = p.n_documento
LEFT JOIN cita c ON DATE(c.f_cita) = DATE(pt.fecha_cita)
LEFT JOIN referencia r ON r.id = c.id_referencias
LEFT JOIN centros_destino cd ON cd.id = r.ccaa_destino
WHERE 1=1";

$params = array();
$whereConditions = [];

if (!empty($_POST['fechaDesde'])) {
   $whereConditions[] = "DATE(pt.fecha_emision) >= :fechaDesde";
   $params[':fechaDesde'] = $_POST['fechaDesde'];
}

if (!empty($_POST['fechaHasta'])) {
   $whereConditions[] = "DATE(pt.fecha_emision) <= :fechaHasta";
   $params[':fechaHasta'] = $_POST['fechaHasta'];
}

if (!empty($_POST['sede']) && isset($hospitalPorSede[$_POST['sede']])) {
   $hospitals = $hospitalPorSede[$_POST['sede']];
   $placeholders = [];
   foreach ($hospitals as $index => $hospital) {
       $placeholder = ":hospital{$index}";
       $placeholders[] = $placeholder;
       $params[$placeholder] = $hospital;
   }
   $whereConditions[] = "cd.descripcion IN (" . implode(", ", $placeholders) . ")";
}

if (!empty($whereConditions)) {
   $sql .= " AND " . implode(" AND ", $whereConditions);
}

$sql .= " ORDER BY pt.fecha_emision ASC, pt.nombre_apellido ASC";

// Ejecutar consulta
try {
   $stmt = $pdo->prepare($sql);
   $stmt->execute($params);
   $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
   error_log("Error en la consulta: " . $e->getMessage());
   $result = array();
}

$options = new Options();
$options->setIsRemoteEnabled(true);
$options->setIsHtml5ParserEnabled(true);
$dompdf = new Dompdf($options);

// Generar contenido HTML
$html = '<!DOCTYPE html>
<html>
<head>
   <meta charset="UTF-8">
   <style>
   body {
       font-family: Arial, sans-serif;
       margin: 0;
       padding: 0;
       background-color: #fff;
       color: #333;
   }
   .header {
       text-align: center;
       margin: 20px 0;
   }
   .logo {
       width: 100px;
       height: auto;
       display: block;
       margin: 0 auto;
   }
   h2 {
       font-size: 18px;
       font-weight: bold;
       margin: 10px 0;
   }
   table {
       width: 90%;
       margin: 0 auto 20px auto;
       border-collapse: collapse;
   }
   thead {
       background-color: #D0E3F8;
   }
   th, td {
       border: 1px solid #ddd;
       padding: 8px;
       text-align: center;
   }
   th {
       font-weight: bold;
       font-size: 14px;
   }
   td {
       font-size: 13px;
   }
   </style>
</head>
<body>
   <div class="header">
       <img src="http://localhost/essalud/public/modules/reportes/img/essalud1.png" class="logo">
       <h2>REPORTE DE AGRUPACIÓN DE VALES POR CONCILIACIÓN<br>
           RELACIÓN DE VALES No. ' . date('Y-m') . '
       </h2>
   </div>';

// Agregar filtros si existen
if ($fechaDesde || $fechaHasta || $sede) {
   $html .= '<div class="filtros">Filtros aplicados: ';
   $filtros = array();
   if ($fechaDesde) $filtros[] = "Fecha desde: " . date('d/m/Y', strtotime($fechaDesde));
   if ($fechaHasta) $filtros[] = "Fecha hasta: " . date('d/m/Y', strtotime($fechaHasta));
   if ($sede) $filtros[] = "Sede: " . htmlspecialchars($sede);
   $html .= implode(', ', $filtros);
   $html .= '</div>';
}

// Generar tabla
$html .= '<table>
   <thead>
       <tr>
           <th>#</th>
           <th>F. Emisión</th>
           <th>N°</th>
           <th>Nombres</th>
           <th>Hospital</th>
           <th>F. Atención</th>
           <th>T.A</th>
           <th>Cant.</th>
           <th>Importe</th>
           <th>Detalle</th>
       </tr>
   </thead>
   <tbody>';

$contador = 1;
$totalValor = 0;
$totalCantidad = 0;

foreach ($result as $row) {
   $html .= '<tr>';
   $html .= '<td>' . $contador . '</td>';
   $html .= '<td>' . date('d/m/Y', strtotime($row['fecha_emision'])) . '</td>';
   $html .= '<td>' . htmlspecialchars($row['num_boleto']) . '</td>';
   $html .= '<td>' . htmlspecialchars($row['nombre_apellido']) . '</td>';
   $html .= '<td>' . htmlspecialchars($row['hospital']) . '</td>';
   $html .= '<td>' . date('d/m/Y', strtotime($row['fecha_cita'])) . '</td>';
   $html .= '<td>' . htmlspecialchars($row['tipo_atencion']) . '</td>';
   $html .= '<td>' . htmlspecialchars($row['cantidad_pasajes']) . '</td>';
   $html .= '<td>S/ ' . number_format((float)$row['valor'], 2) . '</td>';
   $html .= '<td>' . htmlspecialchars($row['destino_pasaje']) . '</td>';
   $html .= '</tr>';
   
   $totalValor += (float)$row['valor'];
   $totalCantidad += (int)$row['cantidad_pasajes'];
   $contador++;
}

$html .= '<tr class="total-row">
       <td colspan="7" style="text-align: right;">TOTAL:</td>
       <td>' . $totalCantidad . '</td>
       <td>S/ ' . number_format($totalValor, 2) . '</td>
       <td></td>
   </tr>
   </tbody>
</table>
</body>
</html>';

// Generar PDF
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("Reporte_General.pdf", array("Attachment" => false));