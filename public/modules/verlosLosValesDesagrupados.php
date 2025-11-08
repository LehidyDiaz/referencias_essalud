<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="shortcut icon" href="../images/icon.png" type="image/x-icon">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <title>Registro de Cita/vale</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <style>
        .nav-sidebar {
            animation: none !important;
            height: 100%;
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

        <div class="container mt-4 mb-5 conten_form" id="tabla_citas">

            <div class="form-header mb-3">
                <!-- <h2 class="form-title text-start">MAESTRO DE USUARIOS EN GENERAL</h2> -->
                <h2 class="form-title text-start" style="padding-left: 0px;">VALES DESAGRUPADOS</h2>
            </div>
            <form id="formularioReporte" action="reporteDesagrupados.php" method="POST" target="_blank">
                <div class="conten-buscar-generar">
                    <input
                        type="text"
                        id="buscador1"
                        class="form-control w-50"
                        placeholder="Buscar..."
                        onkeyup="filtrarTabla('tablaCitas', 'buscador1')"
                        name="busqueda" />
                </div>
                <div class="row mb-3">
                    <div class="col-md-4 content_mes">
                        <select id="filtroMes" class="form-select" name="mes">
                            <option value="">Seleccionar Mes</option>
                            <?php
                            $meses = [
                                '1' => 'Enero',
                                '2' => 'Febrero',
                                '3' => 'Marzo',
                                '4' => 'Abril',
                                '5' => 'Mayo',
                                '6' => 'Junio',
                                '7' => 'Julio',
                                '8' => 'Agosto',
                                '9' => 'Septiembre',
                                '10' => 'Octubre',
                                '11' => 'Noviembre',
                                '12' => 'Diciembre'
                            ];
                            foreach ($meses as $numero => $nombre): ?>
                                <option value="<?= $numero ?>"><?= $nombre ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <!-- Selección de año -->
                    <div class="col-md-4 conten_anio">
                        <select id="filtroAno" class="form-select" name="anio">
                            <option value="">Seleccionar Año</option>
                            <?php
                            $anoActual = date('Y');
                            for ($ano = 2020; $ano <= $anoActual; $ano++): ?>
                                <option value="<?= $ano ?>"><?= $ano ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>

                <!-- Botón de envío -->
                <div>
                    <button
                        type="submit"
                        class="btn_b buton_pfgGeneral mt-3"
                        id="generarPdfGeneral">
                        Generar Reporte
                    </button>
                </div>
            </form>




            <div class="table-container table-responsive">
                <?php
                include 'referencia/conexion.php';
                $mes = isset($_GET['mes']) ? $conn->real_escape_string($_GET['mes']) : null;
                $ano = isset($_GET['ano']) ? $conn->real_escape_string($_GET['ano']) : null;
                $sql = "SELECT
                c.id_cita, 
                c.codigo_autogenerado, 
                c.cant_pasajes, 
                p.nombre AS nombre_paciente, 
                TIMESTAMPDIFF(YEAR, p.fecha_nacimiento, CURDATE()) AS edad_paciente, 
                p.sexo, 
                d.tipo_documento, 
                p.n_documento AS dni_paciente, 
                con.nombre_condicion,
                so.codigo AS codigo_servicioOrigen,
                so.descripcion AS nombre_servicioOrigen, 
                sd.codigo AS codigo_servicioDestino,
                c.f_emicion_cita,
                sd.descripcion AS nombre_servicioDestino,
                ct.descripcion AS ubicacion_hospital, 
                c.f_cita, 
                ct.destino, 
                r.nro_referencia, 
                r.fecha_referencia AS fecha_proceso_referencia, 
                r.motivo_referencia, 
                c.h_cita,
                c.observacion
                FROM cita c
                JOIN referencia r
                ON c.id_referencias=r.id
                JOIN pacientes p
                ON r.id_pas=p.id_paciente
                JOIN documentos d
                ON d.id= p.tipo_documento_id
                JOIN condicion con
                ON con.id_condicion=p.id_condicion
                JOIN centros_destino ct
                ON ct.id=r.ccaa_destino
                JOIN servicios so
                ON so.id=r.serv_origen
                JOIN servicios sd
                ON sd.id=r.serv_destino WHERE c.agrupado=0";
                $result = $conn->query($sql);
                if ($result->num_rows > 0): ?>
                    <table id="tablaCitas">
                        <thead>
                            <tr>
                                <th>COD. VALE</th>
                                <th>NOMBRES</th>
                                <th>DNI</th>
                                <!-- <th>CANT. PASAJES</th> -->
                                <th>SERVICIO ORIGEN</th>
                                <th>SERVICIO DESTINO</th>
                                <th>FECHA EMISIÓN CITA</th>
                            </tr>
                        </thead>
                        <tbody id="table-body">
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row["codigo_autogenerado"]; ?></td>
                                    <td><?php echo $row["nombre_paciente"]; ?></td>
                                    <td><?php echo $row["dni_paciente"]; ?></td>
                                    <!-- <td><?php echo $row["cant_pasajes"]; ?></td> -->
                                    <td><?php echo $row["nombre_servicioOrigen"]; ?></td>
                                    <td><?php echo $row["nombre_servicioDestino"]; ?></td>
                                    <td><?php echo $row["f_emicion_cita"]; ?></td>
                                    <!-- <td class="options">
                                <button class="btn btn-primary btn-generar-pdf" onclick="generarPDF(<?php echo $row['id_cita']; ?>)">Generar PDF</button>
                            </td> -->
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="link">
                        <p>Sin Vales Agrupados</p>
                    </div>
                <?php endif; ?>
            </div>
            <!-- Agrega este script al final del documento, antes de los otros scripts -->
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const filtroMes = document.getElementById('filtroMes');
                    const filtroAno = document.getElementById('filtroAno');
                    const rows = document.querySelectorAll('#tablaCitas tbody tr');

                    function filtrarTabla() {
                        const mes = filtroMes.value;
                        const ano = filtroAno.value;

                        rows.forEach(row => {
                            const fechaCita = row.querySelector('td:nth-child(6)').textContent;
                            const [anoFila, mesFila] = fechaCita.split('-');

                            const mostrarFila = (
                                (mes === '' || mesFila === mes) &&
                                (ano === '' || anoFila === ano)
                            );

                            row.style.display = mostrarFila ? '' : 'none';
                        });

                        // Actualizar contador de resultados
                        const filasVisibles = document.querySelectorAll('#tablaCitas tbody tr[style="display: table-row;"]').length;
                        document.getElementById('contadorResultados').textContent = `${filasVisibles} resultados`;
                    }

                    // Agregar evento de cambio a los selectores
                    filtroMes.addEventListener('change', filtrarTabla);
                    filtroAno.addEventListener('change', filtrarTabla);
                });
            </script>
            <script>
                const base_url = BASE_URL + "public/backend/";
                const generar_pdf = document.querySelector("#generarPdfGeneral");

                function aplicarFiltros() {
                    const mes = document.getElementById('filtroMes').value;
                    const ano = document.getElementById('filtroAno').value;

                    // Prevent page reload (assuming you don't want to reload)
                    // Comment out the following line if you still want to reload
                    // window.location.href = `?mes=${mes}&ano=${ano}`;

                    // Call the function to generate PDF with filters
                    generarPDF(mes, ano);
                }

                function generarPDF(mes, ano) {
                    fetch(base_url + "reportePDF_valesAgrupados.php", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded',
                            },
                            body: `mes=${mes}&ano=${ano}`
                        })
                        .then(response => {
                            if (!response.ok) {
                                throw new Error(`Error en la respuesta: ${response.statusText}`);
                            }
                            return response.blob();
                        })
                        .then(blob => {
                            const url = window.URL.createObjectURL(blob);
                            window.open(url, '_blank');
                            Swal.fire({
                                title: "Éxito",
                                text: "PDF generado correctamente.",
                                icon: "success",
                                customClass: {
                                    popup: "content-modal-bt",
                                    title: "titulo-modal",
                                    content: "my-swal-content",
                                    confirmButton: "button-modal-bt",
                                },
                            });
                        })
                        .catch(error => {
                            console.error('Error al generar el PDF:', error);
                            Swal.fire({
                                title: "Error",
                                text: "No se pudo generar el PDF. Intente de nuevo.",
                                icon: "error",
                                customClass: {
                                    popup: "content-modal-bt",
                                    title: "titulo-modal",
                                    content: "my-swal-content",
                                    confirmButton: "button-modal-bt",
                                },
                            });
                        });
                }

                generar_pdf.addEventListener("click", function() {
                    // Get filter values directly within the click event handler
                    const mes = document.getElementById('filtroMes').value;
                    const ano = document.getElementById('filtroAno').value;
                    generarPDF(mes, ano);
                });

                // Mantener seleccionados los filtros actuales después de recargar
                document.addEventListener('DOMContentLoaded', () => {
                    const urlParams = new URLSearchParams(window.location.search);
                    const mes = urlParams.get('mes');
                    const ano = urlParams.get('ano');

                    if (mes) document.getElementById('filtroMes').value = mes;
                    if (ano) document.getElementById('filtroAno').value = ano;
                });

                //buscador
                function filtrarTabla(tablaId, buscadorId) {
                    const input = document.getElementById(buscadorId).value.toLowerCase();
                    const rows = document.querySelectorAll(`#${tablaId} tbody tr`);

                    rows.forEach(row => {
                        let match = false;

                        Array.from(row.children).forEach(cell => {
                            if (cell.textContent.toLowerCase().includes(input)) {
                                match = true;
                            }
                        });

                        row.style.display = match ? "" : "none";
                    });
                }
            </script>


        </div>
    </main>
    <script src="../js/console-alert.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- CDN de SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="../js/codigo.js"></script>
</body>

</html>