<?php
include "../conexion.php";

// $sql = "SELECT p.nombre, r.nro_referencia, r.fecha_referencia, p.n_documento AS dni FROM referencia r JOIN pacientes p ON r.id_pas = p.id_paciente WHERE r.eliminado = 0";
$sql = "SELECT 
    p.nombre, 
    r.nro_referencia, 
    r.fecha_referencia, 
    p.fecha_nacimiento, 
    p.n_documento AS dni,
    TIMESTAMPDIFF(YEAR, p.fecha_nacimiento, CURDATE()) AS edad
FROM referencia r 
JOIN pacientes p ON r.id_pas = p.id_paciente 
WHERE r.eliminado = 0;";

$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();
$data = [];
while ($row = $result->fetch_assoc()) {
    // $row['accion'] = '<div class="d-flex justify-content-center">
    //     <button class="btn btn-sm btn-success btn-select" onclick="SeleccionarRefe(\'' . $row['nro_referencia'] . '\')"><i class="fas fa-check"></i> Seleccionar</button>
    // </div>';
    $row['accion'] = '<div class="d-flex justify-content-center">
        <button type="button" class="btn-select-refe btn btn-sm btn-success btn-select" data-refe="' . $row['nro_referencia'] . '">
            <i class="fas fa-check"></i> Seleccionar
        </button>
    </div>';

    $data[] = $row;
}
header('Content-Type: application/json');
echo json_encode($data);

$stmt->close();
$conn->close();
