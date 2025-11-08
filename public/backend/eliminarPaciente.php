<?php

include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_paciente = $_POST['id_paciente'];

    if (!empty($id_paciente)) {
        // Eliminar referencias relacionadas
        $sql_referencia = "DELETE FROM referencia WHERE id_pas = ?";
        $stmt_referencia = $conn->prepare($sql_referencia);

        if ($stmt_referencia) {
            $stmt_referencia->bind_param("i", $id_paciente);
            $stmt_referencia->execute();
            $stmt_referencia->close();
        }

        // Ahora eliminar el paciente
        $sql_paciente = "DELETE FROM pacientes WHERE id_paciente = ?";
        $stmt_paciente = $conn->prepare($sql_paciente);

        if ($stmt_paciente) {
            $stmt_paciente->bind_param("i", $id_paciente);
            if ($stmt_paciente->execute()) {
                echo json_encode(["success" => "Paciente eliminado con éxito"]);
            } else {
                echo json_encode(["error" => "Error al eliminar el paciente"]);
            }
            $stmt_paciente->close();
        } else {
            echo json_encode(["error" => "Error al preparar la consulta para paciente"]);
        }
    } else {
        echo json_encode(["error" => "No se proporcionó un ID válido"]);
    }
} else {
    echo json_encode(["error" => "Método no permitido"]);
}

$conn->close();
?>