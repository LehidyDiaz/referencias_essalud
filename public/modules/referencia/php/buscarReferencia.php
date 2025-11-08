<?php
include '../conexion.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $referencia = $_POST['referencia'];
    if (empty($referencia)) {
        echo json_encode(["error" => "El número de referencia está vacío"]);
        exit;
    }
    $sql = "
        SELECT
            r.id, 
            r.motivo_referencia, 
            r.serv_origen, 
            r.serv_destino, 
            r.ccaa_destino, 
            r.id_cieDiagnostico, 
            r.id_cieDiagnostico2,
            r.nro_referencia,
            d.tipo_documento,
            p.id_paciente,
            p.n_documento,
            p.tipo_documento_id,
            p.nombre,
            p.sexo,
            u.ubigeo,
            p.fecha_nacimiento,
            p.telefono,
            p.direccion,
            p.reference_direccion,
            p.ubicacion_id,
            p.id_condicion,
            c.nombre_condicion,  
            so.codigo AS codigo_origen,
            so.descripcion AS descripcion_origen,
            sd.codigo AS codigo_destino,
            sd.descripcion AS descripcion_destino,
            cie1.clave AS clave_cie1,
            cie1.descripcion AS descripcion_cie1,
            cie2.clave AS clave_cie2,
            cie2.descripcion AS descripcion_cie2,
            ccaa.codigo,
            ccaa.descripcion,
            ccaa.destino
FROM referencia r
JOIN pacientes p ON r.id_pas = p.id_paciente
LEFT JOIN condicion c ON p.id_condicion = c.id_condicion
LEFT JOIN servicios so ON r.serv_origen = so.id
LEFT JOIN servicios sd ON r.serv_destino = sd.id
LEFT JOIN diagnosticoscie10 cie1 ON r.id_cieDiagnostico = cie1.id
LEFT JOIN diagnosticoscie10 cie2 ON r.id_cieDiagnostico2 = cie2.id
LEFT JOIN centros_destino ccaa ON r.ccaa_destino = ccaa.id
JOIN documentos d ON p.tipo_documento_id=d.id
JOIN ubicaciones u ON p.ubicacion_id=u.id

WHERE r.nro_referencia = ?";

    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        echo json_encode(["error" => "Error en la preparación de la consulta"]);
        exit;
    }
    $stmt->bind_param("s", $referencia);

    if (!$stmt->execute()) {
        echo json_encode(["error" => "Error al ejecutar la consulta"]);
        exit;
    }

    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        echo json_encode($data);
    } else {
        echo json_encode(["error" => "No se encontró el motivo de referencia"]);
    }

    $stmt->close();
} else {
    echo json_encode(["error" => "Método no permitido. Se requiere un POST."]);
}

$conn->close();
