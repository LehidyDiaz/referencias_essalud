<?php

include "conexion.php";
// Verificar conexión
if ($conn->connect_error) {
    die("Error en la conexión: " . $conn->connect_error);
}

// Verificar si se ha enviado el número de recibo
if (isset($_POST['numeroRecibo'])) {
    $numeroRecibo = $_POST['numeroRecibo'];

    // Consultar en la base de datos
    $stmt = $conn->prepare("SELECT ruta_pdf FROM pdf WHERE numero = ?");
    $stmt->bind_param("i", $numeroRecibo);
    $stmt->execute();
    $stmt->bind_result($ruta_pdf);

    if ($stmt->fetch()) {
        // Si el PDF existe, devolver la ruta
        echo $ruta_pdf;
    } else {
        // Si no se encuentra el PDF
        echo "";
    }

    $stmt->close();
}

$conn->close();
?>
