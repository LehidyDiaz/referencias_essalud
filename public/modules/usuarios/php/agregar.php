<?php
include("conexion.php");

header('Content-Type: application/json');
$id = $conn->real_escape_string($_POST['id']);
$id_tra = $conn->real_escape_string($_POST['id_trabajador']);
$nombre_completo = strtoupper($conn->real_escape_string($_POST['nombre']));
$dni = $conn->real_escape_string($_POST['dni']);
$fecha_nacimiento = $conn->real_escape_string($_POST['fecha']);
$telefono = $conn->real_escape_string($_POST['telefono']);
$correo_electronico = $conn->real_escape_string($_POST['correo']);
$cargo = $conn->real_escape_string($_POST['cargo']);
$usuario = $conn->real_escape_string($_POST['usuario']);
$contra = $conn->real_escape_string($_POST['contra']);
$primerLetraNombre = strtoupper(substr($nombre_completo, 0, 1));
$contrasena = $primerLetraNombre . $dni;
$contrasenaHasheada = password_hash($contrasena, PASSWORD_BCRYPT);
$contraHas = password_hash($contra, PASSWORD_BCRYPT);
if (empty($id) && empty($id_tra)) {
    $envio = $conn->prepare("INSERT INTO trabajadores (nombre_completo, dni, fecha_nacimiento, telefono, correo_electronico) VALUES (?, ?, ?, ?, ?)");
    $envio->bind_param("sisis", $nombre_completo, $dni, $fecha_nacimiento, $telefono, $correo_electronico);
    if ($envio->execute()) {
        $id_trabajador = $conn->insert_id;
        $stm = $conn->prepare("INSERT INTO usuarios (id_trabajador, usuario, contrasena, id_roles) VALUES (?, ?, ?, ?)");
        $stm->bind_param("issi", $id_trabajador, $usuario, $contrasenaHasheada, $cargo);

        if ($stm->execute()) {
            echo json_encode([
                "icono" => "success",
                "msg" => "Usuario " . $usuario . " registrado correctamente con la contraseña " . $contrasena
            ]);
        } else {
            echo json_encode([
                "icono" => "error",
                "msg" => "Ocurrio un error"
            ]);
        }
        $stm->close();
    } else {
        echo json_encode([
            "icono" => "success",
            "msg" => "Error fatal"
        ]);
    }
    $envio->close();
    
} else {
    $envio = $conn->prepare("UPDATE trabajadores SET nombre_completo = ?, dni = ?, fecha_nacimiento = ?, telefono = ?, correo_electronico = ? WHERE id_trabajador = ?");
    $envio->bind_param("sisisi", $nombre_completo, $dni, $fecha_nacimiento, $telefono, $correo_electronico, $id_tra);
    if ($envio->execute()) {
        $stm = $conn->prepare("UPDATE usuarios SET usuario = ?, contrasena = ?, id_roles = ? WHERE id_usuario = ?");
        $stm->bind_param("ssii", $usuario, $contraHas, $cargo, $id);
        if ($stm->execute()) {
            echo json_encode([
                "icono" => "success",
                "msg" => "Se actualizaron los datos de " . $usuario . " con la contraseña " . $contra
            ]);
        } else {
            echo json_encode([
                "icono" => "error",
                "msg" => "No se pudo actualizar los datos"
            ]);
        }
        $stm->close();
    } else {
        echo json_encode([
            "icono" => "success",
            "msg" => "Error fatal"
        ]);
    }
    $envio->close();
}
$conn->close();
