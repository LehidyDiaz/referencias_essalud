<?php
require 'vendor/autoload.php';
require 'archivo_functions.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

if (isset($_FILES['archivos_excel']) && count($_FILES['archivos_excel']['name']) > 0) {
    $archivos = $_FILES['archivos_excel'];
    $totalArchivos = count($archivos['name']);
    $resultados = [];

    include('../reportes/db.php');
    if (!$pdo) {
        die("Error en la conexión a la base de datos.");
    }

    for ($i = 0; $i < $totalArchivos; $i++) {
        if ($archivos['error'][$i] === UPLOAD_ERR_OK) {
            $archivoTmp = $archivos['tmp_name'][$i];
            $nombreArchivo = $archivos['name'][$i];
            $contenidoArchivo = file_get_contents($archivoTmp);

            // Verificar si el archivo ya fue subido
            $verificacion = verificarArchivoExistente($pdo, $nombreArchivo, $contenidoArchivo);

            if ($verificacion['existe']) {
                $encodedMessage = urlencode(json_encode([
                    'type' => 'error',
                    'title' => 'Oops...',
                    'message' => "El archivo \"$nombreArchivo\" ya fue subido anteriormente el " . $verificacion['fecha_subida'] . ". No se procesará nuevamente."
                ]));
                header("Location: views/subir_archivo.php?message=$encodedMessage");
                exit;
            }

            try {
                $spreadsheet = IOFactory::load($archivoTmp);
                $hoja = $spreadsheet->getActiveSheet();
                $filas = $hoja->toArray();

                $tieneCoincidencias = false;
                $registrosValidos = [];
                $registrosSinCoincidencia = [];
                $registrosExcedenLimite = [];
                $filasValidas = 0;
                $filasIgnoradas = 0;
                
                // Array para contar usos de vales en el archivo actual
                $conteoValesArchivo = [];

                // Primero, contamos los vales en el archivo actual
                foreach ($filas as $fila) {
                    if (esFilaValida($fila)) {
                        $num_boleto = trim($fila[5]);
                        if (!isset($conteoValesArchivo[$num_boleto])) {
                            $conteoValesArchivo[$num_boleto] = 1;
                        } else {
                            $conteoValesArchivo[$num_boleto]++;
                        }
                    }
                }

                foreach ($filas as $index => $fila) {
                    if (!esFilaValida($fila)) {
                        $filasIgnoradas++;
                        continue;
                    }

                    $DNI = trim($fila[1]);
                    $num_boleto = trim($fila[5]);
                    $fecha_cita = formatFecha(trim($fila[7]));

                    // Verificar coincidencia con citas existentes
                    $query = "
                        SELECT COUNT(*) 
                        FROM referencia r
                        INNER JOIN pacientes p ON r.id_pas = p.id_paciente
                        INNER JOIN cita c ON c.id_referencias = r.id
                        WHERE p.n_documento = :DNI 
                        AND DATE(c.f_cita) = DATE(:fecha_cita)
                        AND c.codigo_autogenerado = :num_boleto
                    ";

                    $stmt = $pdo->prepare($query);
                    $stmt->execute([
                        ':DNI' => $DNI,
                        ':fecha_cita' => $fecha_cita,
                        ':num_boleto' => $num_boleto
                    ]);
                    $coincideCita = $stmt->fetchColumn() > 0;

                    if ($coincideCita) {
                        $tieneCoincidencias = true;

                        // Contar usos existentes en la base de datos
                        $queryBoleto = "
                            SELECT COUNT(*) 
                            FROM pasajes_transporte 
                            WHERE num_boleto = :num_boleto
                        ";
                        $stmtBoleto = $pdo->prepare($queryBoleto);
                        $stmtBoleto->execute([':num_boleto' => $num_boleto]);
                        $usosExistentes = $stmtBoleto->fetchColumn();

                        // Verificar si el total de usos (existentes + nuevos) excede 4
                        if ($usosExistentes + $conteoValesArchivo[$num_boleto] <= 4) {
                            $registrosValidos[] = $fila;
                        } else {
                            $registrosExcedenLimite[] = [
                                'DNI' => $DNI,
                                'num_boleto' => $num_boleto,
                                'fecha_cita' => $fecha_cita,
                                'nombre_apellido' => trim($fila[2])
                            ];
                        }
                    } else {
                        $registrosSinCoincidencia[] = [
                            'DNI' => $DNI,
                            'num_boleto' => $num_boleto,
                            'fecha_cita' => $fecha_cita,
                            'nombre_apellido' => trim($fila[2])
                        ];
                    }
                }

                if (!$tieneCoincidencias) {
                    $encodedMessage = urlencode(json_encode([
                        'type' => 'error',
                        'title' => '¡Error!',
                        'message' => "El archivo \"$nombreArchivo\" no tiene coincidencias con ningún paciente registrado. No se procesará."
                    ]));
                    header("Location: views/subir_archivo.php?message=$encodedMessage");
                    exit;
                }

                $pdo->beginTransaction();

                // Insertar archivo primero para obtener el id
                $stmtArchivo = $pdo->prepare("INSERT INTO archivos_subidos (nombre_archivo, fecha_subida, cantidad_registros, hash_archivo) 
                                            VALUES (?, NOW(), ?, ?)");
                $stmtArchivo->execute([$nombreArchivo, count($registrosValidos), $verificacion['hash']]);
                $idArchivo = $pdo->lastInsertId();

                if (!$idArchivo) {
                    throw new Exception("Error al registrar el archivo");
                }

                // Insertar registros válidos
                foreach ($registrosValidos as $fila) {
                    $query = "INSERT INTO pasajes_transporte (folio, DNI, nombre_apellido, fecha_emision, p_a, 
                             num_boleto, fecha_cita, fecha_pasaje, destino, valor, id_archivo_subido) 
                             VALUES (:folio, :DNI, :nombre_apellido, :fecha_emision, :p_a, 
                             :num_boleto, :fecha_cita, :fecha_pasaje, :destino, :valor, :id_archivo_subido)";

                    $stmt = $pdo->prepare($query);
                    $result = $stmt->execute([
                        ':folio' => trim($fila[0]),
                        ':DNI' => trim($fila[1]),
                        ':nombre_apellido' => trim($fila[2]),
                        ':fecha_emision' => formatFecha(trim($fila[3])),
                        ':p_a' => trim($fila[4]),
                        ':num_boleto' => trim($fila[5]),
                        ':fecha_cita' => formatFecha(trim($fila[7])),
                        ':fecha_pasaje' => formatFecha(trim($fila[8])),
                        ':destino' => trim($fila[9]),
                        ':valor' => str_replace(['S/', ' '], '', trim($fila[10])),
                        ':id_archivo_subido' => $idArchivo
                    ]);

                    if ($result) {
                        $filasValidas++;
                    }
                }

                $pdo->commit();

                $mensajeAdicional = "";
                if (!empty($registrosExcedenLimite)) {
                    $mensajeAdicional = " Se omitieron " . count($registrosExcedenLimite) . 
                                      " registros que excedían el límite de 4 usos por número de vale.";
                }

                $encodedMessage = urlencode(json_encode([
                    'type' => 'success',
                    'title' => 'Archivo procesado exitosamente',
                    'message' => "Se procesaron $filasValidas registros del archivo: $nombreArchivo." . $mensajeAdicional
                ]));

                header("Location: views/subir_archivo.php?message=$encodedMessage");
                exit;

            } catch (Exception $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                $mensajeError = "Error procesando $nombreArchivo: " . $e->getMessage();
                $encodedMessage = urlencode(json_encode([
                    'type' => 'error',
                    'title' => '¡Error!',
                    'message' => $mensajeError
                ]));
                header("Location: views/subir_archivo.php?message=$encodedMessage");
                exit;
            }
        }
    }
} elseif (isset($_POST['eliminar_archivo'])) {
    $idArchivo = $_POST['id_archivo'];
    $resultado = eliminarRegistrosArchivo($pdo, $idArchivo);

    $encodedMessage = urlencode(json_encode([
        'type' => $resultado['success'] ? 'success' : 'error',
        'title' => $resultado['success'] ? 'Éxito' : 'Error',
        'message' => $resultado['message']
    ]));

    header("Location: views/subir_archivo.php?message=$encodedMessage");
    exit;
}
?>