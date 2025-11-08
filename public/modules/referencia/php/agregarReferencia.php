<?php
include '../conexion.php';

// if ($_SERVER['REQUEST_METHOD'] == 'POST') {
//     $id_pass = $_POST['id_pass'];
//     $fecha_referencia = $_POST['fecha_referencia'];
//     $nro_referencia = $_POST['nro_referencia'];
//     $motivo_referencia = $_POST['motivoReferencia'];
//     $serv_origen = $_POST['serv_origen'];
//     $serv_destino = $_POST['serv_destino'];
//     $ccaa_destino = $_POST['ccaa_destino'];
//     $id_cieDiagnostico = $_POST['id_cieDiagnostico'];
//     // $id_cieDiagnostico2 = $_POST['id_cieDiagnostico2'];
//     $id_cieDiagnostico2 = isset($_POST['id_cieDiagnostico2']) ? $_POST['id_cieDiagnostico2'] : null;


//     $sql = "INSERT INTO referencia (id_pas, fecha_referencia, nro_referencia, motivo_referencia, serv_origen, serv_destino, ccaa_destino, id_cieDiagnostico, id_cieDiagnostico2) VALUES (?, ?, ?, ?,?, ?, ?, ?, ?)";
//     $stmt = $conn->prepare($sql);
//     $stmt->bind_param("isssiiiii", $id_pass, $fecha_referencia, $nro_referencia, $motivo_referencia, $serv_origen, $serv_destino, $ccaa_destino, $id_cieDiagnostico, $id_cieDiagnostico2);

//     if ($stmt->execute()) {
//         echo json_encode(["success" => "Referencia agregada con éxito"]);
//     } else {
//         echo json_encode(["error" => "Error al agregar la referencia"]);
//     }

//     $stmt->close();
// }
// $conn->close();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_pass = $_POST['id_pass'];
    $fecha_referencia = $_POST['fecha_referencia'];
    $nro_referencia = $_POST['nro_referencia'];
    $motivo_referencia = $_POST['motivoReferencia'];
    $serv_origen = $_POST['serv_origen'];
    $serv_destino = $_POST['serv_destino'];
    $ccaa_destino = $_POST['ccaa_destino'];
    $id_cieDiagnostico = $_POST['id_cieDiagnostico'];
    
    $id_cieDiagnostico2 = isset($_POST['id_cieDiagnostico2']) ? $_POST['id_cieDiagnostico2'] : null;

    if ($id_cieDiagnostico2 === null) {
        $sql = "INSERT INTO referencia (id_pas, fecha_referencia, nro_referencia, motivo_referencia, serv_origen, serv_destino, ccaa_destino, id_cieDiagnostico, id_cieDiagnostico2) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NULL)";
    } else {
        $sql = "INSERT INTO referencia (id_pas, fecha_referencia, nro_referencia, motivo_referencia, serv_origen, serv_destino, ccaa_destino, id_cieDiagnostico, id_cieDiagnostico2) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    }

    $stmt = $conn->prepare($sql);

    if ($id_cieDiagnostico2 === null) {
        $stmt->bind_param("isssiiiii", $id_pass, $fecha_referencia, $nro_referencia, $motivo_referencia, $serv_origen, $serv_destino, $ccaa_destino, $id_cieDiagnostico);
    } else {
        $stmt->bind_param("isssiiiii", $id_pass, $fecha_referencia, $nro_referencia, $motivo_referencia, $serv_origen, $serv_destino, $ccaa_destino, $id_cieDiagnostico, $id_cieDiagnostico2);
    }

    if ($stmt->execute()) {
        echo json_encode(["success" => "Referencia agregada con éxito"]);
    } else {
        echo json_encode(["error" => "Error al agregar la referencia"]);
    }

    $stmt->close();
}
$conn->close();

?>
