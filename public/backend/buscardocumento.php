<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];

    if (!empty($id)) {
        $sql = "
            SELECT * FROM documentos WHERE id = ?;
        ";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $data = $result->fetch_assoc();
            echo json_encode($data);
        } else {
            echo json_encode(["error" => "No se encontraron datos para el servicio de origen"]);
        }
        $stmt->close();
    } else {
        echo json_encode(["error" => "Vacio"]);
    }
}
$conn->close();
?>
