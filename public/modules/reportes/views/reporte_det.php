<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes de conciliación</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../../../css/citas_.css">
    <link rel="stylesheet" href="../../../css/estilos.css">
    <link rel="stylesheet" href="../css/style.css">
    <script src="../js/pagination.js"></script>
    <style>
        .nav-sidebar {
            animation: none !important;
            height: 150% !important;
        }
    </style>
</head>

<body>
    <?php //include '../db.php'; ?>
    <?php include_once "../../../../template/header.php"; ?>
    

    <div class="d-flex">
        <?php include_once "../../../../template/menu.php"; ?>

        <!-- Contenido Principal -->
        <main class="container-fluid p-4">
            <!-- Contenedor del reporte detallado -->
            <div id="reporte-detallado-contenedor" class="reporte-contenedor">
                <div class="d-flex align-items-center mb-4">
                    <img src="../img/essalud1.png" alt="EsSalud Logo" class="reporte-logo">
                    <h5 class="reporte-titulo text-center flex-fill">
                        REPORTE DE AGRUPACIÓN DE VALES POR CONCILIACIÓN<br>
                        RELACIÓN DE VALES No. <?php echo date('Y-m'); ?>
                    </h5>
                </div>

                <div class="card p-4">
                <?php include '../filters.php'; ?>
                    <div class="col-md-6 mb-3">
                        <button type="button"
                            class="btn btn-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#exampleModal">
                            <i class="bi bi-plus-circle"></i>
                        </button>
                    </div>
                    <?php include 'modal_detallado.php'; ?>

                    <div class="table-responsive">
                        <?php
                        require_once '../pasajes_transporte.php';
                        $result = obtenerPasajes($pdo);
                        ?>
                        <table class="table table-bordered">
                            <thead">
                                <tr>
                                    <th>#</th>
                                    <th>F. EMISIÓN</th>
                                    <th>N°</th>
                                    <th>NOMBRES</th>
                                    <th>HOSPITAL</th>
                                    <th>F. ATENCIÓN</th>
                                    <th>T.A</th>
                                    <th>CANT.</th>
                                    <th>IMPORTE</th>
                                    <th>DETALLE</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($result) {
                                        $contador = 1;
                                        foreach ($result as $row) {
                                            echo "<tr>";
                                            echo "<td>" . $contador . "</td>";
                                            echo "<td>" . date('d/m/Y', strtotime($row['fecha_emision'])) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['numero_referencia']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['paciente_pasaje']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['hospital']) . "</td>";
                                            echo "<td>" . date('d/m/Y', strtotime($row['fecha_cita_sistema'])) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['tipo_atencion']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['cantidad_pasajes']) . "</td>";
                                            echo "<td>S/ " . number_format((float)$row['monto_pasaje'], 2) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['destino_pasaje']) . "</td>";
                                            echo "</tr>";
                                            $contador++;
                                        }
                                    }
                                    ?>
                                </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>