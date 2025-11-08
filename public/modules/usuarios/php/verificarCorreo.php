<?php
include('conexion.php');

$correo = $_POST['correo'];

$jsonData = array();
$sql = "SELECT correo_electronico FROM trabajadores WHERE correo_electronico='$correo'";
$result = mysqli_query($conn, $sql);
$totalEmails = mysqli_num_rows($result);

if ($totalEmails > 0) {
    $jsonData['success'] = 1;
    $jsonData['message'] = 'El correo ya existe.';
} else {
    $jsonData['success'] = 0;
    $jsonData['message'] = 'correo disponible.';
}

header('Content-type: application/json; charset=utf-8');
echo json_encode($jsonData);
?>