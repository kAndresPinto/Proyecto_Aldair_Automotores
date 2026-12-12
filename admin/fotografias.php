
<?php

require_once __DIR__ . "/vehiculos/funciones.php";

// Consultar todos los vehículos y sus fotografías

$sql = "
    SELECT
        v.id,
        v.codigo,
        v.modelo,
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
        ) AS fotografia,

        (
            SELECT COUNT(*)
            FROM vehiculo_fotos f
            WHERE f.vehiculo_id = v.id
        ) AS total_fotos

    FROM vehiculos v

    INNER JOIN marcas m ON m.id = v.marca_id
    INNER JOIN lineas l ON l.id = v.linea_id

    ORDER BY v.fecha_registro DESC
";

$vehiculos = $conexion->query($sql)->fetchAll();

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Fotografías | Aldair Automotores</title>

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
    border-radius: 12px;
    padding: 22px;
    box-shadow: 0 3px 15px rgba(0,0,0,.04);
}

.foto {
    width: 100%;
    height: 170px;
    object-fit: cover;
    border-radius: 9px;
    background: #edf0f4;
}

.sin-foto {
    height: 170px;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #edf0f4;
    border-radius: 9px;
    color: #8993a4;
    font-size: 45px;
}

.tarjeta {
    border: 1px solid #e7eaf0;
    border-radius: 12px;
    padding: 12px;
    height: 100%;
}

.tarjeta h6 {
    color: #14243b;
    font-weight: bold;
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

</style>

</head>

<body>

<div class="encabezado">

    <div class="container d-flex justify-content-between align-items-center">

        <div>
            <h4 class="mb-1">
                <i class="bi bi-images"></i>
                ALDAIR AUTOMOTORES
            </h4>

            <small>Administración de fotografías</small>
        </div>

        <a href="dashboard.php" class="btn btn-outline-light">
            <i class="bi bi-arrow-left"></i>
            Dashboard
        </a>

    </div>

</div>


<div class="container py-4">

    <div class="mb-4">

        <h3 class="fw-bold" style="color:#14243b">
            Galería de vehículos
        </h3>

        <p class="text-secondary">
            Selecciona un vehículo para administrar sus fotografías.
        </p>

    </div>

    <?php mostrarMensaje(); ?>

    <div class="panel">

        <div class="row g-4">

            <?php if ($vehiculos): ?>

                <?php foreach ($vehiculos as $v): ?>

                    <div class="col-md-6 col-lg-4 col-xl-3">

                        <div class="tarjeta">

                            <?php if ($v["fotografia"]): ?>

                                <img
                                    src="../<?= e($v["fotografia"]) ?>"
                                    class="foto"
                                    alt="Fotografía del vehículo">

                            <?php else: ?>

                                <div class="sin-foto">
                                    <i class="bi bi-car-front"></i>
                                </div>

                            <?php endif; ?>

                            <div class="mt-3">

                                <h6>
                                    <?= e($v["marca"]) ?>
                                    <?= e($v["linea"]) ?>
                                </h6>

                                <p class="text-secondary small mb-2">
                                    Código: <?= e($v["codigo"]) ?>
                                    <br>
                                    Modelo: <?= e($v["modelo"]) ?>
                                </p>

                                <div class="d-flex justify-content-between mb-3">

                                    <span class="badge bg-primary">
                                        <?= (int)$v["total_fotos"] ?> fotografías
                                    </span>

                                    <?php if ($v["destacado"]): ?>
                                        <span class="badge bg-warning text-dark">
                                            Destacado
                                        </span>
                                    <?php endif; ?>

                                </div>

                                <a
                                    href="vehiculos/fotos.php?id=<?= (int)$v["id"] ?>"
                                    class="btn btn-dorado w-100">

                                    <i class="bi bi-images"></i>
                                    Administrar fotografías

                                </a>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="col-12 text-center py-5">

                    <i class="bi bi-car-front fs-1 text-secondary"></i>

                    <h5 class="mt-3">No hay vehículos registrados</h5>

                    <p class="text-secondary">
                        Primero registra un vehículo para cargar sus fotografías.
                    </p>

                    <a href="vehiculos/formulario.php" class="btn btn-dorado">
                        Registrar vehículo
                    </a>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

</body>
</html>
