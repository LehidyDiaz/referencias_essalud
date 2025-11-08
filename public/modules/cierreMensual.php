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
    <link rel="stylesheet" href="../css/estilos.css">

    <title>Sistema de Control de Pasajes - EsSalud</title>
    <!-- Custom styles for this template -->

    <style>
        .nav-sidebar {
            animation: none !important;
            height: 150% !important;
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
        if ($_SESSION["id_roles"] == 1):
            ?>
            <div class="container mt-3 justify-content-center pt-5 w-50">
                <div class="row">
                    <!-- Selección del mes -->
                    <div class="col-md-6 mb-3">
                        <label for="mes" class="form-label">Selecciona el mes:</label>
                        <select name="mes" id="mes_consilacion" class="form-select">
                            <option value="1">1. Enero</option>
                            <option value="2">2. Febrero</option>
                            <option value="3">3. Marzo</option>
                            <option value="4">4. Abril</option>
                            <option value="5">5. Mayo</option>
                            <option value="6">6. Junio</option>
                            <option value="7">7. Julio</option>
                            <option value="8">8. Agosto</option>
                            <option value="9">9. Septiembre</option>
                            <option value="10">10. Octubre</option>
                            <option value="11">11. Noviembre</option>
                            <option value="12">12. Diciembre</option>
                        </select>
                    </div>

                    <!-- Selección del año -->
                    <div class="col-md-6 mb-3">
                        <label for="anio" class="form-label">Selecciona el año:</label>
                        <select name="anio" id="anio_consilacion" class="form-select">
                            <?php
                            date_default_timezone_set("America/Lima");
                            $anio_actual = date("Y");
                            for ($i = $anio_actual - 2; $i <= $anio_actual + 5; $i++) {
                                $selected = ($i == $anio_actual) ? 'selected' : '';
                                echo "<option value=\"$i\" $selected>$i</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="conten_button">
                        <button id="cerrar" type="button" class="btn_b">Cerrar Mes</button>
                    </div>

                </div>
            </div>

            <?php
        else:
            ?>
            <div class="container mt-3 justify-content-center pt-5 w-50">
                <div class="row">
                    <!-- Selección del mes -->
                    <div class="col-md-6 mb-3">
                        <label for="mes" class="form-label">Selecciona el mes:</label>
                        <select name="mes" id="disabled" class="form-select" disabled>
                            <option value="1">1. Enero</option>
                        </select>
                    </div>

                    <!-- Selección del año -->
                    <div class="col-md-6 mb-3">
                        <label for="anio" class="form-label">Selecciona el año:</label>
                        <select name="anio" id="disabled_a" class="form-select" disabled>
                            <?php
                            date_default_timezone_set("America/Lima");
                            $anio_actual = date("Y");
                            for ($i = $anio_actual; $i <= $anio_actual + 5; $i++) {
                                echo "<option value=\"$i\">$i</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="conten_button">
                        <button type="button" class="btn_b" disabled>Cerrar Mes</button>
                    </div>
                    <div class="alert">
                        <div class="col-md-6 mb-3 content_alert ">
                            <p>Solo un Administrador puede cerrar el mes de consiliación</p>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        endif;
        ?>

    </main>
<script src="../js/console-alert.js"></script>
    <script src="../js/codigo.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
        </script>
    <!-- CDN de SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../js/cerrar.js"></script>
</body>

</html>