<?php
include "conexion.php";
$estado = 1;
$deshabilitado = 1;
$sql = "SELECT 
        u.id_usuario AS id,
        t.nombre_completo AS trabajador,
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
        <button class="btn btn-primary btn_usuario" type="button" onclick="editPro(' . $row['id'] . ')"><i class="fas fa-edit icon_user"></i></button>
        <button class="btn btn-danger btn_usuario" type="button" onclick="eliminarPro(' . $row['id'] . ')"><i class="fas fa-trash icon_user"></i></button>
    </div>';
    $data[] = $row;
}
header('Content-Type: application/json');
echo json_encode($data);

$stmt->close();
$conn->close();
