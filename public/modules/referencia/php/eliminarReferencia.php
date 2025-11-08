<?php
include '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_referencia = $_POST['id_referencia'];

    // SQL para eliminar la referencia
    $sql = "DELETE FROM referencia WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $id_referencia);  

    if ($stmt->execute()) {
        echo json_encode(["success" => "Referencia eliminada con éxito"]);
    } else {
        echo json_encode(["error" => "Error al eliminar la referencia"]);
    }

    $stmt->close();
}

$conn->close();
