<?php

include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['mes_consilacion']) || !isset($_POST['anio_consilacion'])) {
        echo json_encode(["error" => "Datos incompletos"]);
        exit;  
    }
    $mes_consilacion = $_POST['mes_consilacion'];
    $anio_consilacion = $_POST['anio_consilacion'];

    $sql = "UPDATE cita
            SET cerrado=1
            WHERE mes_relacion = ? AND anio_relacion = ? AND agrupado = 1";

    $stmt = $conn->prepare($sql);

    if ($stmt) {

        $stmt->bind_param(
            "ss",
            $mes_consilacion, 
            $anio_consilacion
        );
        
        
        if ($stmt->execute()) {
            echo json_encode(["success" => "Mes cerrado Correctamente"]);
        } else {
            echo json_encode(["error" => "Error al cerrar el mes: " . $stmt->error]);
        }

        $stmt->close();
    } else {
        echo json_encode(["error" => "Error al preparar la consulta"]);
    }

}
$conn->close();
?>