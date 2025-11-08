<?php
include('conexion.php');
$dni = $_POST['dni'];

$jsonData = array();
$sql = "SELECT dni FROM trabajadores WHERE dni='$dni'";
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