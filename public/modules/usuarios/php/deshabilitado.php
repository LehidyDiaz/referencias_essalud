<?php
include "conexion.php";
$estado = 1;
$deshabilitado = 0;
$sql = "SELECT 
        u.id_usuario AS id,
        t.nombre_completo AS trabajador,
        t.id_trabajador AS id_trabajador,
        t.dni AS dni,
        u.usuario,
        r.name AS rol
    FROM usuarios u
    LEFT JOIN trabajadores t ON u.id_trabajador = t.id_trabajador
    LEFT JOIN roles r ON u.id_roles = r.id_roles
    WHERE u.estado = ? AND u.deshabilitado = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $estado, $deshabilitado);
$stmt->execute();
$result = $stmt->get_result();
$data = [];
while ($row = $result->fetch_assoc()) {
    $row['accion'] = '<div class="d-flex justify-content-center">
        <button class="btn btn-success" type="button" onclick="habilitar(' . $row['id'] . ')"><i class="fas fa-chevron-circle-left"></i></button>
        <button class="btn btn-danger" type="button" onclick="eliminarPer(' . $row['id_trabajador'] . ')"><i class="fas fa-trash"></i></button>
    </div>';
    $data[] = $row;
}
header('Content-Type: application/json');
echo json_encode($data);

$stmt->close();
$conn->close();
