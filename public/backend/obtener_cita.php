<?php

include "conexion.php";

// Realizar consulta
$sql = "SELECT id_referencias, f_cita FROM cita";
$result = $conn->query($sql);

if ($result) {
    // Obtener los datos en formato asociativo
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    // Enviar resultado como JSON
    echo json_encode($data);
} else {
    // Manejo de errores
    echo json_encode(["error" => "Error al realizar la consulta: " . $conn->error]);
}

?>
