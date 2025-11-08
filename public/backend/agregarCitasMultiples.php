<?php
include 'conexion.php';
header('Content-Type: application/json');

// Recibir y validar datos JSON
$input = json_decode(file_get_contents('php://input'), true);
if (!isset($input['citas']) || !is_array($input['citas']) || empty($input['citas'])) {
    echo json_encode(["success" => false, "message" => "No se recibieron citas válidas"]);
    exit;
}

session_start();
$id_trabajador = $_SESSION['id_trabajador'] ?? null;

// Función para generar código incremental
function generarCodigoIncremental($conn) {
    $conn->begin_transaction();
    try {
        $conn->query("LOCK TABLES cita WRITE");

        $consulta = $conn->query("SELECT MAX(codigo_autogenerado) as ultimo_codigo FROM cita");
        $fila = $consulta->fetch_assoc();

        if ($fila['ultimo_codigo'] === null) {
            $nuevoCodigoStr = '00000001';
        } else {
            $ultimoNumerico = intval(substr($fila['ultimo_codigo'], -8));
            $nuevoNumerico = $ultimoNumerico + 1;
            $nuevoCodigoStr = str_pad($nuevoNumerico, 8, '0', STR_PAD_LEFT);
        }

        $conn->query("UNLOCK TABLES");
        $conn->commit();
        return $nuevoCodigoStr;
    } catch (Exception $e) {
        $conn->rollback();
        return false;
    }
}
// Validar duplicados dentro del propio array de envío
// $combinaciones = [];
// foreach ($input['citas'] as $cita) {
//     $clave = $cita['id_referencias'] . '|' . $cita['f_cita'];
//     if (isset($combinaciones[$clave])) {
//         $erroresDuplicados[] = [
//             "success" => false,
//             "referencia" => $cita['id_referencias'],
//             "fecha" => $cita['f_cita'],
//             "nombre_paciente" => "Paciente duplicado en el envío",
//             "nro_referencia" => "Referencia duplicada",
//             "nombre_trabajador" => "-",
//             "dni_trabajador" => "-",
//             "f_emicion_cita" => "-",
//             'indiceBloque' => $cita['indiceBloque'],
//             "idBloque" => $cita['idBloque']
//         ];
//     } else {
//         $combinaciones[$clave] = true;
//     }
// }

// Validar duplicados antes de insertar
$erroresDuplicados = [];
foreach ($input['citas'] as $i => $cita) {
    $id_referencias = $cita['id_referencias'];
    $dia_cita = trim($cita['f_cita']);

    $stmtCheck = $conn->prepare("SELECT c.id_cita, rf.nro_referencia, pc.nombre, tr.nombre_completo AS nombreTrabajador, tr.dni, c.f_emicion_cita
                                        FROM cita c
                                        JOIN referencia rf
                                        ON rf.id= c.id_referencias
                                        JOIN pacientes pc
                                        ON pc.id_paciente=rf.id_pas
                                        JOIN trabajadores tr
                                        ON c.id_trabajador=tr.id_trabajador 
                                        WHERE c.id_referencias = ? AND c.f_cita = ?");
    $stmtCheck->bind_param("is", $id_referencias, $dia_cita);
    $stmtCheck->execute();
    $duplicado = $stmtCheck->get_result()->fetch_assoc();
    $stmtCheck->close();

    if ($duplicado) {
        $erroresDuplicados[] = [
            "success" => false,
            "referencia" => $id_referencias,
            "fecha" => $dia_cita,
            "nombre_paciente" => $duplicado['nombre'],
            "nro_referencia" => $duplicado['nro_referencia'],
            "nombre_trabajador" => $duplicado['nombreTrabajador'],
            "dni_trabajador" => $duplicado['dni'],
            "f_emicion_cita" => $duplicado['f_emicion_cita'],  
            'indiceBloque' => $cita['indiceBloque'],
             "idBloque" => $cita['idBloque']           
        ];
    }

}

//Si hay duplicados, no se guarda nada
if (!empty($erroresDuplicados)) {
    echo json_encode([
        "success" => false,
        "resultados" => $erroresDuplicados
    ]);
    exit;
}

// Guardar todas las citas solo si no hay errores
$resultados = [];

foreach ($input['citas'] as $cita) {
    $id_referencias = $cita['id_referencias'];
    $dia_cita = $cita['f_cita'];
    $h_cita = $cita['h_cita'];
    $cant_pasajes = $cita['cant_pasajes'];
    $observacion = $cita['observacion'];
    $fecha_emicionCita = $cita['f_emicion_cita'];
    $costo = $cita['costo'];
    $id_autorizacion = $cita['id_autorizacion'] ?? null;
    $id_aconpanante = $cita['id_aconpanante'] ?? null;

    $codigo = generarCodigoIncremental($conn);
    if (!$codigo) {
        $resultados[] = [
            "success" => false,
            "message" => "No se pudo generar código para cita de fecha $dia_cita"
        ];
        continue;
    }

    $stmtInsert = $conn->prepare("INSERT INTO cita (codigo_autogenerado, id_referencias, cant_pasajes, f_cita, h_cita, observacion, f_emicion_cita, id_trabajador, costo, id_autorizacion, id_aconpanante) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    if ($stmtInsert) {
        $stmtInsert->bind_param("siissssidii", 
            $codigo, 
            $id_referencias, 
            $cant_pasajes, 
            $dia_cita, 
            $h_cita, 
            $observacion,
            $fecha_emicionCita,
            $id_trabajador,
            $costo,
            $id_autorizacion,
            $id_aconpanante
        );

        if ($stmtInsert->execute()) {
            $resultados[] = [
                "success" => true,
                "message" => "Cita guardada",
                "codigo" => $codigo,
                "id_cita" => $conn->insert_id
            ];
        } else {
            $resultados[] = [
                "success" => false,
                "message" => "Error al guardar la cita: " . $stmtInsert->error
            ];
        }

        $stmtInsert->close();
    } else {
        $resultados[] = [
            "success" => false,
            "message" => "Error en la preparación del statement"
        ];
    }
}

// Si todo salió bien se envia al js 4k o a la vistaaa
echo json_encode([
    "success" => true,
    "resultados" => $resultados
]);

$conn->close();
?>
