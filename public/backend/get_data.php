<?php
include "conexion.php";

$sql = "SELECT id_paciente, nombre, n_documento FROM pacientes";
$resultado = $conn->query($sql);

if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
        echo "<tr>
                <td>" . $row['id_paciente'] . "</td>
                <td>" . $row['nombre'] . "</td>
                <td>" . $row['n_documento'] . "</td>
                <td>
                    <button type='button' class='btn btn-primary btn-insertar' data-documento='" . $row['n_documento'] . "'>Insertar</button>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='4'>No se encontraron datos.</td></tr>";
}

$conn->close();
