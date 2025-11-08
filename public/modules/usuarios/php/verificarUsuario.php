<?php
include('conexion.php');

$usuario  = $_POST['usuario'];

$jsonData = array();
$sql = "SELECT usuario  FROM usuarios WHERE usuario ='$usuario'";
$result = mysqli_query($conn, $sql);
$totalEmails = mysqli_num_rows($result);

if ($totalEmails > 0) {
    $jsonData['success'] = 1;
    $jsonData['message'] = 'El usuario  ya existe.';
} else {
    $jsonData['success'] = 0;
    $jsonData['message'] = 'usuario  disponible.';
}

header('Content-type: application/json; charset=utf-8');
echo json_encode($jsonData);
?>