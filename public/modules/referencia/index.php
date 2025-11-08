<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="shortcut icon" href="../../images/icon.png" type="image/x-icon">
    <link rel="stylesheet" href="css/estilous.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/fontpoppyns.css">
    <link rel="stylesheet" href="../../css/estilos.css">
    <link rel="stylesheet" type="text/css" href="../usuarios/DataTables/datatables.min.css">
    <title>Seccion referencias</title>
    <style>
        .nav-sidebar {
            animation: none !important;
        }

        #loading {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            color: white;
            font-family: Arial, sans-serif;
        }

        .spinner {
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-top: 4px solid white;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .nav-sidebar {
            animation: none !important;
            height: 100% !important;
        }

        #ImagenReferencia {
            cursor: pointer;
        }
    </style>

</head>

<body>
    <div id="loading" style="display: none;">
        <div class="spinner"></div>
        <p>Cargando, por favor espera...</p>
    </div>

    <?php
    include_once "../../../template/header.php";
    ?>
    <main class="main-content">
        <?php
        include_once "../../../template/menu.php";
        ?>

        <div class="form-container">
            <div class="form-header">
                <h2 class="form-title">Ingreso de datos del paciente con solicitud de referencia </h2>
            </div>
            <div class="contenedores">
                <form action="">
                    <div class="contenedor">
                        <div class="uno">
                            <label for="dni">N° DNI</label>
                            <input type="number" name="dni" id="dni">
                        </div>
                        <div class="dos">
                            <label for="nombre">Nombre de paciente</label>
                            <input type="text" name="nombre" id="nombre" disabled>
                            <input type="hidden" id="id_paciente">
                        </div>
                        <div class="tres">
                            <label for="sexo">Sexo</label>
                            <input type="text" name="sexo" id="sexo" disabled>
                        </div>
                    </div>
                    <div class="contenedor">
                        <div class="cuatro">
                            <label class="truncate-text" for="fecha_na">Fecha de Nacimiento</label>
                            <input type="text" name="fecha_na" id="fecha_na" disabled>
                        </div>
                        <div class="cinco">
                            <label for="num_document">N° de documento</label>
                            <div class="subcont">
                                <input class="subuno" type="text" name="num_document" id="num_document1" disabled>
                                <input class="subdos" type="text" name="num_document" id="num_document2" disabled>
                                <input class="subtres" type="text" name="num_document" id="num_document3" disabled>
                            </div>
                        </div>
                        <div class="seis">
                            <label for="direccion">Dirección</label>
                            <input type="text" name="direccion" id="direccion" disabled>
                        </div>
                    </div>
                    <section>
                        <div class="flexdirec">
                            <div class="contenedor ">
                                <div class="siete">
                                    <label for="ubigeo">Ubigeo</label>
                                    <input type="text" name="ubigeo" id="ubigeo" disabled>
                                </div>
                                <div class="ocho">
                                    <label for="tip_segu">Tipo de seguro</label>
                                    <div class="subcont">
                                        <input class="subuno" type="text" name="tip_segu" id="tip_segu1" disabled>
                                        <input class="subdos" type="text" name="tip_segu" id="tip_segu2" disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="contenedor ">
                                <div class="nueve">
                                    <label for="fecha_refe">Fecha de referencia</label>
                                    <input type="hidden" id="id_referencia">
                                    <input type="text" name="fecha_refe" id="fecha_refe">
                                </div>
                                <div class="diez">
                                    <label for="num_refe">N° de referencia</label>
                                    <input type="text" name="num_refe" id="num_refe">
                                </div>
                                <div class="conttabla">
                                    <img src="images/tabla.png" alt="" id="ImagenReferencia">
                                </div>
                            </div>
                            <div class="contenedor ">
                                <div class="once_m">
                                    <label for="motivoReferencia">Motivo de referencia</label>
                                    <select id="motivoReferencia" class="form-control">
                                        <option value="Hola" selected disabled>Seleccione una opción</option>
                                        <option value="ATENCIÓN MÉDICA AMBULATORIA">ATENCIÓN MÉDICA AMBULATORIA</option>
                                        <option value="ATENCIÓN HOSPITALARIA GENERAL">ATENCIÓN HOSPITALARIA GENERAL</option>
                                        <option value="ATENCIÓN DE EMERGENCIA">ATENCIÓN DE EMERGENCIA</option>
                                        <option value="APOYO AL DIAGNÓSTICO">APOYO AL DIAGNÓSTICO</option>
                                        <option value="OTROS PROCEDIMIENTOS">OTROS PROCEDIMIENTOS</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="container">
                            <img src="images/essalud-logo-A4C876325F-seeklogo.com.png" alt="">
                        </div>
                    </section>
                    <div class="contenedor">
                        <div class="doce">
                            <input type="hidden" id="id_servicioOrigen">
                            <label for="servicioOrigen">Serv. origen</label>
                            <input type="text" name="servicioOrigen" id="servicioOrigen">
                        </div>
                        <div class="conttabla">
                            <img src="images/tabla.png" alt="" id="ImagenServices1">
                        </div>
                        <div class="trece">
                            <input type="text" name="origenText" id="origenText">
                        </div>
                    </div>
                    <div class="contenedor">
                        <div class="doce">
                            <input type="hidden" id="id_servicioDestino">
                            <label for="ServicioDestino">Serv. destino</label>
                            <input type="text" name="ServicioDestino" id="ServicioDestino">
                        </div>
                        <div class="conttabla">
                            <img src="images/tabla.png" alt="" id="ImagenServices2">
                        </div>
                        <div class="trece">

                            <input type="text" name="destinoText" id="destinoText">
                        </div>
                    </div>
                    <div class="contenedor">
                        <div class="doce">
                            <input type="hidden" id="id_cie10">
                            <label for="cie10">1° CIE-10</label>
                            <input type="text" name="cie10" id="cie10">
                        </div>
                        <div class="conttabla">
                            <img src="images/tabla.png" alt="" id="modalCie10">
                        </div>
                        <div class="trece">

                            <input type="text" name="cie10Text" id="cie10Text">
                        </div>
                    </div>
                    <div class="contenedor">
                        <div class="doce">
                            <input type="hidden" id="id_cie12">
                            <label for="cie12">2° CIE-10</label>
                            <input type="text" name="cie12" id="cie12">
                        </div>
                        <div class="conttabla">
                            <img src="images/tabla.png" alt="" id="modalCie12">
                        </div>
                        <div class="trece">

                            <input type="text" name="cie12Text" id="cie12Text">
                        </div>
                    </div>
                    <div class="contenedor">
                        <div class="catorce">
                            <input type="hidden" id="id_destino">
                            <label class="truncate-text" for="hospitalDestino">CCAA Destino</label>
                            <input type="text" name="hospitalDestino" id="hospitalDestino">
                        </div>
                        <div class="conttabla">
                            <img src="images/tabla.png" alt="" id="FinalBoss">
                        </div>
                        <div class="inpout">
                            <input type="text" name="hospitalDestinoText" id="hospitalDestinoText">
                        </div>
                        <div class="quince">
                            <label for="ubicacion">Ubicación</label>
                            <input type="text" name="ubicacion" id="ubicacion">
                        </div>
                    </div>
                </form>

            </div>
            <section class="botones">
                <button id="agregar">Agregar</button>
                <button id="actualizar">Actualizar</button>
                <button id="eliminar">Eliminar</button>
                <button id="limpiar">Limpiar</button>
                <button id="regresar">Regresar</button>
            </section>
        </div>
    </main>
    <!-- Nuestro modal para las referencias -->
    <div class="modal fade" id="refe" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Referencias Registradas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body overflow-auto" style="max-height: 400px;">
                    <!-- Tabla -->
                    <table class="table table-striped align-middle" id="tablaReferencias">
                        <thead>
                            <tr>
                                <th scope="col">N° Referencia</th>
                                <th scope="col">Nombre</th>
                                <th scope="col">Fecha</th>
                                <th scope="col">Documento</th>
                                <th scope="col" style="width: 120px;">Acción</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
                <div class="modal-footer d-flex mr-4">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Nuestro modal para servicios -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Servicio de Origen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body overflow-auto" style="max-height: 400px;">
                    <!-- Tabla -->
                    <table class="table table-striped align-middle" id="tablaServicios1">
                        <thead>
                            <tr>
                                <th scope="col">Código</th>
                                <th scope="col">Descripción</th>
                                <th scope="col" style="width: 120px;">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            include 'conexion.php';
                            $sql = "SELECT * FROM servicios";
                            $result = $conn->query($sql);
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($row['codigo']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['descripcion']) . "</td>";
                                    echo '<td>
                                            <button class="btn btn-sm btn-success" onclick="seleccionarServicio(\'' . htmlspecialchars($row['codigo']) . '\', \'' . htmlspecialchars($row['descripcion']) . '\', \'' . htmlspecialchars($row['id']) . '\')">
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
                    <input type="text" id="buscador1" class="form-control w-50" placeholder="Buscar..." onkeyup="filtrarTabla('tablaServicios1', 'buscador1')" />
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Nuestro modal para servicios de destino -->
    <div class="modal fade" id="serviciosDes" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Servicio de destino</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body overflow-auto" style="max-height: 400px;">
                    <!-- Tabla -->
                    <table class="table table-striped align-middle" id="tablaServicios4">
                        <thead>
                            <tr>
                                <th scope="col">Código</th>
                                <th scope="col">Descripción</th>
                                <th scope="col" style="width: 120px;">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            include 'conexion.php';
                            $sql = "SELECT * FROM servicios";
                            $result = $conn->query($sql);
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($row['codigo']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['descripcion']) . "</td>";
                                    echo '<td>
                                            <button class="btn btn-sm btn-success" onclick="seleccionarServicioDes(\'' . htmlspecialchars($row['codigo']) . '\', \'' . htmlspecialchars($row['descripcion']) . '\', \'' . htmlspecialchars($row['id']) . '\')">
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
                    <input type="text" id="buscador4" class="form-control w-50" placeholder="Buscar..." onkeyup="filtrarTabla('tablaServicios4', 'buscador4')" />
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal para CIE10 -->
    <div class="modal fade" id="cie" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Diagnostico</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body overflow-auto" style="max-height: 400px;">
                    <!-- Tabla -->
                    <table class="table table-striped align-middle" id="tablaServicios2">
                        <thead>
                            <tr>
                                <th scope="col">Clave</th>
                                <th scope="col">Descripción</th>
                                <th scope="col" style="width: 120px;">Acción</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
                <div class="modal-footer d-flex mr-4">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal para CIE12 -->
    <div class="modal fade" id="cies12" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Diagnostico CIE 2</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body overflow-auto" style="max-height: 400px;">
                    <!-- Tabla -->
                    <table class="table table-striped align-middle" id="tablaServicios6">
                        <thead>
                            <tr>
                                <th scope="col">Clave</th>
                                <th scope="col">Descripción</th>
                                <th scope="col" style="width: 120px;">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer d-flex">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal del hospital destino -->
    <div class="modal fade" id="destinoHos" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Hospital Destino</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body overflow-auto" style="max-height: 400px;">
                    <!-- Tabla -->
                    <table class="table table-striped align-middle" id="tablaServicios3">
                        <thead>
                            <tr >
                                <th scope="col" class="text-start">Codigo</th>
                                <th scope="col" class="text-start">Descripción</th>
                                <th scope="col" class="text-start">Destino</th>
                                <th scope="col" class="text-start">Costo</th>

                                <th scope="col" style="width: 120px;">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            include 'conexion.php';
                            $sql = "SELECT * FROM centros_destino";
                            $result = $conn->query($sql);
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($row['codigo']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['descripcion']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['destino']) . "</td>";
                                    echo "<td>S/. " . htmlspecialchars($row['costo']) . ".00</td>";
                                    echo '<td>
                                            <button class="btn btn-sm btn-success" onclick="seleccionarHospital(\'' . htmlspecialchars($row['codigo']) . '\', \'' . htmlspecialchars($row['descripcion']) . '\', \'' . htmlspecialchars($row['destino']) . '\', \'' . htmlspecialchars($row['id']) . '\')">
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
                    <input type="text" id="buscador3" class="form-control w-50" placeholder="Buscar..." onkeyup="filtrarTabla('tablaServicios3', 'buscador3')" />

                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL DE CONFIRMACION -->
    <div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmationModalLabel">Confirmación</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    ¿Deseas actualizar los datos de referencia?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="cancelUpdate" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="acceptUpdate">Aceptar</button>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../usuarios/DataTables/datatables.min.js"></script>
    <script src="../usuarios/es-ES.js"></script>
    <script src="datable.js"></script>
    <script src="sweetalert2@11.js"></script>
    <script src="codigo.js"></script>
    <script src="referencias.js"></script>
</body>

</html>