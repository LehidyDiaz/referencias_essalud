<?php
include 'conexion.php';
// CONSULTA LAS CITAS
$sql = "SELECT 
    c.f_cita,
    c.h_cita,
    c.observacion,
    c.costo,
    c.f_emicion_cita,
    p.nombre AS paciente,
    t.nombre_completo AS trabajador,
    
    srv_o.codigo AS codigoServicioOrigen,
    srv_o.descripcion AS descripcionServicioOrigen,
    
    srv_d.codigo AS codigoServicioDestino,
    srv_d.descripcion AS descripcionServicioDestino,
    
    ct.codigo AS codigoCentroDestino,
    ct.descripcion AS descripcionCentroDestino,
    ct.destino AS centroDestinoCiudad,
    ct.costo AS costos

FROM cita c
INNER JOIN referencia r ON r.id = c.id_referencias
INNER JOIN pacientes p ON r.id_pas = p.id_paciente
INNER JOIN trabajadores t ON c.id_trabajador = t.id_trabajador

-- Alias para servicios
LEFT JOIN servicios srv_o ON r.serv_origen = srv_o.id
LEFT JOIN servicios srv_d ON r.serv_destino = srv_d.id

-- Centros destino
LEFT JOIN centros_destino ct ON r.ccaa_destino = ct.id;
";

$resultado = $conn->query($sql);

$eventos = [];

// while ($row = $resultado->fetch_assoc()) {
//     $eventos[] = [
//         "title" => "Paciente: " . $row["paciente"],
//         "start" => $row["f_cita"] . "T" . $row["h_cita"],
//         "extendedProps" => [
//             "paciente" => $row["paciente"],
//             "trabajador" => $row["trabajador"],
//             "observacion" => $row["observacion"],
//             "costo" => $row["costo"],
//             "fecha_emision" => $row["f_emicion_cita"]
//         ]
//     ];
// }
while ($row = $resultado->fetch_assoc()) {
    $horaInicio = new DateTime($row["f_cita"] . " " . $row["h_cita"]);
    $horaFin = clone $horaInicio;
    // $horaFin->modify('+1 hour'); // Duración artificial pa que no aparezca las barras grandes xdd
    $horaFin->modify('+1 minute');

    $eventos[] = [
        "title" => "PACIENTE: " . $row["paciente"],
        "start" => $horaInicio->format('Y-m-d\TH:i:s'),
        "end" => $horaFin->format('Y-m-d\TH:i:s'), // Simula la hora de finalizacion
        "extendedProps" => [
            "paciente" => $row["paciente"],
            "trabajador" => $row["trabajador"],
            "observacion" => $row["observacion"],
            "costo" => $row["costo"],
            "fecha_emision" => $row["f_emicion_cita"],
            "centroDestinoCiudad" => $row["centroDestinoCiudad"], //lima
            "codigoCentroDestino" => $row["codigoCentroDestino"], //401 de lima
            "codigoServicioOrigen" => $row["codigoServicioOrigen"], //001
            "codigoServicioDestino" => $row["codigoServicioDestino"], //002
            "descripcionServicioOrigen" => $row["descripcionServicioOrigen"], //DIVISION DE PLANEAMIENTO Y CALIDAD
            "descripcionServicioDestino" => $row["descripcionServicioDestino"], //DIVISION DE ADMINISTRACION
            "descripcionCentroDestino" => $row["descripcionCentroDestino"] //HOSP. I FELIX TORREALVA GUTIERREZ
        ]
    ];
}


header('Content-Type: application/json');
echo json_encode($eventos);
?>