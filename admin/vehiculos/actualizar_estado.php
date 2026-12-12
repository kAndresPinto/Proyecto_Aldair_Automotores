
<?php

require_once "funciones.php";

// Solo permitir solicitudes POST

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Método no permitido.");
}

// Verificar token de seguridad

verificarToken();

// Recibir datos

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

$estado = $_POST["estado"] ?? "";

$destacado = isset($_POST["destacado"]) ? 1 : 0;

$publicado = isset($_POST["publicado"]) ? 1 : 0;

// Validaciones

if (!$id || $id < 1) {

    mensaje("danger", "El vehículo seleccionado no es válido.");

    header("Location: estados.php");
    exit;

}

if (!in_array($estado, [
    "disponible",
    "reservado",
    "vendido"
], true)) {

    mensaje("danger", "El estado seleccionado no es válido.");

    header("Location: estados.php");
    exit;

}

try {

    // Verificar que el vehículo exista

    $consulta = $conexion->prepare("
        SELECT id
        FROM vehiculos
        WHERE id = ?
    ");

    $consulta->execute([$id]);

    if (!$consulta->fetch()) {
        throw new Exception("El vehículo no existe.");
    }

    // Actualizar estado, destacado y publicación

    $sql = "
        UPDATE vehiculos

        SET
            estado = ?,
            destacado = ?,
            publicado = ?

        WHERE id = ?
    ";

    $stmt = $conexion->prepare($sql);

    $stmt->execute([
        $estado,
        $destacado,
        $publicado,
        $id
    ]);

    mensaje(
        "success",
        "Estado y configuración del vehículo actualizados correctamente."
    );

} catch (Throwable $e) {

    error_log($e->getMessage());

    mensaje(
        "danger",
        "No fue posible actualizar la información del vehículo."
    );

}

header("Location: estados.php");
exit;
