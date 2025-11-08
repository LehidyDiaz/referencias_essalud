<?php
include('conexion.php');

if (!$conn) {
    die("Error en la conexión: " . mysqli_connect_error());
}
if (!isset($_POST['id_aconpanante'])) {
    echo json_encode(['success' => false, 'message' => 'ID no recibido.']);
    exit;
}
$id_aconpanante = $_POST['id_aconpanante'];

$query = "SELECT * FROM aconpanante WHERE id_aconpanante = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_aconpanante);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $aconpanate = $result->fetch_assoc();
    echo json_encode([
        'success' => true,
        "id_aconpanante"=> $aconpanate['id_aconpanante'],
        'nombre' => $aconpanate['nombre'],
        'n_documento' =>$aconpanate['n_documento'],
        'f_nacimiento' =>$aconpanate['f_nacimiento'],
    ]);
} else {
    echo json_encode(['success' => false]);
}

$stmt->close();
$conn->close();