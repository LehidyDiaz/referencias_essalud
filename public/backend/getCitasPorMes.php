<?php
header('Content-Type: application/json');
include 'conexion.php'; // Asegúrate de tener tu conexión activa

$sql = "SELECT 
            DATE_FORMAT(f_cita, '%Y-%m') AS mes, 
            COUNT(*) AS total_citas
        FROM cita
        GROUP BY mes
        ORDER BY mes ASC";

$result = $conn->query($sql);

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = [
        'mes' => $row['mes'],
        'total' => (int)$row['total_citas']
    ];
}

echo json_encode($data);
$conn->close();
