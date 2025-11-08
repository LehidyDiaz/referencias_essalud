<?php
require '../db.php';
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\style\Alignment;
use PhpOffice\PhpSpreadsheet\style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

$tableHead = [
    'font' => [
        'color' => [
            'rgb' => 'FFFFFF'
        ],
    ],
    'fill' => [
        'fillType' => Fill::FILL_SOLID, 
        'startColor' => [
            'rgb' => '305496'
        ]
    ],
];

$table_twohead = [
    'font' => [
        'color' => [
            'rgb' => 'FFFFFF'
        ],
    ],
    'fill' => [
        'fillType' => Fill::FILL_SOLID, 
        'startColor' => [
            'rgb' => 'D9E1F2' //fondo rojo
        ]
    ],
];

$tableNav = [ //fondo de la tabla unu pero incio
    'font' => [
        'color' => [
            'rgb' => 'FFFFFF'
        ],
        'bold'=>true,
        'size'=>12
    ],
    'fill' => [
        'fillType' => Fill::FILL_SOLID, 
        'startColor' => [
            'rgb' => '0070C0'
        ]
    ],
];

$lyrics = [ //fondo de la tabla unu pero incio
    'font' => [
        'color' => [
            'rgb' => '002060'
        ],
        'bold'=>true,
        'size'=>18
    ],
    'fill' => [
        'fillType' => Fill::FILL_SOLID, 
        'startColor' => [
            'rgb' => 'FFFFFF'
        ]
    ],
];
//relleno de celdas
$evenRow = [
    'borders' => [
        'allBorders' => [ 
            'borderStyle' => Border::BORDER_MEDIUM,
            'color' => ['rgb' => 'FFFFFF'],
        ],
    ],
    'fill'=>[
        'fillType' => Fill::FILL_SOLID,
        'startColor' =>[
            'rgb'=> 'B4C6E7'
        ]
    ]
];
$oddRow = [
    'borders' => [
        'allBorders' => [ 
            'borderStyle' => Border::BORDER_MEDIUM,
            'color' => ['rgb' => 'FFFFFF'],
        ],
    ],
    'fill'=>[
        'fillType' => Fill::FILL_SOLID,
        'startColor' =>[
            'rgb'=> 'D9E1F2'
        ]
    ]
];

//bordes
$borderArray = [
    'borders' => [
        'allBorders' => [ 
            'borderStyle' => Border::BORDER_MEDIUM,
            'color' => ['rgb' => '305496'],
        ],
    ],
];

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Arial')
            ->setSize(12);

$imagePath = '../img/essalud1.png';

$drawing = new Drawing();
$drawing->setPath($imagePath);
$drawing->setHeight(124);
$drawing->setCoordinates('B4'); 
$drawing->setOffsetX(0); 
$drawing->setOffsetY(10);
$drawing->setWorksheet($sheet);

$spreadsheet->getActiveSheet()->setCellValue(
    'D4', 
    "REPORTE DE AGRUPACIÓN DE VALES POR CONCILIACIÓN - ICA RELACIÓN DE VALES No. " . date('Y-m')
);

//hasta donde va
$spreadsheet->getActiveSheet()->mergeCells('A2:K2');
$spreadsheet->getActiveSheet()->mergeCells('A3:K3');
$spreadsheet->getActiveSheet()->mergeCells('A4:C4');
$spreadsheet->getActiveSheet()->mergeCells('D4:K4');  // Horizontal merge

//vertical tamaño
$spreadsheet->getActiveSheet()->getRowDimension(4)->setRowHeight(100);
//tamaño de letra
$spreadsheet->getActiveSheet()->getStyle('D4')->getFont()->setSize(18);
$spreadsheet->getActiveSheet()->getStyle('C7')->getFont()->setSize(14);
$spreadsheet->getActiveSheet()->getStyle('B9:J9')->getFont()->setSize(14);

$spreadsheet->getActiveSheet()->getStyle('D4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('D4')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('B9:J9')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(5);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(18);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(18);
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(40);
$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(40);
$spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(18);
$spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(10);
$spreadsheet->getActiveSheet()->getColumnDimension('I')->setWidth(10);
$spreadsheet->getActiveSheet()->getColumnDimension('J')->setWidth(10);

$spreadsheet->getActiveSheet()
            ->setCellValue('B9', '#')
            ->setCellValue('C9', 'F. Emisión')
            ->setCellValue('D9', 'N°')
            ->setCellValue('E9', 'Nombres')
            ->setCellValue('F9', 'Hospital')
            ->setCellValue('G9', 'F. Atención')
            ->setCellValue('H9', 'T.A')
            ->setCellValue('I9', 'Cant.')
            ->setCellValue('J9', 'Importe');

$spreadsheet->getActiveSheet()->getStyle('A2')->applyFromArray($tableHead);
$spreadsheet->getActiveSheet()->getStyle('A3')->applyFromArray($table_twohead);
$spreadsheet->getActiveSheet()->getStyle('B9:J9')->applyFromArray($tableNav);
$spreadsheet->getActiveSheet()->getStyle('D4')->applyFromArray($lyrics);

//base de datos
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

$sql = "SELECT 
    MIN(pt.fecha_emision) as fecha_emision,
    GROUP_CONCAT(pt.num_boleto ORDER BY pt.fecha_emision) as num_boletos,
    pt.nombre_apellido,
    GROUP_CONCAT(DISTINCT cd.descripcion) as hospitales,
    GROUP_CONCAT(pt.fecha_cita ORDER BY pt.fecha_cita) as fechas_cita,
    pt.destino AS destino_pasaje,
    COUNT(DISTINCT pt.fecha_cita) as tipo_atencion,
    COUNT(*) as cantidad_pasajes,
    SUM(pt.valor) as valor_total
FROM 
    pasajes_transporte pt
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

$sql .= " GROUP BY pt.nombre_apellido ";
$sql .= " ORDER BY MIN(pt.fecha_emision) ASC, pt.nombre_apellido ASC";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    
    $row = 10;
    $totalValor = 0;
    $totalCantidad = 0;
    $contador = 1;
    $hasData = false;
    
    while ($data = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $hasData = true;
        $fechaEmision = !empty($data['fecha_emision']) ? 
            date('d/m/Y', strtotime($data['fecha_emision'])) : '';

        $fechasCita = explode(',', $data['fechas_cita']);
        $primerFechaCita = !empty($fechasCita[0]) ? 
            date('d/m/Y', strtotime($fechasCita[0])) : '';
        
        $sheet->setCellValue('B' . $row, $contador);
        $sheet->setCellValue('C' . $row, $fechaEmision);
        $sheet->setCellValue('D' . $row, $data['num_boletos']);
        $sheet->setCellValue('E' . $row, $data['nombre_apellido']);
        $sheet->setCellValue('F' . $row, $data['hospitales']);
        $sheet->setCellValue('G' . $row, $primerFechaCita);
        $sheet->setCellValue('H' . $row, $data['tipo_atencion']);
        $sheet->setCellValue('I' . $row, $data['cantidad_pasajes']);
        $sheet->setCellValue('J' . $row, number_format((float)$data['valor_total'], 2));
        
        $totalValor += (float)$data['valor_total'];
        $totalCantidad += (int)$data['cantidad_pasajes'];
        
        // Apply styles (same as before)
        $style = ($row % 2 == 0) ? $evenRow : $oddRow;
        $sheet->getStyle('B' . $row . ':J' . $row)->applyFromArray($style);
        
        $sheet->getStyle('B' . $row . ':D' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('G' . $row . ':I' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('J' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        
        $row++;
        $contador++;
    }

    if (!$hasData) {
        error_log("No se encontraron datos para los filtros especificados");
    }

    if ($contador > 1) {
        $row++;
        $sheet->setCellValue('H' . $row, 'TOTAL:');
        $sheet->setCellValue('I' . $row, $totalCantidad);
        $sheet->setCellValue('J' . $row, number_format($totalValor, 2));
        
        $sheet->getStyle('H' . $row . ':J' . $row)->getFont()->setBold(true);
        $sheet->getStyle('H' . $row . ':J' . $row)->applyFromArray($tableNav);
    }
    
} catch (PDOException $e) {
    error_log("Database Error: " . $e->getMessage());
    die("Error en la consulta: " . $e->getMessage());
}

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="reporte_detallado.xlsx"');
header('Cache-Control: max-age=0');

$writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
$writer->save('php://output');
exit;
?>