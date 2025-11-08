<?php
include 'conexion.php';

function generarCodigoIncremental($conn) {
    $conn->begin_transaction();

    try {
        $conn->query("LOCK TABLES cita WRITE");

        // Obtener el último código generado
        $consulta = $conn->query("SELECT MAX(codigo_autogenerado) as ultimo_codigo FROM cita");
        $fila = $consulta->fetch_assoc();

        // if ($fila['ultimo_codigo'] === null) {
        //     $nuevoCodigoStr = 'P001-00000001';
        // } else {
        //     $ultimoNumerico = intval(substr($fila['ultimo_codigo'], -8));
        //     $nuevoNumerico = $ultimoNumerico + 1;
            
        //     $nuevoCodigoStr = 'P001-' . str_pad($nuevoNumerico, 8, '0', STR_PAD_LEFT);
        // }
        
        if ($fila['ultimo_codigo'] === null) {
            $nuevoCodigoStr = '00000001'; // Solo los 8 números
        } else {
            $ultimoNumerico = intval(substr($fila['ultimo_codigo'], -8)); // Extraer los últimos 8 dígitos
            $nuevoNumerico = $ultimoNumerico + 1; // Incrementar en 1
            
            $nuevoCodigoStr = str_pad($nuevoNumerico, 8, '0', STR_PAD_LEFT); // Formatear con ceros
        }
        
        // Guardar solo $nuevoCodigoNumerico (sin el prefijo 'P001-')
        // echo $nuevoCodigoNumerico;
        

        $conn->query("UNLOCK TABLES");
        $conn->commit();

        return $nuevoCodigoStr;
    } catch (Exception $e) {
        $conn->rollback();
        return false;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Generar código incremental
    $codigo_autogenerado = generarCodigoIncremental($conn);

    if ($codigo_autogenerado === false) {
        echo json_encode(["error" => "No se pudo generar el código incremental"]);
        exit;
    }

    // Recuperar datos del formulario
    session_start();
    $id_trabajador = $_SESSION['id_trabajador'];

    $id_referencias = $_POST['id_referencias'];
    $dia_cita = $_POST['f_cita'];
    $h_cita = $_POST['h_cita'];
    $cant_pasajes = $_POST['cant_pasajes'];
    $observacion = $_POST['observacion'];
    $fecha_emicionCita = $_POST['f_emicion_cita'];
    $costo = $_POST['costo'];
    $id_autorizacion = !empty($_POST['id_autorizacion']) ? $_POST['id_autorizacion'] : null;
$id_aconpanante = !empty($_POST['id_aconpanante']) ? $_POST['id_aconpanante'] : null;
    

    // Consultar si existe una cita y recuperar el id_trabajador
        $sql = "SELECT id_trabajador, f_cita, f_emicion_cita FROM cita WHERE id_referencias = ? AND f_cita = ?";
        $consultaDuplicada = $conn->prepare($sql);
        $consultaDuplicada->bind_param("is", $id_referencias, $dia_cita);
        $consultaDuplicada->execute();
        $resultadoDuplicado = $consultaDuplicada->get_result()->fetch_assoc();

        if ($resultadoDuplicado && $resultadoDuplicado['id_trabajador']) {
            $id_trabajador = $resultadoDuplicado['id_trabajador'];

            // Obtener el nombre y DNI del trabajador asociado a la cita duplicada
            $sqlTrabajador = "SELECT nombre_completo, dni FROM trabajadores WHERE id_trabajador = ?";
            $stmtTrabajador = $conn->prepare($sqlTrabajador);
            $stmtTrabajador->bind_param("i", $id_trabajador);
            $stmtTrabajador->execute();
            $resultadoTrabajador = $stmtTrabajador->get_result()->fetch_assoc();

            echo json_encode([
                'success' => false,
                'nombre' => $resultadoTrabajador['nombre_completo'],
                'dni' => $resultadoTrabajador['dni'],
                'fecha' => $resultadoDuplicado['f_emicion_cita'],
                "Nreferencia" => $id_referencias
            ]);
            return;
        }
    
    // Preparar consulta SQL
    $sql = "INSERT INTO cita (codigo_autogenerado, id_referencias, cant_pasajes, f_cita, h_cita, observacion, f_emicion_cita, id_trabajador, costo, id_autorizacion, id_aconpanante) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if ($stmt) {
        // Añadir el código autogenerado como primer parámetro
        $stmt->bind_param("siissssidii", 
            $codigo_autogenerado, 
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

        try {
            if ($stmt->execute()) {
                                // Después de insertar la cita
                $idCita = $conn->insert_id; // Obtiene el último ID insertado
                echo json_encode([
                    "success" => true, 
                    "message" => "Paciente agregado con éxito",
                    "codigo_generado" => $codigo_autogenerado,
                    "costo"=> $costo,
                    "id_cita" => $idCita
                ]);
            } else {
                echo json_encode([
                    "success" => false, 
                    "message" => "Error al agregar el paciente"
                ]);
            }
        } catch (Exception $e) {
            echo json_encode([
                "success" => false, 
                "message" => $e->getMessage()
            ]);
        }

        $stmt->close();
    } else {
        echo json_encode([
            "success" => false, 
            "message" => "Error al preparar la consulta"
        ]);
    }
} else {
    echo json_encode([
        "success" => false, 
        "message" => "Método no permitido"
    ]);
}

// Cerrar conexión solo una vez al final
$conn->close();
?>