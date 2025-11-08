<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ubigeo = $_POST['ubigeo'];

    if (!empty($ubigeo)) {
        $sql = "
            SELECT * FROM ubicaciones WHERE ubigeo = ?;
        ";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $ubigeo);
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
