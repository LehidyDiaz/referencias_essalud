<?php
include('conexion.php');

function generarCodigoIncremental($conn)
{
    $conn->begin_transaction();

    try {
        $conn->query("LOCK TABLES autorizaciones WRITE");

        // Obtener el último código generado
        $consulta = $conn->query("SELECT MAX(codigo_autorizacion) as ultimo_codigo FROM autorizaciones");
        $fila = $consulta->fetch_assoc();

        if ($fila['ultimo_codigo'] === null) {
            $nuevoCodigoStr = '00000001'; // Solo los 8 números
        } else {
            $ultimoNumerico = intval(substr($fila['ultimo_codigo'], -8)); // Extraer los últimos 8 dígitos
            $nuevoNumerico = $ultimoNumerico + 1; // Incrementar en 1

            $nuevoCodigoStr = str_pad($nuevoNumerico, 8, '0', STR_PAD_LEFT); // Formatear con ceros
        }

        $conn->query("UNLOCK TABLES");
        $conn->commit();

        return $nuevoCodigoStr;
    } catch (Exception $e) {
        $conn->rollback();
        return false;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_paciente = isset($_POST['id_paciente']) ? (int)$_POST['id_paciente'] : null;
    $fecha_desde = isset($_POST['fecha_desde']) ? $_POST['fecha_desde'] : null;
    $fecha_hasta = isset($_POST['fecha_hasta']) ? $_POST['fecha_hasta'] : null;
    $id_cie = isset($_POST['id_cie']) ? (int)$_POST['id_cie'] : null;
    $motivo = isset($_POST['motivo']) ? $_POST['motivo'] : null;
    $observaciones = isset($_POST['observaciones']) ? $_POST['observaciones'] : null;

    if (!$id_paciente || !$fecha_desde || !$fecha_hasta || !$id_cie) {
        echo json_encode(['success' => false, 'message' => 'Todos los campos son obligatorios.']);
        exit;
    }

    // Llamar a la función para generar el código
    $codigo_autorizacion = generarCodigoIncremental($conn);

    if (!$codigo_autorizacion) {
        echo json_encode(['success' => false, 'message' => 'Error al generar el código de autorización.']);
        exit;
    }

    $query = "INSERT INTO autorizaciones (id_paciente, fecha_desde, fecha_hasta, id_cie, motivo, observaciones, codigo_autorizacion) 
              VALUES (?, ?, ?, ?, ?, ?, ?)";

    if ($stmt = mysqli_prepare($conn, $query)) {
        mysqli_stmt_bind_param($stmt, "ississs", $id_paciente, $fecha_desde, $fecha_hasta, $id_cie, $motivo, $observaciones, $codigo_autorizacion);

        if (mysqli_stmt_execute($stmt)) {
            $id_autorizacion = $conn->insert_id; // Obtiene el último ID insertado
            echo json_encode([
                "success" => true,
                "message" => "Autorización agregado con éxito",
                "id_autorizacion" => $id_autorizacion
            ]);
            // echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al guardar los datos: ' . mysqli_error($conn)]);
        }

        mysqli_stmt_close($stmt);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al preparar la consulta.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'No se enviaron datos.']);
}
