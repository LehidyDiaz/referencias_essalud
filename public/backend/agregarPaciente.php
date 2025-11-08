<?php

include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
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

    $sql = "INSERT INTO pacientes (n_documento, tipo_documento_id, nombre, sexo, fecha_nacimiento, telefono, direccion, reference_direccion, ubicacion_id, f_proceso, h_proceso, id_condicion) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if ($stmt) {
        // Ajusta la cadena de tipos y parámetros según los tipos de las columnas en la base de datos
        $stmt->bind_param(
            "ssssssssisss", // Tipos ajustados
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
            $id_condicion
        );

        if ($stmt->execute()) {
            echo json_encode(["success" => "Paciente agregado con éxito"]);
        } else {
            echo json_encode(["error" => "Error al agregar el paciente"]);
        }

        $stmt->close();
    } else {
        echo json_encode(["error" => "Error al preparar la consulta"]);
    }
}
$conn->close();
?>
