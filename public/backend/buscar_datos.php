<?php
include("../../db/conexion.php"); // Conexión a la base de datos

header('Content-Type: application/json'); // Asegura que la respuesta sea JSON

if (isset($_GET['nReferencia'])) {
    $nReferencia = trim($_GET['nReferencia']); // Número de referencia ingresado

    // Crear una instancia de la clase Conexion para obtener la conexión PDO
    $conexion = new Conexion();
    $conn = $conexion->get_conexion(); // Obtener la conexión PDO

    // Validar la conexión
    if (!$conn) {
        echo json_encode(['success' => false, 'message' => 'Error de conexión a la base de datos.']);
        exit;
    }

    // Consulta SQL para obtener los datos
    $query = "
        SELECT 
            r.id AS id_referencias,
            r.id_pas AS id_paciente,
            r.nro_referencia, 
            r.fecha_referencia,
            r.motivo_referencia,
            r.serv_destino AS id_destino,  
            r.serv_origen AS id_origen,    
            s.id, 
            s.descripcion AS servicio_origen,
            (SELECT descripcion FROM servicios WHERE id = r.serv_destino) AS servicio_destino,  
            COALESCE(cd.descripcion, 'No asignado') AS hospital_destino,
            cd.id AS id_centro_destino,
            cd.destino AS ubicacion_destino,
            cd.costo,
            dg.descripcion AS detalle_motivo,
            dg.descripcion AS detalle_motivo_2,
            p.nombre AS titular,
            p.direccion,
            p.fecha_nacimiento,
            p.n_documento,
            p.tipo_documento_id,
            d.tipo_documento,
            con.nombre_condicion,
            TIMESTAMPDIFF(YEAR, p.fecha_nacimiento, CURDATE()) AS edad
        FROM referencia r
        JOIN pacientes p 
            ON r.id_pas = p.id_paciente
        LEFT JOIN centros_destino cd 
            ON r.ccaa_destino = cd.id
        JOIN servicios s 
            ON r.serv_origen = s.id
        JOIN diagnosticoscie10 dg 
            ON r.id_cieDiagnostico = dg.id
        JOIN documentos d
            ON d.id = p.tipo_documento_id
        JOIN condicion con
        	ON p.id_condicion=con.id_condicion
        WHERE r.nro_referencia = ?
    ";

    try {
        // Preparar la consulta
        $stmt = $conn->prepare($query);

        // Enlazar el parámetro usando marcadores de posición
        $stmt->bindValue(1, $nReferencia, PDO::PARAM_STR);

        // Ejecutar la consulta
        $stmt->execute();

        // Obtener el resultado de la consulta
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result) {
            echo json_encode(['success' => true, 'data' => $result]);
        } else {
            echo json_encode(['success' => false, 'message' => 'No se encontraron datos para el número de referencia proporcionado.']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error al ejecutar la consulta: ' . $e->getMessage()]);
    }
    

    // Cerrar la conexión PDO
    $conn = null;
} else {
    echo json_encode(['success' => false, 'message' => 'Número de referencia no proporcionado.']);
}
?>
