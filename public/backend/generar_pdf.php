<?php

include "conexion.php";

require_once __DIR__ . '/../../vendor/autoload.php';

require "conexion.php"; 

use Dompdf\Dompdf;
use Dompdf\Options;

// Verificar conexión
if ($conn->connect_error) {
    die("Error en la conexión: " . $conn->connect_error);
}

// Verificar si todos los datos requeridos fueron enviados
$requiredFields = [
    'fecha_nacimiento',
    'edad',
    'direccion',
    'paciente',
    'documento',
    'condicion',
    'ubigeo',
    'tipo_seguro',
    'cie10_1',
    'cie10_2',
    'cie10_3',
    'motivo',
    'fecha_inicio_1',
    'fecha_inicio_2',
    'fecha_final_1',
    'fecha_final_2',
    'observaciones'
];

foreach ($requiredFields as $field) {
    if (!isset($_POST[$field])) {
        echo "Error: Falta el campo requerido $field.";
        exit;
    }
}

// Recibir datos del formulario
$fecha_nacimiento = $_POST['fecha_nacimiento'];
$edad = $_POST['edad'];
$direccion = $_POST['direccion'];
$paciente = $_POST['paciente'];
$documento = $_POST['documento'];
$condicion = $_POST['condicion'];
$ubigeo = $_POST['ubigeo'];
$tipo_seguro = $_POST['tipo_seguro'];
$cie10_1 = $_POST['cie10_1'];
$cie10_2 = $_POST['cie10_2'];
$cie10_3 = $_POST['cie10_3'];
$motivo = $_POST['motivo'];
$fechaInicio1 = $_POST['fecha_inicio_1'];
$fechaInicio2 = $_POST['fecha_inicio_2'];
$fechaFinal1 = $_POST['fecha_final_1'];
$fechaFinal2 = $_POST['fecha_final_2'];
$observaciones = $_POST['observaciones'];

// Generar número aleatorio de 6 dígitos
$numeroAleatorio = rand(100000, 999999);

// Configurar opciones de Dompdf
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);

// Crear contenido HTML para el PDF
$html = "
<!DOCTYPE html>
<html lang='es'>
<head>
    <meta charset='UTF-8'>
    <title>Autorización con Acompañante</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .container {
            margin: 20px;
        }
        h1 {
            text-align: center;
            font-size: 24px;
            margin-bottom: 5px;
        }
        .numero-aleatorio {
            text-align: center;
            font-size: 18px;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .logo {
            text-align: center;
            margin-bottom: 20px;
        }
        .logo img {
            width: 150px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        th {
            text-align: left;
            background-color: #f2f2f2;
        }
        .section-title {
            font-size: 18px;
            margin-top: 20px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class='container'>
        <div class='logo'>
            <img src='logo-essalud.jpg' alt='ESSALUD'>
        </div>
        <h1>Autorización con Acompañante</h1>
        <p class='numero-aleatorio'>N° $numeroAleatorio</p>
        <p class='section-title'>Datos del Paciente:</p>
        <table>
            <tr><th>Nombre</th><td>$paciente</td></tr>
            <tr><th>Documento</th><td>$documento</td></tr>
            <tr><th>Condición</th><td>$condicion</td></tr>
            <tr><th>Ubigeo</th><td>$ubigeo</td></tr>
            <tr><th>Tipo de Seguro</th><td>$tipo_seguro</td></tr>
            <tr><th>Fecha de Nacimiento</th><td>$fecha_nacimiento</td></tr>
            <tr><th>Edad</th><td>$edad</td></tr>
            <tr><th>Dirección</th><td>$direccion</td></tr>
        </table>
        <p class='section-title'>Diagnósticos:</p>
        <ul>
            <li>1° CIE.10: $cie10_1</li>
            <li>2° CIE.10: $cie10_2</li>
            <li>3° CIE.10: $cie10_3</li>
        </ul>
        <p class='section-title'>Detalles del Motivo:</p>
        <p>$motivo</p>
        <p class='section-title'>Vigencia:</p>
        <p>Desde: $fechaInicio1 - $fechaInicio2</p>
        <p>Hasta: $fechaFinal1 - $fechaFinal2</p>
        <p class='section-title'>Observaciones:</p>
        <p>$observaciones</p>
    </div>
</body>
</html>
";

// Cargar contenido HTML en Dompdf
$dompdf->loadHtml($html);

// Configurar tamaño y orientación del papel
$dompdf->setPaper('A4', 'portrait');

// Renderizar el PDF
$dompdf->render();

// Guardar el PDF en el servidor
$folder = 'pdfs/';
if (!is_dir($folder)) {
    mkdir($folder, 0777, true);
}
$pdfFilePath = $folder . 'autorizacion_' . $numeroAleatorio . '.pdf';
file_put_contents($pdfFilePath, $dompdf->output());

// Guardar en la base de datos
$stmt = $conn->prepare("INSERT INTO pdf (numero, ruta_pdf) VALUES (?, ?)");
$stmt->bind_param("is", $numeroAleatorio, $pdfFilePath);
    
if ($stmt->execute()) {
    // Redirigir al usuario al PDF generado
    header("Location: $pdfFilePath");
    exit;
} else {
    echo "Error al guardar en la base de datos: " . $conn->error;
}

$stmt->close();
$conn->close();
