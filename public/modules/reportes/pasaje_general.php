<?php
require_once "db.php";
function obtenerPasajesGen($pdo)
{
    try {
        
        $sql = "SELECT 
    MIN(pt.fecha_emision) AS fecha_emision,
    pt.num_boleto AS numero_referencia,
    MIN(pt.nombre_apellido) AS paciente_pasaje,
    MIN(cd.descripcion) AS hospital,
    MIN(cd.destino) AS destino,  -- Agregamos el destino
    MIN(pt.fecha_cita) AS fecha_cita_pasaje,
    MIN(DATE(c.f_cita)) AS fecha_cita_sistema,
    MIN(1) AS tipo_atencion,
    SUM(DISTINCT c.cant_pasajes) AS cantidad_pasajes,
    SUM(pt.valor) AS monto_total_pasaje,
    MIN(r.nro_referencia) AS numero_vale
FROM 
    pasajes_transporte pt
LEFT JOIN 
    pacientes p ON pt.DNI = p.n_documento
LEFT JOIN 
    cita c ON DATE(c.f_cita) = DATE(pt.fecha_cita)
LEFT JOIN 
    referencia r ON r.id = c.id_referencias
LEFT JOIN 
    centros_destino cd ON cd.id = r.ccaa_destino
WHERE 
    pt.fecha_emision IS NOT NULL
GROUP BY 
    pt.num_boleto
ORDER BY 
    MIN(pt.fecha_emision) ASC, 
    MIN(pt.nombre_apellido) ASC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error PDO en obtenerPasajes: " . $e->getMessage());
        return false;
    }
}

?>