
<?php

require_once "funciones.php";

// ==========================================
// CONSULTAR VEHÍCULOS
// ==========================================

$sql = "
    SELECT
        v.id,
        v.codigo,
        v.modelo,
        v.precio,
        v.estado,
        v.destacado,
        v.publicado,
        m.nombre AS marca,
        l.nombre AS linea,

        (
            SELECT f.ruta_imagen
            FROM vehiculo_fotos f
            WHERE f.vehiculo_id = v.id
            ORDER BY f.imagen_principal DESC, f.orden ASC
            LIMIT 1
        ) AS fotografia

    FROM vehiculos v

    INNER JOIN marcas m ON m.id = v.marca_id
    INNER JOIN lineas l ON l.id = v.linea_id

    ORDER BY v.fecha_registro DESC
";

$vehiculos = $conexion->query($sql)->fetchAll();

// ==========================================
// CONTADORES
// ==========================================

$total = count($vehiculos);
$disponibles = 0;
$reservados = 0;
$vendidos = 0;
$destacados = 0;

foreach ($vehiculos as $v) {

    if ($v["estado"] === "disponible") {
        $disponibles++;
    }

    if ($v["estado"] === "reservado") {
        $reservados++;
    }

    if ($v["estado"] === "vendido") {
        $vendidos++;
    }

    if ($v["destacado"]) {
        $destacados++;
    }

}

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Estados y destacados | Aldair Automotores</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<style>

body {
    background: #f4f6fa;
    font-family: Arial, sans-serif;
}

.encabezado {
    background: #14243b;
    color: white;
    padding: 22px;
}

.panel {
    background: white;
    padding: 22px;
    border-radius: 12px;
    box-shadow: 0 3px 15px rgba(0,0,0,.04);
}

.resumen {
    background: white;
    border: 1px solid #e8ebf0;
    border-radius: 12px;
    padding: 20px;
    height: 100%;
}

.resumen h3 {
    color: #14243b;
    font-weight: bold;
}

.foto {
    width: 75px;
    height: 58px;
    object-fit: cover;
    border-radius: 7px;
}

.sin-foto {
    width: 75px;
    height: 58px;
    background: #edf0f4;
    border-radius: 7px;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #8993a4;
    font-size: 25px;
}

.estado {
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: bold;
}

.disponible {
    background: #e5f7ec;
    color: #21834c;
}

.reservado {
    background: #fff3df;
    color: #b47717;
}

.vendido {
    background: #eee9fc;
    color: #6651ad;
}

.btn-dorado {
    background: #d6a13b;
    color: #14243b;
    font-weight: bold;
    border: none;
}

.btn-dorado:hover {
    background: #bd892a;
    color: white;
}

.tabla td {
    vertical-align: middle;
    font-size: 13px;
}

</style>

</head>

<body>

<div class="encabezado">

    <div class="container d-flex justify-content-between align-items-center">

        <div>

            <h4 class="mb-1">
                <i class="bi bi-tags"></i>
                ALDAIR AUTOMOTORES
            </h4>

            <small>Estados y vehículos destacados</small>

        </div>

        <a href="../dashboard.php" class="btn btn-outline-light">
            <i class="bi bi-arrow-left"></i>
            Dashboard
        </a>

    </div>

</div>


<div class="container py-4">

    <h3 class="fw-bold mb-1" style="color:#14243b">
        Estados y destacados
    </h3>

    <p class="text-secondary mb-4">
        Administra la disponibilidad y visibilidad de tus vehículos.
    </p>


    <!-- RESUMEN -->

    <div class="row g-3 mb-4">

        <div class="col-6 col-lg-3">

            <div class="resumen">
                <small class="text-secondary">Total vehículos</small>
                <h3><?= $total ?></h3>
                <i class="bi bi-car-front text-primary"></i>
            </div>

        </div>

        <div class="col-6 col-lg-3">

            <div class="resumen">
                <small class="text-secondary">Disponibles</small>
                <h3><?= $disponibles ?></h3>
                <i class="bi bi-check-circle text-success"></i>
            </div>

        </div>

        <div class="col-6 col-lg-3">

            <div class="resumen">
                <small class="text-secondary">Reservados</small>
                <h3><?= $reservados ?></h3>
                <i class="bi bi-clock text-warning"></i>
            </div>

        </div>

        <div class="col-6 col-lg-3">

            <div class="resumen">
                <small class="text-secondary">Vendidos</small>
                <h3><?= $vendidos ?></h3>
                <i class="bi bi-check2-all text-secondary"></i>
            </div>

        </div>

    </div>


    <?php mostrarMensaje(); ?>


    <div class="panel">

        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

            <h5 class="fw-bold mb-0">
                Administrar vehículos
            </h5>

            <span class="badge bg-warning text-dark">
                <i class="bi bi-star-fill"></i>
                <?= $destacados ?> destacados
            </span>

        </div>


        <div class="table-responsive">

            <table class="table table-hover tabla">

                <thead class="table-light">

                    <tr>
                        <th>Vehículo</th>
                        <th>Código</th>
                        <th>Precio</th>
                        <th>Estado</th>
                        <th>Destacado</th>
                        <th>Publicado</th>
                        <th>Guardar</th>
                    </tr>

                </thead>

                <tbody>

                <?php if ($vehiculos): ?>

                    <?php foreach ($vehiculos as $v): ?>

                        <tr>

                            <td>

                                <div class="d-flex align-items-center gap-2">

                                    <?php if ($v["fotografia"]): ?>

                                        <img
                                            src="../../<?= e($v["fotografia"]) ?>"
                                            class="foto"
                                            alt="">

                                    <?php else: ?>

                                        <div class="sin-foto">
                                            <i class="bi bi-car-front"></i>
                                        </div>

                                    <?php endif; ?>

                                    <div>

                                        <strong>
                                            <?= e($v["marca"]) ?>
                                            <?= e($v["linea"]) ?>
                                        </strong>

                                        <br>

                                        <small class="text-secondary">
                                            Modelo <?= e($v["modelo"]) ?>
                                        </small>

                                    </div>

                                </div>

                            </td>

                            <td><?= e($v["codigo"]) ?></td>

                            <td>
                                $<?= number_format((float)$v["precio"], 0, ',', '.') ?>
                            </td>

                            <td>

                                <span class="estado <?= e($v["estado"]) ?>">
                                    <?= e(ucfirst($v["estado"])) ?>
                                </span>

                            </td>

                            <td>

                                <?php if ($v["destacado"]): ?>

                                    <span class="text-warning">
                                        <i class="bi bi-star-fill"></i>
                                        Sí
                                    </span>

                                <?php else: ?>

                                    <span class="text-secondary">No</span>

                                <?php endif; ?>

                            </td>

                            <td>

                                <?php if ($v["publicado"]): ?>

                                    <span class="badge bg-success">Visible</span>

                                <?php else: ?>

                                    <span class="badge bg-secondary">Oculto</span>

                                <?php endif; ?>

                            </td>

                            <td>

                                <button
                                    type="button"
                                    class="btn btn-sm btn-primary"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modal<?= (int)$v["id"] ?>">

                                    <i class="bi bi-pencil-square"></i>
                                    Administrar

                                </button>

                            </td>

                        </tr>


                        <!-- MODAL DE ADMINISTRACIÓN -->

                        <div class="modal fade" id="modal<?= (int)$v["id"] ?>" tabindex="-1">

                            <div class="modal-dialog">

                                <div class="modal-content">

                                    <form method="POST" action="actualizar_estado.php">

                                        <div class="modal-header">

                                            <h5 class="modal-title">
                                                Administrar vehículo
                                            </h5>

                                            <button
                                                type="button"
                                                class="btn-close"
                                                data-bs-dismiss="modal">
                                            </button>

                                        </div>


                                        <div class="modal-body">

                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?= e($_SESSION["csrf_token"]) ?>">

                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?= (int)$v["id"] ?>">

                                            <p class="fw-bold">
                                                <?= e($v["marca"]) ?>
                                                <?= e($v["linea"]) ?>
                                            </p>


                                            <div class="mb-3">

                                                <label class="form-label">
                                                    Estado del vehículo
                                                </label>

                                                <select name="estado" class="form-select" required>

                                                    <option
                                                        value="disponible"
                                                        <?= $v["estado"] === "disponible" ? "selected" : "" ?>>
                                                        Disponible
                                                    </option>

                                                    <option
                                                        value="reservado"
                                                        <?= $v["estado"] === "reservado" ? "selected" : "" ?>>
                                                        Reservado
                                                    </option>

                                                    <option
                                                        value="vendido"
                                                        <?= $v["estado"] === "vendido" ? "selected" : "" ?>>
                                                        Vendido
                                                    </option>

                                                </select>

                                            </div>


                                            <div class="form-check mb-3">

                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    name="destacado"
                                                    id="destacado<?= (int)$v["id"] ?>"
                                                    value="1"
                                                    <?= $v["destacado"] ? "checked" : "" ?>>

                                                <label
                                                    class="form-check-label"
                                                    for="destacado<?= (int)$v["id"] ?>">

                                                    <i class="bi bi-star-fill text-warning"></i>
                                                    Mostrar como vehículo destacado

                                                </label>

                                            </div>


                                            <div class="form-check">

                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    name="publicado"
                                                    id="publicado<?= (int)$v["id"] ?>"
                                                    value="1"
                                                    <?= $v["publicado"] ? "checked" : "" ?>>

                                                <label
                                                    class="form-check-label"
                                                    for="publicado<?= (int)$v["id"] ?>">

                                                    Publicar en el catálogo público

                                                </label>

                                            </div>

                                        </div>


                                        <div class="modal-footer">

                                            <button
                                                type="button"
                                                class="btn btn-outline-secondary"
                                                data-bs-dismiss="modal">

                                                Cancelar

                                            </button>

                                            <button type="submit" class="btn btn-dorado">

                                                <i class="bi bi-save"></i>
                                                Guardar cambios

                                            </button>

                                        </div>

                                    </form>

                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7" class="text-center py-5">
                            No hay vehículos registrados.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
