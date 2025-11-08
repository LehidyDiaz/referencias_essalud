<?php

include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_paciente = $_POST['id_paciente'];
    $n_documento = $_POST['n_documento'];
    $tipo_documento_id = $_POST['tipo_documento_id'];
    $nombre = $_POST['nombre'];
    $sexo = $_POST['sexo'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST["direccion"];
    $reference_direccion = $_POST["reference_direccion"];
    $ubicacion_id = $_POST["ubicacion_id"];
    $f_proceso = $_POST["f_proceso"];
    $h_proceso = $_POST["h_proceso"];
    $id_condicion = $_POST["id_condicion"];

    $sql = "UPDATE pacientes 
            SET n_documento = ?, 
                tipo_documento_id = ?, 
                nombre = ?, 
                sexo = ?, 
                fecha_nacimiento = ?, 
                telefono = ?, 
                direccion = ?, 
                reference_direccion = ?, 
                ubicacion_id = ?, 
                f_proceso = ?, 
                h_proceso = ?, 
                id_condicion = ? 
            WHERE id_paciente = ?";  // Aquí agregas la condición para el paciente específico

    $stmt = $conn->prepare($sql);

    if ($stmt) {

        $stmt->bind_param(
            "sissssssissii",
            $n_documento, 
            $tipo_documento_id, 
            $nombre, 
            $sexo, 
            $fecha_nacimiento, 
            $telefono, 
            $direccion, 
            $reference_direccion, 
            $ubicacion_id, 
            $f_proceso, 
            $h_proceso, 
            $id_condicion,
            $id_paciente  
        );
        
        
        if ($stmt->execute()) {
            echo json_encode(["success" => "Paciente actualizado con éxito"]);
        } else {
            echo json_encode(["error" => "Error al actualizar el paciente"]);
        }

        $stmt->close();
    } else {
        echo json_encode(["error" => "Error al preparar la consulta"]);
    }

}
$conn->close();
?>