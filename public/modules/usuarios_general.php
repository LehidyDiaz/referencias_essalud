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
    <title>Sistema de Control de Pasajes - EsSalud</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <style>
        .nav-sidebar {
            animation: none !important;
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

        <div class="container mt-4 mb-5 conten_form">
            <div class=" form-container">
                <div class="form-header mb-3">
                    <!-- <h2 class="form-title text-start">MAESTRO DE USUARIOS EN GENERAL</h2> -->
                    <h2 class="form-title text-start">INGRESO DE PACIENTES</h2>
                </div>
                <form class="container my-4 form_container">
                    <!-- Primera fila -->
                    <div class="row mb-3">
                        <div class="col-md-8">

                            <input type="hidden" id="id_paciente" name="id_paciente" value="">

                            <!-- Nº de DNI -->
                            <label for="dni" class="form-label">N° Documento</label>
                            <input type="number" name="dni" class="form-control mb-2" id="dni" min="0">

                            <div class="row">
                                <div class="col-md-2">
                                    <label for="tipoDocumento" class="form-label">Tipo de Documento</label>
                                    <input type="number" class="form-control mb-2" id="id_tipoDocumento" min="0"
                                        max="3">

                                </div>
                                <div class="col-md-10">
                                    <!-- <label for="otroDato" class="form-label">Otro Dato</label> -->
                                    <input type="text" class="form-control mb-2" id="nombre_Documento" disabled>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 d-flex justify-content-center align-items-center conten_img1">
                            <img src="../images/logoMain.png" alt="EsSalud Logo" class="img-fluid"
                                style="max-width: 190px;">
                        </div>
                    </div>

                    <!-- Campo de Apellidos y Nombres -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <label for="apellidosNombres" class="form-label">Apellidos y Nombres</label>
                            <input type="text" class="form-control mb-2" id="nombre">
                            <input type="hidden" id="id_paciente">
                        </div>
                    </div>

                    <!-- Fecha de nacimiento y Teléfono -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="fechaNacimiento" class="form-label">Fecha de Nacimiento</label>
                            <input type="date" class="form-control mb-2" id="fecha_na">
                        </div>
                        <div class="col-md-6">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="tel" class="form-control mb-2" id="telefono">
                        </div>
                    </div>

                    <!-- Sexo y Condición -->
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label for="sexo" class="form-label">Sexo</label>
                            <select class="form-select mb-2" id="sexo">
                                <option value="">Seleccione</option>
                                <option value="MASCULINO">Masculino</option>
                                <option value="FEMENINO">Femenino</option>
                            </select>
                        </div>
                        <div class="col-md-9">
                            <div class="row">
                                <div class="col-md-2">
                                    <label for="condicion" class="form-label">Condición</label>
                                    <input type="number" class="form-control mb-2" id="codigo_condicion" min="0">
                                    <input type="hidden" id="id_condicion">
                                </div>
                                <div class="col-md-1 img_tabla">
                                    <img src="referencia/images/tabla.png" alt="" id="ImagenServices1Condicion">
                                </div>

                                <div class="col-md-9">
                                    <input type="text" class="form-control mb-2" id="nombre_condicion" disabled>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Dirección y Referencia -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <label for="direccion" class="form-label">Dirección</label>
                            <input type="text" class="form-control mb-2" id="direccion">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-12">
                            <label for="referenciaDireccion" class="form-label">Referencia de Dirección</label>
                            <input type="text" class="form-control mb-2" id="referenciaDireccion">
                        </div>
                    </div>

                    <!-- UBIGEO y otros campos -->
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-2">
                                    <input type="hidden" id="ubicacion_id">
                                    <label for="ubigeo" class="form-label">UBIGEO</label>
                                    <input type="text" class="form-control mb-2" id="ubigeo" maxlength="6">
                                </div>
                                <div class="col-md-1 img_tabla">
                                    <img src="referencia/images/tabla.png" alt="" id="ImagenServices1UBIGEO">
                                </div>
                                <div class="col-md-9">
                                    <input type="text" class="form-control mb-2" id="Nubigeo_completo" disabled>
                                </div>
                            </div>
                        </div>

                    </div>
                    <!-- disctritos o nombre de los ubigeos -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="distrito" class="form-label">departamento</label>
                            <input type="text" class="form-control mb-2" id="departamento" disabled>
                        </div>
                        <div class="col-md-4">
                            <label for="provincia" class="form-label">Provincia</label>
                            <input type="text" class="form-control mb-2" id="provincia" disabled>
                        </div>
                        <div class="col-md-4">
                            <label for="provincia" class="form-label">Distrito</label>
                            <input type="text" class="form-control mb-2" id="distrito" disabled>
                        </div>
                    </div>

                    <!-- Procesos Creo xd-->
                    <div class="row mb-3">
                        <!-- <div class="col-md-4">
                            <label for="distrito" class="form-label">Usuario</label>
                            <input type="text" class="form-control mb-2" id="s">
                        </div> -->
                        <div class="col-md-4">
                            <label for="provincia" class="form-label">Fecha de proceso</label>
                            <input type="date" class="form-control mb-2" id="f_proceso">
                        </div>
                        <div class="col-md-4">
                            <label for="provincia" class="form-label">Hora de proceso</label>
                            <input type="time" class="form-control mb-2" id="h_proceso">
                        </div>
                    </div>

                    <!-- Botones de acción -->
                    <div class="d-flex justify-content-between mt-4 content_button">
                        <button type="button" class="btn_b" id="agregar">Agregar</button>
                        <button type="button" class="btn_b" id="actualizar">Actualizar</button>
                        <button type="button" class="btn_b" id="eliminar">Eliminar</button>
                        <button type="reset" class="btn_b">Limpiar</button>
                        <button type="button" class="btn_b" id="regresar">Regresar</button>
                    </div>
                </form>

            </div>
        </div>
    </main>

    <!-- Nuestro modal para buscar ubigeo -->
    <div class="modal fade" id="exampleModalUBIGEO" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">UBIGEO</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body overflow-auto" style="max-height: 400px;">
                    <!-- Tabla -->
                    <table class="table table-striped align-middle" id="tablaServicios1">
                        <thead>
                            <tr>
                                <th scope="col">Código</th>
                                <th scope="col">Departamento</th>
                                <th scope="col">Provincia</th>
                                <th scope="col">Distrito</th>
                                <th scope="col" style="width: 120px;">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            include '../backend/conexion.php';
                            
                            $sql = "SELECT * FROM ubicaciones";
                            $result = $conn->query($sql);
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($row['ubigeo']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['departamento']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['provincia']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['distrito']) . "</td>";

                                    echo '<td> 
                                        <button class="btn btn-sm btn-success btn-select" onclick="seleccionarubigeo(\''
                                        . htmlspecialchars($row['ubigeo']) . '\', \''
                                        . htmlspecialchars($row['departamento']) . '\', \''
                                        . htmlspecialchars($row['provincia']) . '\', \''
                                        . htmlspecialchars($row['distrito']) . '\', \''
                                        . htmlspecialchars($row['id']) . '\')"> 
                                            <i class="fas fa-check"></i> Seleccionar 
                                        </button> 
                                        </td>';
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='3' class='text-center'>No hay servicios disponibles</td></tr>";
                            }
                            $conn->close();
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer d-flex justify-content-between">
                    <input type="text" id="buscador1" class="form-control w-50" placeholder="Buscar..."
                        onkeyup="filtrarTabla('tablaServicios1', 'buscador1')" />
                    <button type="button" class="btn btn-secondary btn-cancel" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="exampleModalCondicion" tabindex="-1" aria-labelledby="exampleModalCondicionLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalCondicionLabel">Condición</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body overflow-auto" style="max-height: 400px;">
                    <!-- Tabla -->
                    <table class="table table-striped align-middle" id="tablaCondicion">
                        <thead>
                            <tr>
                                <th scope="col">Código</th>
                                <th scope="col">Nombre</th>
                                <th scope="col" style="width: 120px;">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Conexión a la base de datos
                            include '../backend/conexion.php';
                            $sql = "SELECT * FROM condicion ORDER BY codigo ASC";
                            $result = $conn->query($sql);
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($row['codigo']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['nombre_condicion']) . "</td>";
                                    echo '<td> 
            <button class="btn btn-sm btn-success btn-select" onclick="seleccionarCondicion(\''
                                        . htmlspecialchars($row['codigo']) . '\', \''
                                        . htmlspecialchars($row['nombre_condicion']) . '\', \''
                                        . htmlspecialchars($row['id_condicion']) . '\')"> 
                <i class="fas fa-check"></i> Seleccionar 
            </button> 
        </td>';
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='3' class='text-center'>No hay condiciones disponibles</td></tr>";
                            }
                            $conn->close();
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer d-flex justify-content-between">
                    <input type="text" id="buscadorCondicion" class="form-control w-50" placeholder="Buscar..."
                        onkeyup="filtrarTabla('tablaCondicion', 'buscadorCondicion')" />
                    <button type="button" class="btn btn-secondary btn-cancel" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
<script src="../js/console-alert.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- CDN de SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="../js/usuarios_general.js"></script>
    <script src="../js/codigo.js"></script>
</body>

</html>