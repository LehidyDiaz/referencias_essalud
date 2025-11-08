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
    <style>
        .nav-sidebar {
            animation: none !important;
            height: 150%;
        }
    </style>
</head>

<body>
    <?php //include '../db.php'; ?>
    <?php include_once "../../../../template/header.php"; ?>

    <div class="d-flex">
        <?php include_once "../../../../template/menu.php"; ?>
        <!-- SUBIR EXCEL -->
        <main class="container-fluid p-4">
            <div id="excel-contenedor">
                <div class="header-container">
                    <h5 class="excel-titulo">SUBIR EXCEL</h5>
                </div>
                <form action="../subir_excel.php" method="post" enctype="multipart/form-data">
                    <div class="drag-area" id="drag-area">
                        <p class="drag-text">ARRASTRE LOS ARCHIVOS PARA SUBIRLO</p>
                        <p class="or-text">O</p>
                        <label for="file-input" class="btn-upload">Seleccionar archivo</label>
                        <input type="file" id="file-input" name="archivos_excel[]" accept=".xlsx, .xls" multiple />
                    </div>
                    <div class="contenedor-botones">
                        <button type="submit" class="btn-subir">Guardar cambios</button>
                        <button type="button" class="btn-cancelar" onclick="cancelarSubida()">Cancelar</button>
                    </div>
                </form>
                <!-- Lista de archivos subidos -->
                <div class="files-list">
                    <h5 class="mb-3">Archivos subidos</h5>
                    <?php
                    require_once "../db.php";
                    // Consultar archivos subidos
                    $query = "SELECT id, nombre_archivo, fecha_subida, cantidad_registros 
                                     FROM archivos_subidos 
                                     ORDER BY fecha_subida DESC";
                    $stmt = $pdo->query($query);
                    $archivos = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
                    if (count($archivos) > 0): ?>
                        <?php foreach ($archivos as $archivo): ?>
                            <div class="file-item">
                                <div class="file-info">
                                    <i class="fas fa-file-excel file-icon"></i>
                                    <div>
                                        <div><?php echo htmlspecialchars($archivo['nombre_archivo']); ?></div>
                                        <small class="text-muted">
                                            Subido el: <?php echo date('d/m/Y H:i', strtotime($archivo['fecha_subida'])); ?> -
                                            Registros: <?php echo $archivo['cantidad_registros']; ?>
                                        </small>
                                    </div>
                                </div>
                                <form method="POST" action="../subir_excel.php" data-archivo-id="<?php echo $archivo['id']; ?>"
                                    onsubmit="return false;">
                                    <input type="hidden" name="eliminar_archivo" value="1">
                                    <input type="hidden" name="id_archivo" value="<?php echo $archivo['id']; ?>">
                                    <button type="button" class="btn btn-danger btn-sm"
                                        onclick="handleDelete(event, <?php echo $archivo['id']; ?>, '<?php echo $archivo['nombre_archivo']; ?>')">
                                        <i class="fas fa-trash-alt"></i> Eliminar
                                    </button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="no-files">
                            <p>No hay archivos subidos</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>



    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Obtener el mensaje de la URL
            const urlParams = new URLSearchParams(window.location.search);
            const messageParam = urlParams.get('message');

            if (messageParam) {
                try {
                    const message = JSON.parse(decodeURIComponent(messageParam));

                    Swal.fire({
                        icon: message.type,
                        title: message.title,
                        html: `${message.message}
                          ${message.details ? '<br><br>' + message.details : ''}`,
                        confirmButtonText: 'Aceptar'
                    }).then(() => {
                        // Limpiar el parámetro de la URL después de mostrar el mensaje
                        const newUrl = window.location.pathname;
                        window.history.replaceState({}, document.title, newUrl);
                    });
                } catch (e) {
                    console.error('Error al procesar el mensaje:', e);
                }
            }
        });

        // Eventos para el área de arrastrar y soltar archivos
        const dragArea = document.getElementById("drag-area");
        const fileInput = document.getElementById("file-input");

        ["dragenter", "dragover"].forEach((eventName) => {
            dragArea.addEventListener(eventName, (e) => {
                e.preventDefault();
                dragArea.style.borderColor = "#4f7f95";
            });
        });

        ["dragleave", "drop"].forEach((eventName) => {
            dragArea.addEventListener(eventName, (e) => {
                e.preventDefault();
                dragArea.style.borderColor = "#ccc";
            });
        });

        // Subir archivo al soltar
        dragArea.addEventListener("drop", (e) => {
            e.preventDefault();
            const file = e.dataTransfer.files[0];
            if (file) {
                fileInput.files = e.dataTransfer.files;
                alert(`Archivo seleccionado: ${file.name}`);
            }
        });

        // Subir archivo desde input
        fileInput.addEventListener("change", () => {
            const file = fileInput.files[0];
            if (file) {
                alert(`Archivo seleccionado: ${file.name}`);
            }
        });

        function cancelarSubida() {
            document.getElementById('file-input').value = ''; // Limpia el input file
            alert('Subida de archivo cancelada.');
        }




        async function confirmarEliminacion(nombreArchivo) {
            const result = await Swal.fire({
                title: '¿Estás seguro?',
                html: `¿Deseas eliminar el archivo "<strong>${nombreArchivo}</strong>"?<br>Esta acción no se puede deshacer.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar',
                allowOutsideClick: false, // Evita que se cierre al hacer clic fuera
                allowEscapeKey: false     // Evita que se cierre con la tecla ESC
            });

            return result.isConfirmed;
        }




        async function handleDelete(event, id, nombreArchivo) {
            event.preventDefault();

            const confirmado = await confirmarEliminacion(nombreArchivo);

            if (confirmado) {
                const form = document.querySelector(`form[data-archivo-id="${id}"]`);
                if (form) {
                    form.submit();
                }
            }
        }    </script>
</body>

</html>