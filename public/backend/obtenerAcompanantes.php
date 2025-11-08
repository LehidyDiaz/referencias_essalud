<?php
include "conexion.php";

// Verificar conexión
if ($conn->connect_error) {
    die(json_encode([
        "success" => false,
        "message" => "Error de conexión: " . $conn->connect_error
    ]));
}

// Consulta a la base de datos
$sql = "SELECT * FROM aconpanante";
$result = $conn->query($sql);

// Verificar si hay resultados
if ($result->num_rows > 0) {
    $aconpanantes = [];

    while ($row = $result->fetch_assoc()) {
        $aconpanantes[] = $row;
    }

    echo json_encode([
        "success" => true,
        "data" => $aconpanantes
    ]);
} else {
    echo json_encode([
        "success" => true,
        "data" => [],
        "message" => "No se encontraron acompañantes."
    ]);
}

// Cerrar conexión
$conn->close();
?>
