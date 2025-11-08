<?php
include("conexion.php");

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['id_tra'])) {
    $id_trabajador = intval($_GET['id_tra']);
    $sqlUsuario = "DELETE FROM usuarios WHERE id_trabajador = ?";
    $stmtUsuario = $conn->prepare($sqlUsuario);
    $stmtUsuario->bind_param("i", $id_trabajador);
    if ($stmtUsuario->execute()) {
        $sqlTrabajador = "DELETE FROM trabajadores WHERE id_trabajador = ?";
        $stmtTrabajador = $conn->prepare($sqlTrabajador);
        $stmtTrabajador->bind_param("i", $id_trabajador);
        if ($stmtTrabajador->execute()) {
            echo json_encode([
                "icono" => "success",
                "msg" => "Usuario y trabajador eliminados correctamente."
            ]);
        } else {
            echo json_encode([
                "icono" => "error",
                "msg" => "El usuario fue eliminado, pero hubo un error al eliminar al trabajador."
            ]);
        }
        $stmtTrabajador->close();
    } else {
        echo json_encode([
            "icono" => "error",
            "msg" => "Error al eliminar al usuario."
        ]);
    }
    $stmtUsuario->close();
} else {
    echo json_encode([
        "icono" => "error",
        "msg" => "Solicitud inválida. Faltan parámetros."
    ]);
}
$conn->close();
