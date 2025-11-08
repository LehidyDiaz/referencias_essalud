<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $n_pasaje = $_POST['n_pasaje'];

    if (!empty($n_pasaje)) {
        $sql = "
            SELECT 
            c.id_cita,
            p.nombre as nombre_paciente, 
            c.f_emicion_cita,
            d.tipo_documento, 
            p.n_documento, 
            cd.codigo, 
            cd.descripcion, 
            cd.destino,
            c.costo, 
            s.codigo AS codigo_servicio_des, 
            s.descripcion AS nombre_servicio_des, 
            r.nro_referencia, 
            r.fecha_referencia, 
            c.observacion, 
            c.f_cita, 
            c.h_cita,
            c.cant_pasajes,
            c.agrupado,
            c.mes_relacion,
            c.anio_relacion,
            c.cerrado

            FROM cita c
            JOIN referencia r
                ON r.id= c.id_referencias
            JOIN pacientes p
                ON p.id_paciente=r.id_pas
            JOIN documentos d
                ON d.id=p.tipo_documento_id
            JOIN centros_destino cd
                ON cd.id=r.ccaa_destino
            JOIN servicios s 
                ON s.id=r.serv_destino
            WHERE codigo_autogenerado = ?;
        ";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $n_pasaje);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $data = $result->fetch_assoc();
            echo json_encode([
                "success" => true, 
                "data" => $data   
            ]);
        } else {
            echo json_encode([
                "success" => false, 
                "message" => "No se encontraron para el número de pasaje proporcionado." 
            ]);
        }
        $stmt->close();
    } else {
        echo json_encode(["error" => "Vacio"]);
    }
}
$conn->close();
?>
