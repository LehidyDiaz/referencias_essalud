<?php
include '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nro_referencia = $_POST['nro_referencia'];
    $motivo_referencia = $_POST['motivoReferencia'];
    $serv_origen = $_POST['serv_origen'];
    $serv_destino = $_POST['serv_destino'];
    $ccaa_destino = $_POST['ccaa_destino'];
    $id_cieDiagnostico = $_POST['id_cieDiagnostico'];
    $id_cieDiagnostico2 = $_POST['id_cieDiagnostico2'];

    $sql = "UPDATE referencia SET motivo_referencia = ?, serv_origen = ?, serv_destino = ?, ccaa_destino = ?, id_cieDiagnostico = ?, id_cieDiagnostico2 = ? WHERE nro_referencia = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("siiiiii", $motivo_referencia, $serv_origen, $serv_destino, $ccaa_destino, $id_cieDiagnostico, $id_cieDiagnostico2, $nro_referencia);

    if ($stmt->execute()) {
        echo json_encode(["success" => "Referencia actualizada con éxito"]);
    } else {
        echo json_encode(["error" => "Error al actualizar la referencia"]);
    }

    $stmt->close();
}
$conn->close();

?>
