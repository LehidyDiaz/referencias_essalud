<?php
include "conexion.php";
$sql = "SELECT * FROM centros_destino";
$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();
$data = [];
while ($row = $result->fetch_assoc()) {
    $row['precio'] = 'S/ ' . number_format($row['costo'], 2);
    $row['accion'] = '<div class="d-flex justify-content-center">
        <button class="btn btn-primary btn_usuario" type="button" onclick="editDestino(' . $row['id'] . ')"><i class="fas fa-edit icon_user"></i></button>
        <button class="btn btn-danger btn_usuario" type="button" onclick="eliminarDestino(' . $row['id'] . ')"><i class="fas fa-trash icon_user"></i></button>
    </div>';
    $data[] = $row;
}
header('Content-Type: application/json');
echo json_encode($data);

$stmt->close();
$conn->close();
