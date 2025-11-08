<?php
// Conexión a la base de datos
include 'conexion.php';

// Obtener los datos enviados por POST
$n_documento = $_POST['n_documento'];
$sexo = $_POST['sexo'];
$telefono = $_POST['telefono'];
$direccion = $_POST['direccion'];
$ref_direccion = $_POST['ref_direccion'];
$id_condicion = $_POST['id_condicion'];
$id_ubicacion = $_POST['id_ubicacion'];
$nombre = $_POST['nombre'];
$f_nacimiento = $_POST['f_nacimiento'];

$query = "INSERT INTO aconpanante (nombre, n_documento, sexo, telefono, direccion, ref_direccion, id_condicion, id_ubicacion, f_nacimiento) 
          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($query);

if (!$stmt) {
    die(json_encode(['success' => false, 'message' => 'Error en la preparación de la consulta: ' . $conn->error]));
}

$stmt->bind_param('ssssssiis', $nombre, $n_documento, $sexo, $telefono, $direccion, $ref_direccion, $id_condicion, $id_ubicacion, $f_nacimiento);

// Ejecutar la consulta y enviar respuesta JSON
if ($stmt->execute()) {
    $id_aconpanante = $conn->insert_id; // Obtener el ID generado
    echo json_encode([
        'success' => true,
        'id_aconpanante' => $id_aconpanante,
        'message' => 'Acompañante agregado correctamente.'
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error al agregar acompañante: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>

