<?php
include('conexion.php');
$telefono = $_POST['telefono'];

$jsonData = array();
$sql = "SELECT telefono FROM trabajadores WHERE telefono='$telefono'";
$result = mysqli_query($conn, $sql);
$totalDocentes = mysqli_num_rows($result);

if ($totalDocentes > 0) {
    $jsonData['success'] = 1;
    $jsonData['message'] = 'El DNI ya existe.';
} else {
    $jsonData['success'] = 0;
    $jsonData['message'] = 'DNI disponible.';
}

header('Content-type: application/json; charset=utf-8');
echo json_encode($jsonData);
?>