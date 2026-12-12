
<?php

require_once "funciones.php";

header("Content-Type: application/json; charset=utf-8");

$marcaId = filter_input(
    INPUT_GET,
    "marca_id",
    FILTER_VALIDATE_INT
);

if (!$marcaId || $marcaId < 1) {
    echo json_encode([]);
    exit;
}

try {

    $stmt = $conexion->prepare("
        SELECT id, nombre
        FROM lineas
        WHERE marca_id = ?
        AND estado = 1
        ORDER BY nombre
    ");

    $stmt->execute([$marcaId]);

    echo json_encode(
        $stmt->fetchAll(),
        JSON_UNESCAPED_UNICODE
    );

} catch (PDOException $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        "error" => "No fue posible consultar las líneas."
    ]);

}
