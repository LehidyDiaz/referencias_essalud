<?php
include('conexion.php');

$codigo = $_GET['codigo'];

$query = "SELECT * FROM diagnosticoscie10 WHERE clave = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $codigo);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $dato = $result->fetch_assoc();
    echo json_encode(['success' => true, 'descripcion' => $dato['descripcion']]);
} else {
    echo json_encode(['success' => false]);
}

$stmt->close();
$conn->close();
