<?php
include('conexion.php');

if (!$conn) {
    die("Error en la conexión: " . mysqli_connect_error());
}

$query = "SELECT * FROM diagnosticoscie10";

$result = $conn->query($query);

$diagnosticos = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $diagnosticos[] = $row;
    }
    echo json_encode([
        'success' => true,
        'diagnosticos' => $diagnosticos
    ]);
} else {
    echo json_encode(['success' => false]);
}

$conn->close();
