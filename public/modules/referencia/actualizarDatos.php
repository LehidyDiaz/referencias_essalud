<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $id_pas = $_POST['id_pas'];
    $fecha_referencia = $_POST['fecha_referencia'];
    $nro_referencia = $_POST['nro_referencia'];
    $motivo_referencia = $_POST['motivo_referencia'];
    $serv_origen = $_POST['serv_origen'];
    $serv_destino = $_POST['serv_destino'];
    $ccaa_destino = $_POST['ccaa_destino'];
    $id_cieDiagnostico = $_POST['id_cieDiagnostico'];
    $id_cieDiagnostico2 = $_POST['id_cieDiagnostico2'];

    // Aquí, conectas a la base de datos y realizas la actualización
    $conn = new mysqli('localhost', 'usuario', 'contraseña', 'nombre_bd');

    if ($conn->connect_error) {
        echo json_encode(['success' => false, 'message' => 'Error de conexión a la base de datos.']);
        exit();
    }

    $sql = "UPDATE tabla SET 
                id_pas = ?, 
                fecha_referencia = ?, 
                nro_referencia = ?, 
                motivo_referencia = ?, 
                serv_origen = ?, 
                serv_destino = ?, 
                ccaa_destino = ?, 
                id_cieDiagnostico = ?, 
                id_cieDiagnostico2 = ? 
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssssssssi",
        $id_pas, $fecha_referencia, $nro_referencia, $motivo_referencia, 
        $serv_origen, $serv_destino, $ccaa_destino, $id_cieDiagnostico, 
        $id_cieDiagnostico2, $id
    );






    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al actualizar los datos.']);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
}
?>
