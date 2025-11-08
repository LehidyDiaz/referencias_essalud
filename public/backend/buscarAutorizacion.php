<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $codigo_condicion = $_POST['id_paciente'];

    if (!empty($codigo_condicion)) {
        $sql = "
            SELECT au.id AS id_autorizacion, ps.nombre, au.activo, au.fecha_desde, au.fecha_hasta
            FROM autorizaciones au
            JOIN pacientes ps
            ON au.id_paciente=ps.id_paciente
            WHERE au.id_paciente = ?;
        ";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $codigo_condicion);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $data = $result->fetch_assoc();
            if ($data['activo'] == 0) {
                $data['status'] = 'Activo';  // Agregar el estado de la autorización
            } else {
                $data['status'] = 'Inactivo';  // Si no está activo
            }
            echo json_encode($data);
        } else {
            echo json_encode(["error" => "No se encontraron datos para el paciente"]);
        }
        $stmt->close();
    } else {
        echo json_encode(["error" => "Vacio"]);
    }
}
$conn->close();
?>

