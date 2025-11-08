<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $dni = $_POST['dni'];

    if (!empty($dni)) {
        $sql = "
            SELECT p.id_paciente,p.ubicacion_id, p.nombre, p.direccion,p.reference_direccion, p.sexo, p.fecha_nacimiento, p.n_documento, u.ubigeo, u.distrito, u.provincia, u.departamento ,d.id AS tipo_documento_id, d.tipo_documento, c.nombre_condicion, c.codigo, c.id_condicion, p.f_proceso, p.h_proceso, p.sexo, p.telefono 
            FROM pacientes p 
            LEFT JOIN ubicaciones u 
            ON p.ubicacion_id = u.id 
            LEFT JOIN documentos d 
            ON p.tipo_documento_id = d.id LEFT 
            JOIN condicion c 
            ON p.id_condicion = c.id_condicion
            WHERE p.n_documento = ?;
        ";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $dni);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $data = $result->fetch_assoc();
            echo json_encode($data);
        } else {
            echo json_encode(["error" => "No se encontraron datos para el DNI ingresado"]);
        }
        $stmt->close();
    } else {
        echo json_encode(["error" => "El DNI está vacío"]);
    }
}
$conn->close();
?>
