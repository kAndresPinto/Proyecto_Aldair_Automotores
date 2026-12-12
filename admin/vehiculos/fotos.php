
<?php

require_once "funciones.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT) ?: 0;

if ($id < 1) {
    mensaje("danger", "Vehículo inválido.");
    volverListado();
}

// ==========================================
// CONSULTAR VEHÍCULO
// ==========================================

$stmt = $conexion->prepare("
    SELECT
        v.id,
        v.codigo,
        v.modelo,
        m.nombre AS marca,
        l.nombre AS linea

    FROM vehiculos v

    INNER JOIN marcas m ON m.id = v.marca_id

    INNER JOIN lineas l ON l.id = v.linea_id

    WHERE v.id = ?
");

$stmt->execute([$id]);

$vehiculo = $stmt->fetch();

if (!$vehiculo) {
    mensaje("danger", "El vehículo no existe.");
    volverListado();
}

// ==========================================
// PROCESAR ACCIONES
// ==========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verificarToken();

    $accion = $_POST["accion"] ?? "";

    try {

        // ==================================
        // SUBIR FOTOGRAFÍAS
        // ==================================

        if ($accion === "subir") {

            $archivos = $_FILES["fotografias"] ?? null;

            if (!$archivos || !isset($archivos["name"])) {
                throw new Exception("Selecciona las fotografías.");
            }

            // Contar imágenes existentes

            $stmtCount = $conexion->prepare("
                SELECT COUNT(*)
                FROM vehiculo_fotos
                WHERE vehiculo_id = ?
            ");

            $stmtCount->execute([$id]);

            $cantidadActual = (int)$stmtCount->fetchColumn();

            $nuevas = count($archivos["name"]);

            if ($cantidadActual + $nuevas > 15) {
                throw new Exception("Cada vehículo puede tener máximo 15 fotografías.");
            }

            $subidas = [];

            $conexion->beginTransaction();

            try {

                for ($i = 0; $i < $nuevas; $i++) {

                    if (
                        $archivos["error"][$i] === UPLOAD_ERR_NO_FILE
                    ) {
                        continue;
                    }

                    $archivo = [
                        "name" => $archivos["name"][$i],
                        "type" => $archivos["type"][$i],
                        "tmp_name" => $archivos["tmp_name"][$i],
                        "error" => $archivos["error"][$i],
                        "size" => $archivos["size"][$i]
                    ];

                    $ruta = subirFotografia($archivo);

                    if ($ruta === null) {
                        continue;
                    }

                    $subidas[] = $ruta;

                    $principal = ($cantidadActual === 0) ? 1 : 0;

                    $stmtFoto = $conexion->prepare("
                        INSERT INTO vehiculo_fotos (
                            vehiculo_id,
                            ruta_imagen,
                            imagen_principal,
                            orden
                        )
                        VALUES (?, ?, ?, ?)
                    ");

                    $stmtFoto->execute([
                        $id,
                        $ruta,
                        $principal,
                        $cantidadActual
                    ]);

                    $cantidadActual++;

                }

                $conexion->commit();

            } catch (Throwable $e) {

                if ($conexion->inTransaction()) {
                    $conexion->rollBack();
                }

                foreach ($subidas as $ruta) {
                    eliminarArchivoFotografia($ruta);
                }

                throw $e;

            }

            mensaje("success", "Fotografías cargadas correctamente.");

        }

        // ==================================
        // DEFINIR FOTOGRAFÍA PRINCIPAL
        // ==================================

        elseif ($accion === "principal") {

            $fotoId = filter_input(
                INPUT_POST,
                "foto_id",
                FILTER_VALIDATE_INT
            );

            if (!$fotoId) {
                throw new Exception("Fotografía inválida.");
            }

            $conexion->beginTransaction();

            $verificar = $conexion->prepare("
                SELECT id
                FROM vehiculo_fotos
                WHERE id = ?
                AND vehiculo_id = ?
            ");

            $verificar->execute([$fotoId, $id]);

            if (!$verificar->fetch()) {
                throw new Exception("La fotografía no pertenece a este vehículo.");
            }

            $conexion->prepare("
                UPDATE vehiculo_fotos
                SET imagen_principal = 0
                WHERE vehiculo_id = ?
            ")->execute([$id]);

            $conexion->prepare("
                UPDATE vehiculo_fotos
                SET imagen_principal = 1
                WHERE id = ?
                AND vehiculo_id = ?
            ")->execute([$fotoId, $id]);

            $conexion->commit();

            mensaje("success", "Fotografía principal actualizada.");

        }

        // ==================================
        // CAMBIAR ORDEN
        // ==================================

        elseif ($accion === "orden") {

            $fotoId = filter_input(
                INPUT_POST,
                "foto_id",
                FILTER_VALIDATE_INT
            );

            $orden = filter_input(
                INPUT_POST,
                "orden",
                FILTER_VALIDATE_INT
            );

            if (!$fotoId || $orden === false || $orden < 0) {
                throw new Exception("Datos de orden inválidos.");
            }

            $stmtOrden = $conexion->prepare("
                UPDATE vehiculo_fotos
                SET orden = ?
                WHERE id = ?
                AND vehiculo_id = ?
            ");

            $stmtOrden->execute([$orden, $fotoId, $id]);

            if ($stmtOrden->rowCount() === 0) {

                $verificar = $conexion->prepare("
                    SELECT id FROM vehiculo_fotos
                    WHERE id = ? AND vehiculo_id = ?
                ");

                $verificar->execute([$fotoId, $id]);

                if (!$verificar->fetch()) {
                    throw new Exception("Fotografía no encontrada.");
                }

            }

            mensaje("success", "Orden de fotografía actualizado.");

        }

        // ==================================
        // ELIMINAR FOTOGRAFÍA
        // ==================================

        elseif ($accion === "eliminar") {

            $fotoId = filter_input(
                INPUT_POST,
                "foto_id",
                FILTER_VALIDATE_INT
            );

            if (!$fotoId) {
                throw new Exception("Fotografía inválida.");
            }

            $stmtFoto = $conexion->prepare("
                SELECT *
                FROM vehiculo_fotos
                WHERE id = ?
                AND vehiculo_id = ?
            ");

            $stmtFoto->execute([$fotoId, $id]);

            $foto = $stmtFoto->fetch();

            if (!$foto) {
                throw new Exception("La fotografía no existe.");
            }

            $conexion->beginTransaction();

            $eliminar = $conexion->prepare("
                DELETE FROM vehiculo_fotos
                WHERE id = ?
                AND vehiculo_id = ?
            ");

            $eliminar->execute([$fotoId, $id]);

            // Si era la principal, seleccionar otra

            if ((int)$foto["imagen_principal"] === 1) {

                $siguiente = $conexion->prepare("
                    SELECT id
                    FROM vehiculo_fotos
                    WHERE vehiculo_id = ?
                    ORDER BY orden ASC, id ASC
                    LIMIT 1
                ");

                $siguiente->execute([$id]);

                $nuevaPrincipal = $siguiente->fetch();

                if ($nuevaPrincipal) {

                    $conexion->prepare("
                        UPDATE vehiculo_fotos
                        SET imagen_principal = 1
                        WHERE id = ?
                    ")->execute([$nuevaPrincipal["id"]]);

                }

            }

            $conexion->commit();

            eliminarArchivoFotografia($foto["ruta_imagen"]);

            mensaje("success", "Fotografía eliminada correctamente.");

        }

        else {

            throw new Exception("Acción no reconocida.");

        }

    } catch (Throwable $e) {

        if ($conexion->inTransaction()) {
            $conexion->rollBack();
        }

        error_log($e->getMessage());

        mensaje("danger", $e instanceof PDOException
            ? "No fue posible procesar la fotografía."
            : $e->getMessage()
        );

    }

    header("Location: fotos.php?id=" . $id);
    exit;

}

// ==========================================
// CONSULTAR FOTOGRAFÍAS
// ==========================================

$stmtFotos = $conexion->prepare("
    SELECT *
    FROM vehiculo_fotos
    WHERE vehiculo_id = ?
    ORDER BY imagen_principal DESC, orden ASC, id ASC
");

$stmtFotos->execute([$id]);

$fotografias = $stmtFotos->fetchAll();

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Fotografías | Aldair Automotores</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <style>

        body {
            background: #f4f6fa;
            font-family: Arial, sans-serif;
        }

        .cabecera {
            background: #14243b;
            color: white;
            padding: 20px;
        }

        .panel {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .foto-card {
            background: white;
            border: 1px solid #e9edf2;
            border-radius: 12px;
            overflow: hidden;
            height: 100%;
        }

        .foto-card img {
            width: 100%;
            height: 190px;
            object-fit: cover;
        }

        .foto-contenido {
            padding: 15px;
        }

        .principal {
            background: #fff3df;
            color: #a76e0e;
            font-size: 11px;
            padding: 5px 9px;
            border-radius: 20px;
            font-weight: bold;
        }

    </style>

</head>

<body>

<div class="cabecera">

    <div class="container d-flex justify-content-between align-items-center">

        <div>

            <h5 class="mb-1">

                <i class="bi bi-images"></i>

                ALDAIR AUTOMOTORES

            </h5>

            <small>Administración de fotografías</small>

        </div>

        <a href="index.php" class="btn btn-outline-light btn-sm">

            <i class="bi bi-arrow-left"></i>

            Volver

        </a>

    </div>

</div>


<div class="container py-4">

    <h3 class="fw-bold">

        Fotografías del vehículo

    </h3>

    <p class="text-secondary">

        <?= e($vehiculo["marca"]) ?>

        <?= e($vehiculo["linea"]) ?>

        <?= e($vehiculo["modelo"]) ?>

        | Código: <?= e($vehiculo["codigo"]) ?>

    </p>


    <?php mostrarMensaje(); ?>


    <!-- FORMULARIO SUBIR -->

    <div class="panel mb-4">

        <h5 class="fw-bold mb-3">

            <i class="bi bi-cloud-arrow-up"></i>

            Subir fotografías

        </h5>

        <form method="POST" enctype="multipart/form-data">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e($_SESSION["csrf_token"]) ?>">

            <input
                type="hidden"
                name="accion"
                value="subir">

            <div class="row g-3 align-items-end">

                <div class="col-md-9">

                    <label class="form-label">

                        Seleccionar imágenes

                    </label>

                    <input
                        type="file"
                        name="fotografias[]"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        multiple
                        required>

                    <small class="text-secondary">

                        JPG, PNG y WEBP. Máximo 5 MB por fotografía.
                        Máximo 15 fotografías por vehículo.

                    </small>

                </div>


                <div class="col-md-3">

                    <button class="btn btn-primary w-100">

                        <i class="bi bi-upload"></i>

                        Subir imágenes

                    </button>

                </div>

            </div>

        </form>

    </div>


    <!-- GALERÍA -->

    <div class="panel">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h5 class="fw-bold mb-0">

                Galería de fotografías

            </h5>

            <span class="badge bg-primary">

                <?= count($fotografias) ?> / 15 imágenes

            </span>

        </div>


        <?php if (!empty($fotografias)): ?>

            <div class="row g-4">

                <?php foreach ($fotografias as $foto): ?>

                    <div class="col-sm-6 col-lg-4 col-xl-3">

                        <div class="foto-card">

                            <img
                                src="../../<?= e($foto["ruta_imagen"]) ?>"
                                alt="Fotografía del vehículo">

                            <div class="foto-contenido">

                                <div class="mb-3">

                                    <?php if ($foto["imagen_principal"]): ?>

                                        <span class="principal">

                                            <i class="bi bi-star-fill"></i>

                                            Imagen principal

                                        </span>

                                    <?php else: ?>

                                        <span class="text-secondary small">

                                            Orden: <?= (int)$foto["orden"] ?>

                                        </span>

                                    <?php endif; ?>

                                </div>


                                <?php if (!$foto["imagen_principal"]): ?>

                                    <form method="POST" class="mb-2">

                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= e($_SESSION["csrf_token"]) ?>">

                                        <input type="hidden" name="accion" value="principal">

                                        <input
                                            type="hidden"
                                            name="foto_id"
                                            value="<?= (int)$foto["id"] ?>">

                                        <button class="btn btn-sm btn-outline-warning w-100">

                                            <i class="bi bi-star"></i>

                                            Hacer principal

                                        </button>

                                    </form>

                                <?php endif; ?>


                                <form method="POST" class="mb-2">

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= e($_SESSION["csrf_token"]) ?>">

                                    <input type="hidden" name="accion" value="orden">

                                    <input
                                        type="hidden"
                                        name="foto_id"
                                        value="<?= (int)$foto["id"] ?>">

                                    <div class="input-group input-group-sm">

                                        <input
                                            type="number"
                                            name="orden"
                                            min="0"
                                            class="form-control"
                                            value="<?= (int)$foto["orden"] ?>">

                                        <button class="btn btn-outline-primary">

                                            Guardar orden

                                        </button>

                                    </div>

                                </form>


                                <form
                                    method="POST"
                                    onsubmit="return confirm('¿Eliminar esta fotografía?');">

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= e($_SESSION["csrf_token"]) ?>">

                                    <input type="hidden" name="accion" value="eliminar">

                                    <input
                                        type="hidden"
                                        name="foto_id"
                                        value="<?= (int)$foto["id"] ?>">

                                    <button class="btn btn-sm btn-outline-danger w-100">

                                        <i class="bi bi-trash"></i>

                                        Eliminar

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="text-center py-5">

                <i class="bi bi-images fs-1 text-secondary"></i>

                <h5 class="mt-3">No hay fotografías registradas</h5>

                <p class="text-secondary">

                    Selecciona imágenes para comenzar a crear la galería del vehículo.

                </p>

            </div>

        <?php endif; ?>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
