<?php
require_once "db.php";
function obtenerPasajes($pdo) {
    try {
        $sql = "SELECT 
            pt.fecha_emision,
            pt.nombre_apellido AS paciente_pasaje,
            cd.descripcion AS hospital,
            cd.destino,
            pt.fecha_cita AS fecha_cita_pasaje,
            pt.num_boleto AS numero_referencia,
            pt.valor AS monto_pasaje,
            pt.destino AS destino_pasaje,
            1 AS tipo_atencion,
            1 AS cantidad_pasajes,
            r.nro_referencia,
            c.f_cita AS fecha_cita_sistema
        FROM pasajes_transporte pt
        LEFT JOIN cita c ON DATE(c.f_cita) = DATE(pt.fecha_cita)
        LEFT JOIN referencia r ON r.id = c.id_referencias
        LEFT JOIN centros_destino cd ON cd.id = r.ccaa_destino
        WHERE pt.fecha_emision IS NOT NULL 
        ORDER BY pt.fecha_emision ASC, pt.nombre_apellido ASC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error en obtenerPasajes: " . $e->getMessage());
        return false;
    }
}

?>