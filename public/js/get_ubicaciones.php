<?php
require "../../db/conexion.php";

// Instancia de la clase Conexion
$conn = new Conexion();
$db = $conn->get_conexion();

try {
    // Consulta para obtener las ubicaciones
    $query = "SELECT id, ubigeo, distrito, provincia, departamento FROM ubicaciones";
    $stmt = $db->prepare($query);
    $stmt->execute();

    // Obtener los datos como un array asociativo
    $ubicaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Retornar los datos en formato JSON
    echo json_encode($ubicaciones);
} catch (PDOException $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
?>
