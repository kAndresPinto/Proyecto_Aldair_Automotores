
<?php

require_once "funciones.php";

// ==========================================
// FILTROS
// ==========================================

$buscar = trim($_GET["buscar"] ?? "");
$estado = $_GET["estado"] ?? "";

$condiciones = [];
$parametros = [];

if ($buscar !== "") {

    $condiciones[] = "(
        v.codigo LIKE :buscar
        OR m.nombre LIKE :buscar
        OR l.nombre LIKE :buscar
    )";

    $parametros[":buscar"] = "%$buscar%";

}

if (in_array($estado, ["disponible", "reservado", "vendido"], true)) {

    $condiciones[] = "v.estado = :estado";

    $parametros[":estado"] = $estado;

}

$where = "";

if (!empty($condiciones)) {
    $where = "WHERE " . implode(" AND ", $condiciones);
}

// ==========================================
// CONSULTAR VEHÍCULOS
// ==========================================

$sql = "
    SELECT
        v.*,
        m.nombre AS marca,
        l.nombre AS linea,

        (
            SELECT f.ruta_imagen
            FROM vehiculo_fotos f
            WHERE f.vehiculo_id = v.id
            ORDER BY f.imagen_principal DESC, f.orden ASC
            LIMIT 1
        ) AS fotografia,

        (
            SELECT COUNT(*)
            FROM vehiculo_fotos f
            WHERE f.vehiculo_id = v.id
        ) AS total_fotos

    FROM vehiculos v

    INNER JOIN marcas m
        ON m.id = v.marca_id

    INNER JOIN lineas l
        ON l.id = v.linea_id

    $where

    ORDER BY v.fecha_registro DESC
";

$stmt = $conexion->prepare($sql);
$stmt->execute($parametros);

$vehiculos = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Vehículos | Aldair Automotores</title>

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

        .encabezado {
            background: #14243b;
            color: white;
            padding: 20px 0;
        }

        .titulo {
            font-weight: bold;
            color: #14243b;
        }

        .panel {
            background: white;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .foto {
            width: 85px;
            height: 65px;
            object-fit: cover;
            border-radius: 8px;
            background: #edf0f4;
        }

        .sin-foto {
            width: 85px;
            height: 65px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #edf0f4;
            border-radius: 8px;
            font-size: 25px;
            color: #8993a4;
        }

        .estado {
            display: inline-block;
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

        .acciones {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }

        .destacado {
            color: #d6a13b;
        }

    </style>

</head>

<body>

<div class="encabezado">

    <div class="container d-flex justify-content-between align-items-center">

        <div>

            <h4 class="mb-1">

                <i class="bi bi-car-front-fill"></i>

                ALDAIR AUTOMOTORES

            </h4>

            <small>Administración de vehículos</small>

        </div>

        <a href="../dashboard.php" class="btn btn-outline-light btn-sm">

            <i class="bi bi-arrow-left"></i>

            Dashboard

        </a>

    </div>

</div>


<div class="container py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <div>

            <h3 class="titulo">Inventario de vehículos</h3>

            <p class="text-secondary mb-0">

                Administra los automóviles registrados en el sistema.

            </p>

        </div>

        <a href="formulario.php" class="btn btn-dorado">

            <i class="bi bi-plus-circle"></i>

            Registrar vehículo

        </a>

    </div>


    <?php mostrarMensaje(); ?>


    <!-- FILTROS -->

    <div class="panel mb-4">

        <form method="GET" class="row g-3">

            <div class="col-md-6">

                <label class="form-label">Buscar vehículo</label>

                <input
                    type="text"
                    name="buscar"
                    class="form-control"
                    placeholder="Código, marca o línea..."
                    value="<?= e($buscar) ?>">

            </div>


            <div class="col-md-3">

                <label class="form-label">Estado</label>

                <select name="estado" class="form-select">

                    <option value="">Todos los estados</option>

                    <option value="disponible" <?= $estado === "disponible" ? "selected" : "" ?>>
                        Disponible
                    </option>

                    <option value="reservado" <?= $estado === "reservado" ? "selected" : "" ?>>
                        Reservado
                    </option>

                    <option value="vendido" <?= $estado === "vendido" ? "selected" : "" ?>>
                        Vendido
                    </option>

                </select>

            </div>


            <div class="col-md-3 d-flex align-items-end gap-2">

                <button class="btn btn-primary w-100">

                    <i class="bi bi-search"></i>

                    Buscar

                </button>

                <a href="index.php" class="btn btn-outline-secondary">

                    <i class="bi bi-arrow-counterclockwise"></i>

                </a>

            </div>

        </form>

    </div>


    <!-- TABLA -->

    <div class="panel">

        <div class="d-flex justify-content-between mb-3">

            <h5 class="titulo">

                Vehículos registrados

            </h5>

            <span class="badge bg-primary">

                <?= count($vehiculos) ?> vehículos

            </span>

        </div>


        <div class="table-responsive">

            <table class="table table-hover tabla">

                <thead class="table-light">

                    <tr>

                        <th>Fotografía</th>

                        <th>Vehículo</th>

                        <th>Código</th>

                        <th>Modelo</th>

                        <th>Precio</th>

                        <th>Estado</th>

                        <th>Publicación</th>

                        <th>Acciones</th>

                    </tr>

                </thead>

                <tbody>

                <?php if (!empty($vehiculos)): ?>

                    <?php foreach ($vehiculos as $v): ?>

                        <tr>

                            <td>

                                <?php if (!empty($v["fotografia"])): ?>

                                    <img
                                        src="../../<?= e($v["fotografia"]) ?>"
                                        class="foto"
                                        alt="Fotografía del vehículo">

                                <?php else: ?>

                                    <div class="sin-foto">

                                        <i class="bi bi-car-front"></i>

                                    </div>

                                <?php endif; ?>

                            </td>


                            <td>

                                <strong>

                                    <?= e($v["marca"]) ?>

                                    <?= e($v["linea"]) ?>

                                </strong>

                                <br>

                                <small class="text-secondary">

                                    <?= number_format((int)$v["kilometraje"], 0, ',', '.') ?> km

                                </small>

                                <?php if ($v["destacado"]): ?>

                                    <br>

                                    <small class="destacado">

                                        <i class="bi bi-star-fill"></i>

                                        Destacado

                                    </small>

                                <?php endif; ?>

                            </td>


                            <td><?= e($v["codigo"]) ?></td>

                            <td><?= e($v["modelo"]) ?></td>


                            <td>

                                <strong>

                                    $<?= number_format((float)$v["precio"], 0, ',', '.') ?>

                                </strong>

                            </td>


                            <td>

                                <span class="estado <?= e($v["estado"]) ?>">

                                    <?= e(ucfirst($v["estado"])) ?>

                                </span>

                            </td>


                            <td>

                                <?php if ($v["publicado"]): ?>

                                    <span class="badge bg-success">Publicado</span>

                                <?php else: ?>

                                    <span class="badge bg-secondary">Oculto</span>

                                <?php endif; ?>

                            </td>


                            <td>

                                <div class="acciones">

                                    <a
                                        href="formulario.php?id=<?= (int)$v["id"] ?>"
                                        class="btn btn-sm btn-outline-primary"
                                        title="Editar">

                                        <i class="bi bi-pencil"></i>

                                    </a>


                                    <a
                                        href="fotos.php?id=<?= (int)$v["id"] ?>"
                                        class="btn btn-sm btn-outline-success"
                                        title="Administrar fotografías">

                                        <i class="bi bi-images"></i>

                                    </a>


                                    <form
                                        action="eliminar.php"
                                        method="POST"
                                        onsubmit="return confirm('¿Estás seguro de eliminar este vehículo y todas sus fotografías?');">

                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= e($_SESSION["csrf_token"]) ?>">

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int)$v["id"] ?>">

                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Eliminar">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="8" class="text-center py-5">

                            <i class="bi bi-car-front fs-1 text-secondary"></i>

                            <h6 class="mt-3">

                                No se encontraron vehículos

                            </h6>

                            <p class="text-secondary">

                                Registra un vehículo para comenzar a administrar tu inventario.

                            </p>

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
