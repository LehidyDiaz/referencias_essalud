<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $codigo_condicion = $_POST['codigo_condicion'];

    if (!empty($codigo_condicion)) {
        $sql = "
            SELECT * FROM condicion WHERE codigo = ?;
        ";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $codigo_condicion);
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
