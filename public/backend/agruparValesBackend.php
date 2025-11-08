<?php

include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_cita = $_POST['id_cita'];
    $mes_relacion = $_POST['mes_relacion'];
    $anio_relacion = $_POST['anio_relacion'];
    $agrupado = $_POST['agrupado'];
    $precio = $_POST['precio'];

    $sql = "UPDATE cita 
            SET mes_relacion = ?, 
                anio_relacion = ?, 
                agrupado = ?,
                costo = ?
            WHERE id_cita = ?"; 

    $stmt = $conn->prepare($sql);

    if ($stmt) {

        $stmt->bind_param(
            "isidi",
            $mes_relacion,
            $anio_relacion,
            $agrupado,
            $precio,
            $id_cita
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