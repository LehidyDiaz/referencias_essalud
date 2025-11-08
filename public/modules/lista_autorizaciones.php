<?php
include ('../backend/conexion.php');

$sql = "SELECT 
    a.id, 
    a.codigo_autorizacion,
    p.nombre, 
    p.n_documento, 
    p.fecha_nacimiento, 
    a.fecha_desde, 
    a.fecha_hasta 
FROM autorizaciones a
JOIN pacientes p ON a.id_paciente = p.id_paciente";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Autorizaciones</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="shortcut icon" href="../images/icon.png" type="image/x-icon">

    <link rel="stylesheet" href="../css/estilos.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Dosis:wght@200..800&display=swap');

        body {
            font-family: 'Dosis', Courier, monospace;
        }
        .nav-sidebar {
            animation: none !important;
        }
        #content_auto{
            max-width: 1475px;
        }
        h2 {
            font-size: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 0 auto;
        }

        thead {
            background-color: #035e8d;
            color: white;
        }

        th,
        td {
            padding: 12px 15px;
            text-align: center;
            font-size: 15px;
            border-bottom: 1px solid #ddd;
        }

        tbody tr:nth-child(odd) {
            background-color: white;
        }

        tbody tr:nth-child(even) {
            background-color: #e9e9e9;
        }

        .alert-warning {
            font-size: 16px;
            padding: 10px;
            background-color: #ff9800;
            color: white;
            text-align: center;
        }

        .search-container {
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .no-results {
            text-align: center;
            font-size: 16px;
            color: #ff9800;
        }

        .btn-regresar {
            margin-left: 10px;
            background-color: brown;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 7px 16px;
            font-size: 16px;
            cursor: pointer;
        }

        .btn-regresar:hover {
            background-color: darkred;
        }

        .btn-pdf {
            background-color: #035e8d;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 7px 16px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-pdf:hover {
            background-color: green;
        }

        .btn-eliminar {
            background-color: #dc3545;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 7px 16px;
            font-size: 16px;
            cursor: pointer;
        }

        .btn-eliminar:hover {
            background-color: #c82333;
        }

        .acciones-container {
            display: flex;
            gap: 5px;
            justify-content: center;
        }
    </style>
</head>

<body>
    <?php
            include_once "../../template/header.php";
        ?>
        <main class="main-content">
        <?php
            include_once "../../template/menu.php";
           ?>
            <div class="container mt-5 table-responsive" id="content_auto">
                <h2>LISTA AUTORIZACIONES</h2>
        
                <div class="search-container">
                    <input type="text" id="searchInput" class="form-control" 
                           placeholder="Buscar por paciente o documento de identidad">
                    <button class="btn-regresar" onclick="window.history.back();">Regresar</button>
                </div>
        
                <?php if ($result && $result->num_rows > 0): ?>
                    <table id="dataTable" class="table table-hover">
                        <thead>
                            <tr>
                                <th>Cod. Autorización</th>
                                <th>Paciente</th>
                                <th>Doc. Identidad</th>
                                <th>Edad</th>
                                <th>Fecha Desde</th>
                                <th>Fecha Hasta</th>
                                <th>Duración</th>
                                <th>PDF</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()):
                                $edad = (new DateTime())->diff(new DateTime($row['fecha_nacimiento']))->y;
                                
                                // Cálculo de la duración
                                $fecha_desde = new DateTime($row['fecha_desde']);
                                $fecha_hasta = new DateTime($row['fecha_hasta']);
                                $duracion = $fecha_desde->diff($fecha_hasta);
                                
                                // Formatear la duración
                                $duracion_texto = '';
                                if ($duracion->y > 0) {
                                    $duracion_texto .= $duracion->y . ' año' . ($duracion->y > 1 ? 's' : '') . ' ';
                                }
                                if ($duracion->m > 0) {
                                    $duracion_texto .= $duracion->m . ' mes' . ($duracion->m > 1 ? 'es' : '') . ' ';
                                }
                                if ($duracion->d > 0) {
                                    $duracion_texto .= $duracion->d . ' día' . ($duracion->d > 1 ? 's' : '');
                                }
                                if ($duracion_texto == '') {
                                    $duracion_texto = 'Mismo día';
                                }
                            ?>
                                <tr id="fila-<?= $row['id'] ?>">
                                    <td><?= htmlspecialchars($row['codigo_autorizacion']) ?></td>
                                    <td><?= htmlspecialchars($row['nombre']) ?></td>
                                    <td><?= htmlspecialchars($row['n_documento']) ?></td>
                                    <td><?= $edad ?> años</td>
                                    <td><?= htmlspecialchars($row['fecha_desde']) ?></td>
                                    <td><?= htmlspecialchars($row['fecha_hasta']) ?></td>
                                    <td><?= $duracion_texto ?></td>
                                    <td>
                                        <button class="btn-pdf" onclick="generarPDF(<?= $row['id'] ?>)">
                                            Generar
                                        </button>
                                    </td>
                                    <td>
                                        <button class="btn-eliminar" onclick="eliminarAutorizacion(<?= $row['id'] ?>)">
                                            Eliminar
                                        </button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="alert alert-warning" role="alert">
                        No hay autorizaciones registradas.
                    </div>
                <?php endif; ?>
            </div>
        </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const base_url = "http://localhost/Essalud/public/backend/";
        function searchTable() {
            const input = document.getElementById("searchInput");
            const filter = input.value.toLowerCase();
            const table = document.getElementById("dataTable");
            const rows = table.getElementsByTagName("tr");
            let found = false;

            for (let i = 1; i < rows.length; i++) {
                const cells = rows[i].getElementsByTagName("td");
                const rowText = Array.from(cells)
                    .map(cell => cell.textContent || cell.innerText)
                    .join(" ")
                    .toLowerCase();
                
                const matches = rowText.includes(filter);
                rows[i].style.display = matches ? "" : "none";
                found = found || matches;
            }

            const tbody = table.querySelector("tbody");
            const existingNoResults = tbody.querySelector(".no-results");
            
            if (!found) {
                if (!existingNoResults) {
                    const noResultsRow = document.createElement("tr");
                    noResultsRow.className = "no-results";
                    noResultsRow.innerHTML = "<td colspan='9'>No se encontraron resultados.</td>";
                    tbody.appendChild(noResultsRow);
                }
            } else if (existingNoResults) {
                existingNoResults.remove();
            }
        }

        document.getElementById("searchInput").addEventListener("keyup", searchTable);

        async function eliminarAutorizacion(id) {
            try {
                const result = await Swal.fire({
                    title: "¿Estás seguro?",
                    text: "Esta acción no se puede deshacer",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#dc3545",
                    cancelButtonColor: "#6c757d",
                    confirmButtonText: "Sí, eliminar",
                    cancelButtonText: "Cancelar"
                });

                if (result.isConfirmed) {
                    const response = await fetch(base_url + "eliminar_autorizacion.php", {
                        method: 'POST',
                        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                        body: `id=${id}`
                    });

                    if (!response.ok) throw new Error('Error en la respuesta del servidor');

                    const data = await response.json();

                    if (data.success) {
                        // Eliminar la fila de la tabla
                        document.getElementById(`fila-${id}`).remove();
                        
                        await Swal.fire({
                            title: "Eliminado",
                            text: "La autorización ha sido eliminada.",
                            icon: "success"
                        });

                        // Verificar si la tabla está vacía
                        const tbody = document.querySelector("#dataTable tbody");
                        if (tbody.children.length === 0) {
                            location.reload(); // Recargar para mostrar el mensaje de "No hay autorizaciones"
                        }
                    } else {
                        throw new Error(data.message || 'Error al eliminar');
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                await Swal.fire({
                    title: "Error",
                    text: "No se pudo eliminar la autorización. Intente de nuevo.",
                    icon: "error"
                });
            }
        }

        async function generarPDF(autorizacionID) {
            try {
                const response = await fetch(base_url + "generar_pdfAutorizacion.php", {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: `id=${autorizacionID}`
                });

                if (!response.ok) throw new Error('Error en la respuesta del servidor');

                const blob = await response.blob();
                window.open(URL.createObjectURL(blob), '_blank');

                await Swal.fire({
                    title: "Éxito",
                    text: "PDF generado correctamente.",
                    icon: "success",
                    customClass: {
                        popup: "content-modal-bt",
                        title: "titulo-modal",
                        confirmButton: "button-modal-bt"
                    }
                });
            } catch (error) {
                console.error('Error:', error);
                await Swal.fire({
                    title: "Error",
                    text: "No se pudo generar el PDF. Intente de nuevo.",
                    icon: "error",
                    customClass: {
                        popup: "content-modal-bt",
                        title: "titulo-modal",
                        confirmButton: "button-modal-bt"
                    }
                });
            }
        }
    </script><script src="../js/console-alert.js"></script>
</body>
</html>

<?php $conn->close(); ?>