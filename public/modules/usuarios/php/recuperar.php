<?php
include "conexion.php";
if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['id'])) {
    $id = $_GET["id"];
    $estado = 1;
    $deshabilitado = 1;
    $sql = "SELECT 
        u.id_usuario AS id,
        t.id_trabajador AS id_trabajador,
        t.nombre_completo AS trabajador,
        t.dni,
        t.fecha_nacimiento AS fecha,
        t.telefono,
        t.correo_electronico AS correo,
        u.usuario,
        u.id_roles AS rol
    FROM usuarios u
    LEFT JOIN trabajadores t ON u.id_trabajador = t.id_trabajador
    WHERE u.estado = ? AND u.deshabilitado = ? AND u.id_usuario = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iii", $estado, $deshabilitado, $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    header('Content-Type: application/json');
    echo json_encode($data);
    $stmt->close();
    $conn->close();
}
