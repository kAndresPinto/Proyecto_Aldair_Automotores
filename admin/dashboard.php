<?php

session_start();

require_once "../config/conexion.php";

// ==========================================
// VALIDAR SESIÓN
// ==========================================

if (!isset($_SESSION["usuario_id"])) {
    header("Location: ../index.php");
    exit;
}

$nombreUsuario = $_SESSION["usuario_nombre"] ?? "Administrador";
$rolUsuario = $_SESSION["usuario_rol"] ?? "editor";

// ==========================================
// FUNCIÓN PARA PROTEGER LOS TEXTOS
// ==========================================

function e($valor)
{
    return htmlspecialchars(
        (string) ($valor ?? ""),
        ENT_QUOTES,
        "UTF-8"
    );
}

// ==========================================
// CONSULTAR ESTADÍSTICAS
// ==========================================

try {

    $sqlEstadisticas = "
        SELECT
            COUNT(*) AS total,

            SUM(CASE
                WHEN estado = 'disponible' THEN 1
                ELSE 0
            END) AS disponibles,

            SUM(CASE
                WHEN estado = 'reservado' THEN 1
                ELSE 0
            END) AS reservados,

            SUM(CASE
                WHEN estado = 'vendido' THEN 1
                ELSE 0
            END) AS vendidos,

            SUM(CASE
                WHEN destacado = 1 THEN 1
                ELSE 0
            END) AS destacados

        FROM vehiculos
    ";

    $estadisticas = $conexion
        ->query($sqlEstadisticas)
        ->fetch();

    // ======================================
    // CONTACTOS PENDIENTES
    // ======================================

    $sqlContactos = "
        SELECT COUNT(*)
        FROM contactos
        WHERE estado = 'pendiente'
    ";

    $contactosPendientes = (int) 
        $conexion->query($sqlContactos)->fetchColumn();

    // ======================================
    // SOLICITUDES DE VENTA PENDIENTES
    // ======================================

    $sqlSolicitudes = "
        SELECT COUNT(*)
        FROM solicitudes_venta
        WHERE estado = 'pendiente'
    ";

    $solicitudesPendientes = (int) 
        $conexion->query($sqlSolicitudes)->fetchColumn();

    // ======================================
    // ÚLTIMOS VEHÍCULOS REGISTRADOS
    // ======================================

    $sqlVehiculos = "
        SELECT
            v.id,
            v.codigo,
            v.modelo,
            v.precio,
            v.estado,
            v.destacado,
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

        INNER JOIN marcas m
            ON m.id = v.marca_id

        INNER JOIN lineas l
            ON l.id = v.linea_id

        ORDER BY v.fecha_registro DESC

        LIMIT 5
    ";

    $ultimosVehiculos = $conexion
        ->query($sqlVehiculos)
        ->fetchAll();

    // ======================================
    // ÚLTIMOS CONTACTOS
    // ======================================

    $sqlUltimosContactos = "
        SELECT
            id,
            nombre,
            telefono,
            asunto,
            estado,
            fecha_registro

        FROM contactos

        ORDER BY fecha_registro DESC

        LIMIT 5
    ";

    $ultimosContactos = $conexion
        ->query($sqlUltimosContactos)
        ->fetchAll();

} catch (PDOException $ex) {

    error_log($ex->getMessage());

    die("Error al consultar la información del dashboard.");

}

// ==========================================
// TOKEN PARA CERRAR SESIÓN
// ==========================================

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$token = $_SESSION["csrf_token"];

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | Aldair Automotores</title>

    <!-- BOOTSTRAP -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- ICONOS -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {

            --azul: #14243b;
            --azul-claro: #1d3452;
            --dorado: #d6a13b;
            --fondo: #f4f6fa;
            --texto: #263449;
            --gris: #8993a4;
            --blanco: #ffffff;

        }

        * {
            box-sizing: border-box;
        }

        body {

            margin: 0;

            font-family: Arial, Helvetica, sans-serif;

            background: var(--fondo);

            color: var(--texto);

        }

        /* =================================
           SIDEBAR
        ================================= */

        .sidebar {

            position: fixed;

            top: 0;
            left: 0;
            bottom: 0;

            width: 260px;

            background: var(--azul);

            color: white;

            padding: 22px 16px;

            z-index: 1000;

            overflow-y: auto;

            transition: .3s;

        }

        .marca {

            display: flex;

            align-items: center;

            gap: 12px;

            padding: 5px 10px 27px;

            border-bottom: 1px solid rgba(255, 255, 255, .12);

            margin-bottom: 25px;

        }

        .marca-icono {

            width: 45px;

            height: 45px;

            display: flex;

            align-items: center;

            justify-content: center;

            background: var(--dorado);

            color: var(--azul);

            border-radius: 12px;

            font-size: 24px;

        }

        .marca h5 {

            font-size: 16px;

            font-weight: bold;

            margin: 0;

            color: var(--dorado);

        }

        .marca small {

            font-size: 10px;

            color: #cbd2dc;

            letter-spacing: 1px;

        }

        .menu-titulo {

            color: #8797ac;

            font-size: 10px;

            font-weight: bold;

            letter-spacing: 1.5px;

            padding: 10px 12px;

            margin-top: 12px;

        }

        .menu-link {

            display: flex;

            align-items: center;

            gap: 13px;

            padding: 12px 14px;

            margin-bottom: 5px;

            color: #cbd4e0;

            text-decoration: none;

            border-radius: 8px;

            font-size: 13px;

            transition: .2s;

        }

        .menu-link i {

            font-size: 17px;

            width: 20px;

        }

        .menu-link:hover,
        .menu-link.activo {

            background: var(--azul-claro);

            color: var(--dorado);

        }

        .menu-link.activo {

            border-left: 3px solid var(--dorado);

        }

        .sidebar-footer {

            border-top: 1px solid rgba(255, 255, 255, .12);

            margin-top: 30px;

            padding-top: 20px;

        }

        /* =================================
           CONTENIDO PRINCIPAL
        ================================= */

        .contenido {

            margin-left: 260px;

            min-height: 100vh;

        }

        .topbar {

            background: white;

            min-height: 75px;

            display: flex;

            justify-content: space-between;

            align-items: center;

            padding: 15px 30px;

            border-bottom: 1px solid #e9edf2;

        }

        .topbar h6 {

            font-weight: bold;

            margin: 0;

            color: var(--azul);

        }

        .usuario {

            display: flex;

            align-items: center;

            gap: 12px;

        }

        .usuario-icono {

            width: 40px;

            height: 40px;

            border-radius: 50%;

            display: flex;

            align-items: center;

            justify-content: center;

            background: #edf1f7;

            color: var(--azul);

            font-size: 19px;

        }

        .contenido-principal {

            padding: 30px;

        }

        .bienvenida h2 {

            font-size: 24px;

            font-weight: bold;

            color: var(--azul);

        }

        .bienvenida p {

            color: var(--gris);

            font-size: 13px;

        }

        /* =================================
           TARJETAS DE ESTADÍSTICAS
        ================================= */

        .estadistica {

            background: white;

            border-radius: 13px;

            padding: 22px;

            border: 1px solid #edf0f4;

            height: 100%;

            transition: .2s;

        }

        .estadistica:hover {

            transform: translateY(-3px);

            box-shadow: 0 8px 25px rgba(20, 36, 59, .08);

        }

        .estadistica-superior {

            display: flex;

            justify-content: space-between;

            align-items: center;

        }

        .estadistica-icono {

            width: 46px;

            height: 46px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 12px;

            font-size: 21px;

        }

        .icono-azul {
            background: #e9f0fb;
            color: #3973c5;
        }

        .icono-verde {
            background: #e7f7ee;
            color: #259b5b;
        }

        .icono-naranja {
            background: #fff2df;
            color: #d58b21;
        }

        .icono-morado {
            background: #f0eaff;
            color: #8358c9;
        }

        .estadistica h3 {

            font-size: 29px;

            font-weight: bold;

            margin-top: 20px;

            margin-bottom: 5px;

            color: var(--azul);

        }

        .estadistica p {

            color: var(--gris);

            font-size: 12px;

            margin: 0;

        }

        /* =================================
           PANELES
        ================================= */

        .panel {

            background: white;

            border: 1px solid #edf0f4;

            border-radius: 13px;

            padding: 22px;

            height: 100%;

        }

        .panel-titulo {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 22px;

        }

        .panel-titulo h5 {

            font-size: 16px;

            font-weight: bold;

            color: var(--azul);

            margin: 0;

        }

        .tabla {

            width: 100%;

            border-collapse: collapse;

        }

        .tabla th {

            color: #8a95a5;

            font-size: 11px;

            text-transform: uppercase;

            padding: 13px 10px;

            background: #f8f9fb;

            white-space: nowrap;

        }

        .tabla td {

            padding: 13px 10px;

            font-size: 12px;

            border-bottom: 1px solid #f0f2f5;

            vertical-align: middle;

        }

        .vehiculo-imagen {

            width: 53px;

            height: 43px;

            object-fit: cover;

            border-radius: 7px;

            background: #edf0f4;

        }

        .sin-imagen {

            width: 53px;

            height: 43px;

            display: flex;

            align-items: center;

            justify-content: center;

            background: #edf0f4;

            border-radius: 7px;

            color: #8c97a8;

            font-size: 20px;

        }

        .estado {

            display: inline-block;

            padding: 5px 9px;

            border-radius: 20px;

            font-size: 10px;

            font-weight: bold;

        }

        .estado-disponible {

            color: #21834c;

            background: #e5f7ec;

        }

        .estado-reservado {

            color: #b47717;

            background: #fff3df;

        }

        .estado-vendido {

            color: #6651ad;

            background: #eee9fc;

        }

        .contacto-item {

            display: flex;

            align-items: center;

            gap: 12px;

            padding: 13px 0;

            border-bottom: 1px solid #f0f2f5;

        }

        .contacto-icono {

            width: 39px;

            height: 39px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 50%;

            background: #eef2f8;

            color: var(--azul);

            font-size: 17px;

        }

        .contacto-info {

            flex: 1;

            min-width: 0;

        }

        .contacto-info strong {

            font-size: 12px;

            display: block;

        }

        .contacto-info small {

            font-size: 11px;

            color: var(--gris);

        }

        .boton-dorado {

            background: var(--dorado);

            color: var(--azul);

            border: none;

            font-weight: bold;

            border-radius: 7px;

            padding: 10px 16px;

            font-size: 12px;

            text-decoration: none;

            display: inline-block;

        }

        .boton-dorado:hover {

            background: #c18b27;

            color: white;

        }

        .menu-movil {

            display: none;

            border: none;

            background: none;

            color: var(--azul);

            font-size: 24px;

        }

        /* =================================
           RESPONSIVE
        ================================= */

        @media(max-width: 991px) {

            .sidebar {

                transform: translateX(-100%);

            }

            .sidebar.mostrar {

                transform: translateX(0);

            }

            .contenido {

                margin-left: 0;

            }

            .menu-movil {

                display: block;

            }

            .contenido-principal {

                padding: 20px;

            }

        }

        @media(max-width: 575px) {

            .topbar {

                padding: 12px 15px;

            }

            .contenido-principal {

                padding: 15px;

            }

            .bienvenida h2 {

                font-size: 20px;

            }

            .tabla-contenedor {

                overflow-x: auto;

            }

        }
    </style>

</head>

<body>

    <!-- =====================================
     MENÚ LATERAL
===================================== -->

    <aside class="sidebar" id="sidebar">

        <div class="marca">

            <div class="marca-icono">

                <i class="bi bi-car-front-fill"></i>

            </div>

            <div>

                <h5>ALDAIR AUTOMOTORES</h5>

                <small>GESTIÓN VEHICULAR</small>

            </div>

        </div>


        <div class="menu-titulo">
            PRINCIPAL
        </div>

        <a href="dashboard.php" class="menu-link activo">

            <i class="bi bi-grid-1x2-fill"></i>

            Dashboard

        </a>


        <div class="menu-titulo">
            INVENTARIO
        </div>

        <a href="vehiculos/index.php" class="menu-link">
            <i class="bi bi-car-front"></i>
            Vehículos
        </a>

        <a href="vehiculos/estados.php" class="menu-link" title="Módulo pendiente de desarrollo">

            <i class="bi bi-tags"></i>

            Marcas y líneas

        </a>

        <a href="fotografias.php" class="menu-link" title="Módulo pendiente de desarrollo">

            <i class="bi bi-images"></i>

            Fotografías

        </a>


       

        <div class="sidebar-footer">

            <form action="../cerrar_sesion.php" method="POST">

                <input type="hidden" name="csrf_token" value="<?= e($token) ?>">

                <button type="submit" class="menu-link w-100 border-0 bg-transparent text-start">

                    <i class="bi bi-box-arrow-left"></i>

                    Cerrar sesión

                </button>

            </form>

        </div>

    </aside>


    <!-- =====================================
     CONTENIDO
===================================== -->

    <main class="contenido">

        <!-- BARRA SUPERIOR -->

        <header class="topbar">

            <div class="d-flex align-items-center gap-3">

                <button class="menu-movil" id="btnMenu" type="button">

                    <i class="bi bi-list"></i>

                </button>

                <div>

                    <h6>Panel administrativo</h6>

                    <small class="text-secondary">

                        Aldair Automotores

                    </small>

                </div>

            </div>


            <div class="usuario">

                <div class="text-end d-none d-sm-block">

                    <strong class="d-block" style="font-size:12px">

                        <?= e($nombreUsuario) ?>

                    </strong>

                    <small class="text-secondary">

                        <?= e(ucfirst($rolUsuario)) ?>

                    </small>

                </div>

                <div class="usuario-icono">

                    <i class="bi bi-person-fill"></i>

                </div>

            </div>

        </header>


        <!-- CONTENIDO PRINCIPAL -->

        <section class="contenido-principal">


            <!-- BIENVENIDA -->

            <div class="bienvenida mb-4">

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                    <div>

                        <h2>¡Bienvenido, <?= e($nombreUsuario) ?>!</h2>

                        <p>

                            Aquí puedes consultar y administrar
                            la información de Aldair Automotores.

                        </p>

                    </div>

                    <div>

                        <a href="vehiculos/formulario.php" class="boton-dorado">

                            <i class="bi bi-plus-circle"></i>

                            Nuevo vehículo

                        </a>

                    </div>

                </div>

            </div>


            <!-- ESTADÍSTICAS -->

            <div class="row g-3 mb-4">


                <div class="col-12 col-sm-6 col-xl-3">

                    <div class="estadistica">

                        <div class="estadistica-superior">

                            <div>

                                <p>Total de vehículos</p>

                            </div>

                            <div class="estadistica-icono icono-azul">

                                <i class="bi bi-car-front-fill"></i>

                            </div>

                        </div>

                        <h3>

                            <?= number_format((int) $estadisticas["total"], 0, ',', '.') ?>

                        </h3>

                        <p>Vehículos registrados en el sistema</p>

                    </div>

                </div>


                <div class="col-12 col-sm-6 col-xl-3">

                    <div class="estadistica">

                        <div class="estadistica-superior">

                            <p>Disponibles</p>

                            <div class="estadistica-icono icono-verde">

                                <i class="bi bi-check-circle"></i>

                            </div>

                        </div>

                        <h3>

                            <?= number_format((int) $estadisticas["disponibles"], 0, ',', '.') ?>

                        </h3>

                        <p>Vehículos disponibles para clientes</p>

                    </div>

                </div>


                <div class="col-12 col-sm-6 col-xl-3">

                    <div class="estadistica">

                        <div class="estadistica-superior">

                            <p>Reservados</p>

                            <div class="estadistica-icono icono-naranja">

                                <i class="bi bi-calendar-check"></i>

                            </div>

                        </div>

                        <h3>

                            <?= number_format((int) $estadisticas["reservados"], 0, ',', '.') ?>

                        </h3>

                        <p>Vehículos con reserva</p>

                    </div>

                </div>


                <div class="col-12 col-sm-6 col-xl-3">

                    <div class="estadistica">

                        <div class="estadistica-superior">

                            <p>Vendidos</p>

                            <div class="estadistica-icono icono-morado">

                                <i class="bi bi-trophy"></i>

                            </div>

                        </div>

                        <h3>

                            <?= number_format((int) $estadisticas["vendidos"], 0, ',', '.') ?>

                        </h3>

                        <p>Vehículos vendidos</p>

                    </div>

                </div>

            </div>


            <!-- SEGUNDA FILA -->

            <div class="row g-3 mb-4">

                <div class="col-md-6">

                    <div class="estadistica">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>

                                <p>Contactos pendientes</p>

                                <h3>

                                    <?= $contactosPendientes ?>

                                </h3>

                                <p>Clientes que esperan respuesta</p>

                            </div>

                            <div class="estadistica-icono icono-azul">

                                <i class="bi bi-chat-dots"></i>

                            </div>

                        </div>

                    </div>

                </div>


                <div class="col-md-6">

                    <div class="estadistica">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>

                                <p>Solicitudes de venta pendientes</p>

                                <h3>

                                    <?= $solicitudesPendientes ?>

                                </h3>

                                <p>Personas interesadas en vender su vehículo</p>

                            </div>

                            <div class="estadistica-icono icono-naranja">

                                <i class="bi bi-car-front"></i>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- ÚLTIMOS VEHÍCULOS Y CONTACTOS -->

            <div class="row g-3">


                <!-- TABLA VEHÍCULOS -->

                <div class="col-12 col-xl-8">

                    <div class="panel">

                        <div class="panel-titulo">

                            <h5>

                                <i class="bi bi-car-front me-2"></i>

                                Últimos vehículos registrados

                            </h5>

                            <a href="#" class="small text-decoration-none">

                                Ver todos

                            </a>

                        </div>


                        <div class="tabla-contenedor">

                            <table class="tabla">

                                <thead>

                                    <tr>

                                        <th>Vehículo</th>

                                        <th>Código</th>

                                        <th>Modelo</th>

                                        <th>Precio</th>

                                        <th>Estado</th>

                                    </tr>

                                </thead>

                                <tbody>

                                    <?php if (count($ultimosVehiculos) > 0): ?>

                                        <?php foreach ($ultimosVehiculos as $vehiculo): ?>

                                            <tr>

                                                <td>

                                                    <div class="d-flex align-items-center gap-2">

                                                        <?php if (!empty($vehiculo["fotografia"])): ?>

                                                            <img src="../<?= e($vehiculo["fotografia"]) ?>" class="vehiculo-imagen"
                                                                alt="Vehículo">

                                                        <?php else: ?>

                                                            <div class="sin-imagen">

                                                                <i class="bi bi-car-front"></i>

                                                            </div>

                                                        <?php endif; ?>

                                                        <div>

                                                            <strong>

                                                                <?= e($vehiculo["marca"]) ?>

                                                            </strong>

                                                            <br>

                                                            <small class="text-secondary">

                                                                <?= e($vehiculo["linea"]) ?>

                                                            </small>

                                                        </div>

                                                    </div>

                                                </td>

                                                <td>

                                                    <?= e($vehiculo["codigo"]) ?>

                                                </td>

                                                <td>

                                                    <?= e($vehiculo["modelo"]) ?>

                                                </td>

                                                <td>

                                                    $<?= number_format((float) $vehiculo["precio"], 0, ',', '.') ?>

                                                </td>

                                                <td>

                                                    <span class="estado estado-<?= e($vehiculo["estado"]) ?>">

                                                        <?= e(ucfirst($vehiculo["estado"])) ?>

                                                    </span>

                                                </td>

                                            </tr>

                                        <?php endforeach; ?>

                                    <?php else: ?>

                                        <tr>

                                            <td colspan="5" class="text-center py-5">

                                                <i class="bi bi-car-front fs-2 text-secondary"></i>

                                                <p class="mt-2 mb-0">

                                                    Todavía no hay vehículos registrados.

                                                </p>

                                            </td>

                                        </tr>

                                    <?php endif; ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>


                <!-- CONTACTOS -->

                <div class="col-12 col-xl-4">

                    <div class="panel">

                        <div class="panel-titulo">

                            <h5>

                                <i class="bi bi-chat-dots me-2"></i>

                                Últimos contactos

                            </h5>

                        </div>


                        <?php if (count($ultimosContactos) > 0): ?>

                            <?php foreach ($ultimosContactos as $contacto): ?>

                                <div class="contacto-item">

                                    <div class="contacto-icono">

                                        <i class="bi bi-person"></i>

                                    </div>

                                    <div class="contacto-info">

                                        <strong>

                                            <?= e($contacto["nombre"]) ?>

                                        </strong>

                                        <small>

                                            <?= e($contacto["telefono"]) ?>

                                        </small>

                                        <br>

                                        <small>

                                            <?= e($contacto["asunto"] ?: "Consulta general") ?>

                                        </small>

                                    </div>

                                    <?php if ($contacto["estado"] === "pendiente"): ?>

                                        <span class="badge bg-warning text-dark">

                                            Pendiente

                                        </span>

                                    <?php else: ?>

                                        <span class="badge bg-success">

                                            <?= e(ucfirst($contacto["estado"])) ?>

                                        </span>

                                    <?php endif; ?>

                                </div>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <div class="text-center py-4">

                                <i class="bi bi-inbox fs-1 text-secondary"></i>

                                <p class="text-secondary mt-2 mb-0">

                                    No hay contactos registrados.

                                </p>

                            </div>

                        <?php endif; ?>

                    </div>

                </div>

            </div>


            <!-- PIE DE PÁGINA -->

            <footer class="text-center mt-4 py-3">

                <small class="text-secondary">

                    © <?= date("Y") ?> Aldair Automotores.

                    Todos los derechos reservados.

                </small>

            </footer>


        </section>

    </main>


    <!-- JAVASCRIPT -->

    <script>

        const btnMenu = document.getElementById("btnMenu");

        const sidebar = document.getElementById("sidebar");

        btnMenu.addEventListener("click", function () {

            sidebar.classList.toggle("mostrar");

        });

        document.addEventListener("click", function (event) {

            if (
                window.innerWidth <= 991 &&
                !sidebar.contains(event.target) &&
                !btnMenu.contains(event.target)
            ) {

                sidebar.classList.remove("mostrar");

            }

        });

    </script>

</body>

</html>