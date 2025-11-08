<?php
include "../conexion.php";

$sql = "SELECT * FROM diagnosticoscie10";
$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();
$data = [];
while ($row = $result->fetch_assoc()) {
    $row['accion'] = '<div class="d-flex justify-content-center">
        <button class="btn btn-sm btn-success" onclick="seleccionarCIE2(\'' . $row['clave'] . '\', \'' . $row['descripcion'] . '\', \'' . $row['id'] . '\')"><i class="fas fa-check"></i> Seleccionar</button>
    </div>';
    $data[] = $row;
}
header('Content-Type: application/json');
echo json_encode($data);

$stmt->close();
$conn->close();
