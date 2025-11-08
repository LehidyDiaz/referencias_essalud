
<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $anio = $_POST['anio_consilacion'];
    $mes = $_POST['mes_consilacion'];

    // Verificar si existe el año
    $sql_anio = "SELECT COUNT(*) AS count FROM cita WHERE anio_relacion = ?";
    $stmt_anio = $conn->prepare($sql_anio);

    // Verificar si existe el mes dentro del año
    $sql_mes = "SELECT COUNT(*) AS count FROM cita WHERE anio_relacion = ? AND mes_relacion = ?";
    $stmt_mes = $conn->prepare($sql_mes);

    if ($stmt_anio && $stmt_mes) {
        $stmt_anio->bind_param("s", $anio);
        $stmt_anio->execute();
        $result_anio = $stmt_anio->get_result();
        $row_anio = $result_anio->fetch_assoc();

        $stmt_mes->bind_param("ss", $anio, $mes);
        $stmt_mes->execute();
        $result_mes = $stmt_mes->get_result();
        $row_mes = $result_mes->fetch_assoc();

        if ($row_anio['count'] == 0) {
            echo json_encode(["success" => false, "error" => "El año no existe"]);
        } elseif ($row_mes['count'] == 0) {
            echo json_encode(["success" => false, "error" => "El mes no existe para el año seleccionado"]);
        } else {
            echo json_encode(["success" => true]);
        }

        $stmt_anio->close();
        $stmt_mes->close();
    } else {
        echo json_encode(["success" => false, "error" => "Error al preparar la consulta"]);
    }
    $conn->close();
}


?>
