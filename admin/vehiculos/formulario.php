
<?php

require_once "funciones.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT) ?: 0;

$esEdicion = $id > 0;

$vehiculo = [
    "codigo" => "",
    "marca_id" => "",
    "linea_id" => "",
    "modelo" => date("Y"),
    "kilometraje" => 0,
    "transmision" => "Mecánica",
    "combustible" => "Gasolina",
    "precio" => "",
    "descripcion" => "",
    "caracteristicas" => "",
    "estado" => "disponible",
    "destacado" => 0,
    "publicado" => 1
];

if ($esEdicion) {

    $stmt = $conexion->prepare(
        "SELECT * FROM vehiculos WHERE id = ?"
    );

    $stmt->execute([$id]);

    $registro = $stmt->fetch();

    if (!$registro) {
        mensaje("danger", "El vehículo solicitado no existe.");
        volverListado();
    }

    $vehiculo = $registro;

}

$error = "";

// ==========================================
// PROCESAR FORMULARIO
// ==========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verificarToken();

    $codigo = strtoupper(trim($_POST["codigo"] ?? ""));
    $marca_id = filter_input(INPUT_POST, "marca_id", FILTER_VALIDATE_INT) ?: 0;
    $linea_id = filter_input(INPUT_POST, "linea_id", FILTER_VALIDATE_INT) ?: 0;

    $modelo = filter_input(INPUT_POST, "modelo", FILTER_VALIDATE_INT);
    $kilometraje = filter_input(INPUT_POST, "kilometraje", FILTER_VALIDATE_INT);

    $transmision = $_POST["transmision"] ?? "";
    $combustible = $_POST["combustible"] ?? "";

    $precioTexto = trim($_POST["precio"] ?? "");
    $precio = filter_var($precioTexto, FILTER_VALIDATE_FLOAT);

    $descripcion = trim($_POST["descripcion"] ?? "");
    $caracteristicas = trim($_POST["caracteristicas"] ?? "");

    $estado = $_POST["estado"] ?? "";

    $destacado = isset($_POST["destacado"]) ? 1 : 0;
    $publicado = isset($_POST["publicado"]) ? 1 : 0;

    // Mantener los datos en el formulario si ocurre un error

    $vehiculo = array_merge($vehiculo, [
        "codigo" => $codigo,
        "marca_id" => $marca_id,
        "linea_id" => $linea_id,
        "modelo" => $modelo,
        "kilometraje" => $kilometraje,
        "transmision" => $transmision,
        "combustible" => $combustible,
        "precio" => $precioTexto,
        "descripcion" => $descripcion,
        "caracteristicas" => $caracteristicas,
        "estado" => $estado,
        "destacado" => $destacado,
        "publicado" => $publicado
    ]);

    // Validaciones

    if ($codigo === "" || strlen($codigo) > 30) {

        $error = "El código es obligatorio y no debe superar 30 caracteres.";

    } elseif (!$marca_id || !$linea_id) {

        $error = "Selecciona una marca y una línea.";

    } elseif (
        !$modelo ||
        $modelo < 1900 ||
        $modelo > (int)date("Y") + 1
    ) {

        $error = "El año del modelo no es válido.";

    } elseif ($kilometraje === false || $kilometraje < 0) {

        $error = "El kilometraje no es válido.";

    } elseif (
        !in_array($transmision, ["Mecánica", "Automática", "Otra"], true)
    ) {

        $error = "Selecciona una transmisión válida.";

    } elseif (
        !in_array($combustible, [
            "Gasolina", "Diésel", "Gas",
            "Híbrido", "Eléctrico", "Otro"
        ], true)
    ) {

        $error = "Selecciona un combustible válido.";

    } elseif ($precio === false || $precio <= 0) {

        $error = "El precio debe ser mayor que cero.";

    } elseif (
        !in_array($estado, ["disponible", "reservado", "vendido"], true)
    ) {

        $error = "Selecciona un estado válido.";

    } else {

        try {

            // Verificar marca y línea

            $consultaLinea = $conexion->prepare(
                "SELECT id FROM lineas
                 WHERE id = ? AND marca_id = ? AND estado = 1"
            );

            $consultaLinea->execute([$linea_id, $marca_id]);

            if (!$consultaLinea->fetch()) {

                throw new Exception("La línea no corresponde a la marca seleccionada.");

            }

            // Verificar código único

            $sqlCodigo = "
                SELECT id
                FROM vehiculos
                WHERE codigo = ?
                AND id != ?
            ";

            $consultaCodigo = $conexion->prepare($sqlCodigo);

            $consultaCodigo->execute([$codigo, $id]);

            if ($consultaCodigo->fetch()) {

                throw new Exception("Ya existe un vehículo con ese código.");

            }

            // Guardar información

            if ($esEdicion) {

                $sql = "
                    UPDATE vehiculos SET

                        codigo = ?,
                        marca_id = ?,
                        linea_id = ?,
                        modelo = ?,
                        kilometraje = ?,
                        transmision = ?,
                        combustible = ?,
                        precio = ?,
                        descripcion = ?,
                        caracteristicas = ?,
                        estado = ?,
                        destacado = ?,
                        publicado = ?

                    WHERE id = ?
                ";

                $stmt = $conexion->prepare($sql);

                $stmt->execute([
                    $codigo,
                    $marca_id,
                    $linea_id,
                    $modelo,
                    $kilometraje,
                    $transmision,
                    $combustible,
                    $precio,
                    $descripcion,
                    $caracteristicas,
                    $estado,
                    $destacado,
                    $publicado,
                    $id
                ]);

            } else {

                $sql = "
                    INSERT INTO vehiculos (
                        codigo,
                        marca_id,
                        linea_id,
                        modelo,
                        kilometraje,
                        transmision,
                        combustible,
                        precio,
                        descripcion,
                        caracteristicas,
                        estado,
                        destacado,
                        publicado
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ";

                $stmt = $conexion->prepare($sql);

                $stmt->execute([
                    $codigo,
                    $marca_id,
                    $linea_id,
                    $modelo,
                    $kilometraje,
                    $transmision,
                    $combustible,
                    $precio,
                    $descripcion,
                    $caracteristicas,
                    $estado,
                    $destacado,
                    $publicado
                ]);

                $id = (int)$conexion->lastInsertId();

                $esEdicion = true;

            }

            // Fotografía principal opcional

            if (
                isset($_FILES["fotografia"]) &&
                $_FILES["fotografia"]["error"] !== UPLOAD_ERR_NO_FILE
            ) {

                $ruta = subirFotografia($_FILES["fotografia"]);

                $conexion->beginTransaction();

                try {

                    $conexion->prepare(
                        "UPDATE vehiculo_fotos
                         SET imagen_principal = 0
                         WHERE vehiculo_id = ?"
                    )->execute([$id]);

                    $stmtFoto = $conexion->prepare(
                        "INSERT INTO vehiculo_fotos
                         (vehiculo_id, ruta_imagen, imagen_principal, orden)
                         VALUES (?, ?, 1, 0)"
                    );

                    $stmtFoto->execute([$id, $ruta]);

                    $conexion->commit();

                } catch (Throwable $e) {

                    if ($conexion->inTransaction()) {
                        $conexion->rollBack();
                    }

                    eliminarArchivoFotografia($ruta);

                    throw $e;

                }

            }

            mensaje(
                "success",
                $esEdicion
                    ? "Vehículo guardado correctamente."
                    : "Vehículo registrado correctamente."
            );

            volverListado();

        } catch (Throwable $e) {

            error_log($e->getMessage());

            $error = $e instanceof PDOException
                ? "No fue posible guardar el vehículo. Verifica los datos."
                : $e->getMessage();

        }

    }

}

// ==========================================
// CONSULTAR MARCAS
// ==========================================

$marcas = $conexion->query(
    "SELECT id, nombre FROM marcas
     WHERE estado = 1
     ORDER BY nombre"
)->fetchAll();

$lineas = [];

if (!empty($vehiculo["marca_id"])) {

    $stmtLineas = $conexion->prepare(
        "SELECT id, nombre FROM lineas
         WHERE marca_id = ? AND estado = 1
         ORDER BY nombre"
    );

    $stmtLineas->execute([$vehiculo["marca_id"]]);

    $lineas = $stmtLineas->fetchAll();

}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= $esEdicion ? "Editar" : "Registrar" ?> vehículo | Aldair Automotores</title>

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

        .titulo {
            color: #14243b;
            font-weight: bold;
        }

        .form-label {
            font-weight: 600;
            font-size: 13px;
        }

        .form-control,
        .form-select {
            min-height: 43px;
        }

        .btn-dorado {
            background: #d6a13b;
            color: #14243b;
            font-weight: bold;
        }

        .btn-dorado:hover {
            background: #bd892a;
            color: white;
        }

    </style>

</head>

<body>

<div class="cabecera">

    <div class="container d-flex justify-content-between align-items-center">

        <h5 class="mb-0">

            <i class="bi bi-car-front-fill"></i>

            ALDAIR AUTOMOTORES

        </h5>

        <a href="index.php" class="btn btn-outline-light btn-sm">

            <i class="bi bi-arrow-left"></i>

            Volver al inventario

        </a>

    </div>

</div>


<div class="container py-4">

    <div class="mb-4">

        <h3 class="titulo">

            <?= $esEdicion ? "Editar vehículo" : "Registrar nuevo vehículo" ?>

        </h3>

        <p class="text-secondary">

            Completa la información comercial y técnica del automóvil.

        </p>

    </div>


    <div class="panel">

        <?php if ($error !== ""): ?>

            <div class="alert alert-danger">

                <?= e($error) ?>

            </div>

        <?php endif; ?>


        <form method="POST" enctype="multipart/form-data">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e($_SESSION["csrf_token"]) ?>">


            <!-- INFORMACIÓN GENERAL -->

            <h5 class="titulo mb-3">

                <i class="bi bi-info-circle"></i>

                Información general

            </h5>


            <div class="row g-3">

                <div class="col-md-4">

                    <label class="form-label">Código del vehículo *</label>

                    <input
                        type="text"
                        name="codigo"
                        class="form-control"
                        maxlength="30"
                        value="<?= e($vehiculo["codigo"]) ?>"
                        placeholder="Ejemplo: ALD-001"
                        required>

                </div>


                <div class="col-md-4">

                    <label class="form-label">Marca *</label>

                    <select
                        name="marca_id"
                        id="marca_id"
                        class="form-select"
                        required>

                        <option value="">Seleccionar marca</option>

                        <?php foreach ($marcas as $marca): ?>

                            <option
                                value="<?= (int)$marca["id"] ?>"
                                <?= (int)$vehiculo["marca_id"] === (int)$marca["id"] ? "selected" : "" ?>>

                                <?= e($marca["nombre"]) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <div class="col-md-4">

                    <label class="form-label">Línea *</label>

                    <select
                        name="linea_id"
                        id="linea_id"
                        class="form-select"
                        required>

                        <option value="">Seleccionar línea</option>

                        <?php foreach ($lineas as $linea): ?>

                            <option
                                value="<?= (int)$linea["id"] ?>"
                                <?= (int)$vehiculo["linea_id"] === (int)$linea["id"] ? "selected" : "" ?>>

                                <?= e($linea["nombre"]) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <div class="col-md-4">

                    <label class="form-label">Modelo (año) *</label>

                    <input
                        type="number"
                        name="modelo"
                        class="form-control"
                        min="1900"
                        max="<?= (int)date("Y") + 1 ?>"
                        value="<?= e($vehiculo["modelo"]) ?>"
                        required>

                </div>


                <div class="col-md-4">

                    <label class="form-label">Kilometraje *</label>

                    <input
                        type="number"
                        name="kilometraje"
                        class="form-control"
                        min="0"
                        value="<?= e($vehiculo["kilometraje"]) ?>"
                        required>

                </div>


                <div class="col-md-4">

                    <label class="form-label">Precio (COP) *</label>

                    <input
                        type="number"
                        name="precio"
                        class="form-control"
                        min="1"
                        step="0.01"
                        value="<?= e($vehiculo["precio"]) ?>"
                        placeholder="Ejemplo: 65000000"
                        required>

                </div>

            </div>


            <hr class="my-4">


            <!-- CARACTERÍSTICAS -->

            <h5 class="titulo mb-3">

                <i class="bi bi-gear"></i>

                Características técnicas

            </h5>


            <div class="row g-3">

                <div class="col-md-6">

                    <label class="form-label">Transmisión *</label>

                    <select name="transmision" class="form-select" required>

                        <?php foreach (["Mecánica", "Automática", "Otra"] as $opcion): ?>

                            <option
                                value="<?= e($opcion) ?>"
                                <?= $vehiculo["transmision"] === $opcion ? "selected" : "" ?>>

                                <?= e($opcion) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <div class="col-md-6">

                    <label class="form-label">Combustible *</label>

                    <select name="combustible" class="form-select" required>

                        <?php foreach ([
                            "Gasolina", "Diésel", "Gas",
                            "Híbrido", "Eléctrico", "Otro"
                        ] as $opcion): ?>

                            <option
                                value="<?= e($opcion) ?>"
                                <?= $vehiculo["combustible"] === $opcion ? "selected" : "" ?>>

                                <?= e($opcion) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <div class="col-12">

                    <label class="form-label">Descripción</label>

                    <textarea
                        name="descripcion"
                        class="form-control"
                        rows="4"
                        placeholder="Describe el vehículo, sus condiciones y aspectos importantes..."><?= e($vehiculo["descripcion"]) ?></textarea>

                </div>


                <div class="col-12">

                    <label class="form-label">Características técnicas</label>

                    <textarea
                        name="caracteristicas"
                        class="form-control"
                        rows="4"
                        placeholder="Ejemplo: aire acondicionado, vidrios eléctricos, sensores, cámara de reversa..."><?= e($vehiculo["caracteristicas"]) ?></textarea>

                </div>

            </div>


            <hr class="my-4">


            <!-- ESTADO Y PUBLICACIÓN -->

            <h5 class="titulo mb-3">

                <i class="bi bi-megaphone"></i>

                Estado y publicación

            </h5>


            <div class="row g-3">

                <div class="col-md-6">

                    <label class="form-label">Estado del vehículo *</label>

                    <select name="estado" class="form-select" required>

                        <?php foreach ([
                            "disponible", "reservado", "vendido"
                        ] as $opcion): ?>

                            <option
                                value="<?= e($opcion) ?>"
                                <?= $vehiculo["estado"] === $opcion ? "selected" : "" ?>>

                                <?= e(ucfirst($opcion)) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <div class="col-md-6 d-flex align-items-end gap-4 flex-wrap">

                    <div class="form-check mb-2">

                        <input
                            type="checkbox"
                            name="destacado"
                            id="destacado"
                            class="form-check-input"
                            value="1"
                            <?= $vehiculo["destacado"] ? "checked" : "" ?>>

                        <label for="destacado" class="form-check-label">

                            <i class="bi bi-star-fill text-warning"></i>

                            Vehículo destacado

                        </label>

                    </div>


                    <div class="form-check mb-2">

                        <input
                            type="checkbox"
                            name="publicado"
                            id="publicado"
                            class="form-check-input"
                            value="1"
                            <?= $vehiculo["publicado"] ? "checked" : "" ?>>

                        <label for="publicado" class="form-check-label">

                            Publicar en el catálogo

                        </label>

                    </div>

                </div>

            </div>


            <hr class="my-4">


            <!-- FOTOGRAFÍA -->

            <h5 class="titulo mb-3">

                <i class="bi bi-image"></i>

                Fotografía principal

            </h5>

            <div class="mb-4">

                <label class="form-label">

                    Seleccionar fotografía (opcional)

                </label>

                <input
                    type="file"
                    name="fotografia"
                    class="form-control"
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

                <small class="text-secondary">

                    Formatos permitidos: JPG, PNG y WEBP. Máximo 5 MB.

                    Las demás fotografías se podrán administrar después.

                </small>

            </div>


            <div class="d-flex justify-content-end gap-2">

                <a href="index.php" class="btn btn-outline-secondary">

                    Cancelar

                </a>

                <button type="submit" class="btn btn-dorado px-4">

                    <i class="bi bi-save"></i>

                    <?= $esEdicion ? "Guardar cambios" : "Registrar vehículo" ?>

                </button>

            </div>

        </form>

    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

// ==========================================
// CARGAR LÍNEAS SEGÚN MARCA
// ==========================================

const marcaSelect = document.getElementById("marca_id");
const lineaSelect = document.getElementById("linea_id");

marcaSelect.addEventListener("change", async function () {

    const marcaId = this.value;

    lineaSelect.innerHTML =
        '<option value="">Cargando líneas...</option>';

    lineaSelect.disabled = true;

    if (!marcaId) {

        lineaSelect.innerHTML =
            '<option value="">Seleccionar línea</option>';

        lineaSelect.disabled = false;

        return;

    }

    try {

        const respuesta = await fetch(
            "obtener_lineas.php?marca_id=" +
            encodeURIComponent(marcaId)
        );

        if (!respuesta.ok) {
            throw new Error("Error de comunicación.");
        }

        const lineas = await respuesta.json();

        lineaSelect.innerHTML =
            '<option value="">Seleccionar línea</option>';

        lineas.forEach(function (linea) {

            const opcion = document.createElement("option");

            opcion.value = linea.id;
            opcion.textContent = linea.nombre;

            lineaSelect.appendChild(opcion);

        });

    } catch (error) {

        lineaSelect.innerHTML =
            '<option value="">No se pudieron cargar las líneas</option>';

    } finally {

        lineaSelect.disabled = false;

    }

});

</script>

</body>
</html>
