
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="shortcut icon" href="../images/icon.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <title>Registro de Cita/vale</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <style>
        .nav-sidebar{
            animation:none !important;
            height: 100% !important;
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

        

        <div class="container table-responsive">
            <div class="container mt-4 mb-5 conten_form" id="tabla_citas">
            <div class="form-header mb-3">
                <!-- <h2 class="form-title text-start">MAESTRO DE USUARIOS EN GENERAL</h2> -->
                <h2 class="form-title text-start" style="padding-left: 0px;">VALES EMITIDOS</h2>
            </div>

        <div class="modal-footer d-flex justify-content-between">
                    <input type="text" id="buscador1" class="form-control w-50" placeholder="Buscar..." onkeyup="filtrarTabla('tablaCitas', 'buscador1')" />
                    <!-- <button type="button" class="btn btn-secondary btn-cancel" data-bs-dismiss="modal">Cerrar</button>         -->
        </div>
        
        <?php 
        include 'referencia/conexion.php';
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
                ON sd.id=r.serv_destino";
        $result = $conn->query($sql);
        if ($result->num_rows > 0): ?>
            <table id="tablaVales" class="table-hover table">
                <thead>
                    <tr>
                        <th class="text-center">COD. VALE</th>
                        <th class="text-center" >NOMBRES</th>
                        <th class="text-center">DNI</th>
                        <!-- <th>CANT. PASAJES</th> -->
                        <th class="text-center">SERVICIO ORIGEN</th>
                        <th class="text-center">SERVICIO DESTINO</th>
                        <th class="text-center">FECHA CITA</th>
                        <th class="text-center">GENERAR PDF</th>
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
                            <td><?php echo $row["f_cita"]; ?></td>
                            <td class="options">
                                <button class="btn btn-primary btn-generar-pdf" onclick="generarPDF(<?php echo $row['id_cita']; ?>)">Generar PDF</button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="link">
                <p>Sin Citas para mostrar</p>
            </div>
        <?php endif; ?>
    </div>
    


        </div>
    </main>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- CDN de SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- <script src="../js/usuarios_general.js"></script> -->
    <script src="../js/codigo.js"></script>
    
    <script>
    const base_url = BASE_URL + "public/backend/";
    const generar_pdf =document.querySelector("#generarCita");
    // Para generar tu cita y abrir el PDF en otra pestaña
    function generarPDF(idCita) {

        fetch(base_url + "reportePDF_vales.php", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `id_cita=${idCita}`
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
    // Inicializar DataTable de referencias/vales
    $(document).ready(function () {
        $('#tablaVales').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true, // Muy importante para evitar deformaciones
            "language": {
                "lengthMenu": "Mostrar _MENU_ registros por página",
                "zeroRecords": "No se encontraron registros",
                "info": "Mostrando página _PAGE_ de _PAGES_",
                "infoEmpty": "No hay registros disponibles",
                "infoFiltered": "(filtrado de _MAX_ registros en total)",
                "search": "Buscar:",
                "paginate": {
                    "first": "Primero",
                    "previous": "Anterior",
                    "next": "Siguiente",
                    "last": "Último"
                }
            }
        });
    });


    </script>
    </body>
</html>