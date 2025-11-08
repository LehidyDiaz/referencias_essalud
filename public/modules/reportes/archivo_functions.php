<?php
require_once '../reportes/db.php'; 

function puedeEliminarArchivo($fechaSubida)
{
    $fechaActual = new DateTime();
    $fechaSubidaObj = new DateTime($fechaSubida);
    $diferencia = $fechaActual->diff($fechaSubidaObj);
    $horasTranscurridas = ($diferencia->days * 24) + $diferencia->h;
    return $horasTranscurridas <= 72;
}

// Nueva función para eliminar registros de un archivo específico
function eliminarRegistrosArchivo($pdo, $idArchivo)
{
    try {
        $pdo->beginTransaction();

        // Obtener información del archivo
        $stmt = $pdo->prepare("SELECT nombre_archivo, fecha_subida FROM archivos_subidos WHERE id = ?");
        $stmt->execute([$idArchivo]);
        $archivo = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$archivo) {
            throw new Exception("Archivo no encontrado");
        }

        if (!puedeEliminarArchivo($archivo['fecha_subida'])) {
            throw new Exception("No se puede eliminar el archivo después de 72 horas de su subida");
        }

        // Obtener los DNIs y números de boleto del archivo
        $stmt = $pdo->prepare("SELECT DNI, num_boleto FROM pasajes_transporte WHERE id_archivo_subido = ?");
        $stmt->execute([$idArchivo]);
        $registros = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Eliminar los registros de pasajes_transporte
        $stmt = $pdo->prepare("DELETE FROM pasajes_transporte WHERE id_archivo_subido = ?");
        $stmt->execute([$idArchivo]);

        // Eliminar el registro del archivo
        $stmt = $pdo->prepare("DELETE FROM archivos_subidos WHERE id = ?");
        $stmt->execute([$idArchivo]);

        $pdo->commit();
        return [
            'success' => true,
            'message' => "Archivo eliminado correctamente: {$archivo['nombre_archivo']}"
        ];
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        return [
            'success' => false,
            'message' => $e->getMessage()
        ];
    }
}

// Modificación de la función de verificación para incluir el número de vale
function registrarArchivoSubido($pdo, $nombreArchivo, $cantidadRegistros, $hashArchivo) {
    try {
        $stmt = $pdo->prepare("INSERT INTO archivos_subidos (nombre_archivo, fecha_subida, cantidad_registros, hash_archivo) 
                              VALUES (?, NOW(), ?, ?)");
        $result = $stmt->execute([$nombreArchivo, $cantidadRegistros, $hashArchivo]);
        
        if ($result) {
            return $pdo->lastInsertId();
        }
        return false;
    } catch (Exception $e) {
        return false;
    }
}



function verificarArchivoExistente($pdo, $nombreArchivo, $contenidoArchivo) {
    $hashArchivo = hash('sha256', $contenidoArchivo);
    
    $stmt = $pdo->prepare("SELECT id, fecha_subida FROM archivos_subidos WHERE hash_archivo = ?");
    $stmt->execute([$hashArchivo]);
    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($resultado) {
        return [
            'existe' => true,
            'fecha_subida' => $resultado['fecha_subida'],
            'hash' => $hashArchivo
        ];
    }
    
    return [
        'existe' => false,
        'hash' => $hashArchivo
    ];
}

function esFilaValida($fila)
{
    $filaFiltrada = array_filter($fila, function ($valor) {
        return $valor !== null && trim($valor) !== '';
    });

    if (empty($filaFiltrada)) {
        return false;
    }

    $primeraColumna = strtolower(trim($fila[0] ?? ''));
    if (
        stripos($primeraColumna, 'ruta') !== false ||
        stripos($primeraColumna, 'folio') !== false ||
        stripos($primeraColumna, 'dni') !== false
    ) {
        return false;
    }

    $folio = trim($fila[0] ?? '');
    $dni = trim($fila[1] ?? '');
    $nombre = trim($fila[2] ?? '');

    return !empty($folio) && !empty($dni) && !empty($nombre);
}

function formatFecha($fecha)
{
    if (empty($fecha)) return null;
    $fechaObj = DateTime::createFromFormat('d/m/Y', $fecha);
    return $fechaObj ? $fechaObj->format('Y-m-d') : null;
}

?>