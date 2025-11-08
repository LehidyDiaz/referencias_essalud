<?php
include('conexion.php');

if (!$conn) {
    die("Error en la conexión: " . mysqli_connect_error());
}

$documento = $_GET['documento'];

$query = "
    SELECT p.id_paciente ,p.n_documento, p.fecha_nacimiento, p.direccion, p.nombre, 
           TIMESTAMPDIFF(YEAR, p.fecha_nacimiento, CURDATE()) AS edad, 
           p.tipo_documento_id, d.id AS tipo_documento_id,
           p.id_condicion, c.nombre_condicion,
           p.ubicacion_id, u.ubigeo
    FROM pacientes p
    JOIN documentos d ON p.tipo_documento_id = d.id
    JOIN condicion c ON p.id_condicion = c.id_condicion
    JOIN ubicaciones u ON p.ubicacion_id = u.id
    WHERE p.n_documento = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("s", $documento);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $paciente = $result->fetch_assoc();
    echo json_encode([
        'success' => true,
        'id_paciente' => $paciente['id_paciente'],
        'nombre' => $paciente['nombre'],
        'fecha_nacimiento' => $paciente['fecha_nacimiento'],
        'direccion' => $paciente['direccion'],
        'edad' => $paciente['edad'],
        'tipo_documento_id' => $paciente['tipo_documento_id'],
        'n_documento' => $paciente['n_documento'],
        'id_condicion' => $paciente['id_condicion'],
        'nombre_condicion' => $paciente['nombre_condicion'],
        'ubicacion_id' => $paciente['ubicacion_id'],
        'ubigeo' => $paciente['ubigeo']
    ]);
} else {
    echo json_encode(['success' => false]);
}

$stmt->close();
$conn->close();
