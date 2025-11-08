<?php
include("conexion.php");

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sqlUsuario = "DELETE FROM centros_destino WHERE id = ?";
    $stmtUsuario = $conn->prepare($sqlUsuario);

    if ($stmtUsuario) {
        $stmtUsuario->bind_param("i", $id);
        if ($stmtUsuario->execute()) {
            echo json_encode([
                "icono" => "success",
                "msg" => "Centro de destino eliminado correctamente."
            ]);
        } else {
            echo json_encode([
                "icono" => "error",
                "msg" => "Error al eliminar el centro de destino."
            ]);
        }
        $stmtUsuario->close();
    } else {
        echo json_encode([
            "icono" => "error",
            "msg" => "Error al preparar la consulta."
        ]);
    }
} else {
    echo json_encode([
        "icono" => "error",
        "msg" => "Solicitud inválida. Faltan parámetros."
    ]);
}
$conn->close();
?>
