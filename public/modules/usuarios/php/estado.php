<?php
include 'conexion.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['id'])) {
    $id_usuario = intval($_GET['id']);

    $sql = "UPDATE usuarios SET deshabilitado = 0 WHERE id_usuario = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_usuario);

    if ($stmt->execute()) {
        echo json_encode([
            "icono" => "success",
            "msg" => "Usuario deshabilitado correctamente."
        ]);
    } else {
        echo json_encode([
            "icono" => "error",
            "msg" => "Error al deshabilitar el usuario."
        ]);
    }

    $stmt->close();
} else {
    echo json_encode([
        "icono" => "error",
        "msg" => "Solicitud inválida."
    ]);
}

$conn->close();
