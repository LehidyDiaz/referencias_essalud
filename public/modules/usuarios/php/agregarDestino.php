<?php
include("conexion.php");

header('Content-Type: application/json');
$id = $conn->real_escape_string($_POST['id']);
$codigo = $conn->real_escape_string($_POST['codigo']);
$hospital = $conn->real_escape_string($_POST['hospital']);
$ciudad_destino = $conn->real_escape_string($_POST['ciudad_destino']);
$costo = $conn->real_escape_string($_POST['costo']);

if (empty($id)) {
    $envio = $conn->prepare("INSERT INTO centros_destino (codigo, descripcion, destino, costo) VALUES (?, ?, ?, ?)");
    $envio->bind_param("sssd", $codigo, $hospital, $ciudad_destino, $costo);
    if ($envio->execute()) {
        echo json_encode([
            "icono" => "success",
            "msg" => "Centro de destino " . $hospital . " registrado correctamente"
        ]);
    } else {
        echo json_encode([
            "icono" => "success",
            "msg" => "Error fatal"
        ]);
    }
    $envio->close();
} else {
    $envio = $conn->prepare("UPDATE centros_destino SET codigo = ?, descripcion = ?, destino = ?, costo = ? WHERE id = ?");
    $envio->bind_param("sssdi", $codigo, $hospital, $ciudad_destino, $costo, $id);
    if ($envio->execute()) {
        echo json_encode([
            "icono" => "success",
            "msg" => "Se actualizaron los datos de " . $hospital . " con el costo de " . $costo
        ]);
    } else {
        echo json_encode([
            "icono" => "success",
            "msg" => "Error fatal"
        ]);
    }
    $envio->close();
}
$conn->close();
