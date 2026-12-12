
<?php

require_once "funciones.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Método no permitido.");
}

verificarToken();

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    mensaje("danger", "Identificador de vehículo inválido.");
    volverListado();
}

try {

    $stmt = $conexion->prepare("
        SELECT id
        FROM vehiculos
        WHERE id = ?
    ");

    $stmt->execute([$id]);

    if (!$stmt->fetch()) {
        throw new Exception("El vehículo no existe.");
    }

    $stmtFotos = $conexion->prepare("
        SELECT ruta_imagen
        FROM vehiculo_fotos
        WHERE vehiculo_id = ?
    ");

    $stmtFotos->execute([$id]);

    $fotografias = $stmtFotos->fetchAll();

    $conexion->beginTransaction();

    // Eliminar el vehículo.
    // Las fotografías de la tabla se eliminan por ON DELETE CASCADE.

    $eliminar = $conexion->prepare("
        DELETE FROM vehiculos
        WHERE id = ?
    ");

    $eliminar->execute([$id]);

    $conexion->commit();

    // Después de confirmar la transacción,
    // eliminar los archivos físicos.

    foreach ($fotografias as $foto) {
        eliminarArchivoFotografia($foto["ruta_imagen"]);
    }

    mensaje("success", "Vehículo y fotografías eliminados correctamente.");

} catch (Throwable $e) {

    if ($conexion->inTransaction()) {
        $conexion->rollBack();
    }

    error_log($e->getMessage());

    mensaje(
        "danger",
        "No fue posible eliminar el vehículo. Verifica que no tenga registros relacionados."
    );

}

volverListado();
