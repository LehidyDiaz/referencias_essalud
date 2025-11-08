<?php
include '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $services = $_POST['services'];

    if (!empty($services)) {
        $sql = "
            SELECT * FROM diagnosticoscie10 WHERE clave = ?;
        ";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $services);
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
