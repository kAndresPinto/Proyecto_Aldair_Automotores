<?php
// =====================================================
// CONEXIÓN A LA BD (autónoma, sin funciones.php)
// =====================================================
$host    = "localhost";
$db      = "aldair_automotores";
$usuario = "root";
$clave   = "";

try {
    $conexion = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $usuario,
        $clave,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// =====================================================
// CONSULTAR VEHÍCULOS PUBLICADOS (INCLUYENDO CARACTERÍSTICAS)
// =====================================================
$sql = "
    SELECT
        v.id,
        v.codigo,
        v.modelo,
        v.precio,
        v.kilometraje,
        v.estado,
        v.destacado,
        v.transmision,
        v.combustible,
        v.publicado,
        v.descripcion,
        v.caracteristicas,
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
    WHERE v.publicado = 1
    ORDER BY v.destacado DESC, v.fecha_registro DESC
";

$stmt = $conexion->prepare($sql);
$stmt->execute();
$vehiculos = $stmt->fetchAll();

// =====================================================
// CONTADORES DINÁMICOS PARA LOS FILTROS
// =====================================================
$totalVehiculos   = count($vehiculos);
$totalDestacados  = 0;
$totalDisponibles = 0;
$totalReservados  = 0;
$totalVendidos    = 0;

foreach ($vehiculos as $v) {
    if (!empty($v["destacado"]))       $totalDestacados++;
    if ($v["estado"] === "disponible") $totalDisponibles++;
    if ($v["estado"] === "reservado")  $totalReservados++;
    if ($v["estado"] === "vendido")    $totalVendidos++;
}

// =====================================================
// FUNCIONES AUXILIARES
// =====================================================
function e($txt) {
    return htmlspecialchars($txt ?? '', ENT_QUOTES, 'UTF-8');
}

function rutaImagenVehiculo($ruta) {
    // Si está vacía, mostramos la imagen por defecto
    if (empty($ruta)) {
        return "img/sin-foto.jpg"; 
    }
    
    // Si es una URL de internet, la dejamos igual
    if (preg_match('#^https?://#i', $ruta)) {
        return $ruta; 
    }

    // Sacamos solo el nombre del archivo (ej: "abc123.jpg")
    $nombreArchivo = basename($ruta); 
    
    // Como sabemos que las fotos están en la carpeta /img/,
    // armamos la ruta final para el navegador directamente.
    return "img/" . $nombreArchivo;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoValor 360 - Tu mejor decisión sobre ruedas | Colombia</title>
    <link rel="stylesheet" href="css/styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">
                <img src="img/WhatsApp_Image_2026-08-05_at_9.32.30_PM-removebg-preview.png" alt="AutoValor 360 Colombia" class="logo-img">
                <div class="logo-text">
                    <span class="logo-name">Auto<span class="highlight">Valor</span> 360</span>
                    <span class="logo-slogan">Colombia</span>
                </div>
            </div>
            <ul class="nav-menu">
                <li><a href="#inicio" class="nav-link active">Inicio</a></li>
                <li><a href="#vehiculos" class="nav-link">Vehículos</a></li>
                <li><a href="#servicios" class="nav-link">Servicios</a></li>
                <li><a href="#nosotros" class="nav-link">Nosotros</a></li>
                <li><a href="#contacto" class="nav-link">Contacto</a></li>
            </ul>
            <div class="nav-actions">
                <a href="https://wa.me/573001234567?text=Hola%20AutoValor%20360!%20Quiero%20COMPRAR%20un%20veh%C3%ADculo." target="_blank" class="btn-whatsapp btn-buy">
                    <i class="fab fa-whatsapp"></i> <span>Quiero Comprar</span>
                </a>
                <a href="https://wa.me/573001234567?text=Hola%20AutoValor%20360!%20Quiero%20VENDER%20mi%20veh%C3%ADculo." target="_blank" class="btn-whatsapp btn-sell">
                    <i class="fab fa-whatsapp"></i> <span>Quiero Vender</span>
                </a>
            </div>
            <div class="hamburger">
                <span></span><span></span><span></span>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="inicio" class="hero">
        <div class="hero-content">
            <div class="hero-text">
                <div class="hero-badge">
                    <i class="fas fa-flag"></i> <span>Colombia</span>
                </div>
                <h1>Bienvenido a <span class="highlight">AutoValor 360</span></h1>
                <p class="hero-slogan">Tu mejor decisión sobre ruedas</p>
                <p>Encuentra los mejores vehículos del mercado colombiano con la calidad y confianza que mereces. Más de 360° de servicio integral.</p>
                <div class="hero-buttons">
                    <a href="#vehiculos" class="btn-primary"><i class="fas fa-search"></i> Ver Catálogo</a>
                    <a href="#contacto" class="btn-secondary"><i class="fas fa-phone"></i> Contactar</a>
                </div>
                <div class="hero-stats">
                    <div class="stat"><span class="number">500+</span><span class="label">Vehículos Vendidos</span></div>
                    <div class="stat"><span class="number">98%</span><span class="label">Clientes Satisfechos</span></div>
                    <div class="stat"><span class="number">15+</span><span class="label">Años de Experiencia</span></div>
                    <div class="stat"><span class="number">24/7</span><span class="label">Soporte Integral</span></div>
                </div>
            </div>
            <div class="hero-image">
                <div class="hero-image-wrapper">
                    <img src="https://images.unsplash.com/photo-1552519507-88aa2dfa9fdb?w=600&h=400&fit=crop" alt="AutoValor 360">
                    <div class="floating-badge"><i class="fas fa-star"></i> <span>360°</span></div>
                </div>
            </div>
        </div>
        <div class="hero-wave">
            <svg viewBox="0 0 1440 100" xmlns="http://www.w3.org/2000/svg">
                <path d="M0,50 C360,100 1080,0 1440,50 L1440,100 L0,100 Z" fill="#f0f4f8" />
            </svg>
        </div>
    </section>

    <!-- Módulo Compra y Venta -->
    <section id="compra-venta" class="quick-trade">
        <div class="container">
            <div class="section-header">
                <div class="section-tag">Compra o Vende</div>
                <h2>¿Qué deseas hacer <span>hoy</span>?</h2>
                <p>Elige una opción y contáctanos directamente por WhatsApp para recibir atención personalizada</p>
            </div>
            <div class="trade-grid">
                <div class="trade-card trade-buy">
                    <div class="trade-icon"><i class="fas fa-hand-holding-heart"></i></div>
                    <h3>Quiero Comprar</h3>
                    <p>Encuentra el vehículo de tus sueños con la mejor asesoría. Cotiza, compara y elige el auto perfecto para ti.</p>
                    <ul class="trade-features">
                        <li><i class="fas fa-check-circle"></i> Asesoría personalizada</li>
                        <li><i class="fas fa-check-circle"></i> Financiamiento flexible</li>
                        <li><i class="fas fa-check-circle"></i> Amplio catálogo</li>
                    </ul>
                    <a href="https://wa.me/573001234567?text=Hola%20AutoValor%20360!%20Quiero%20COMPRAR." target="_blank" class="btn-trade btn-trade-buy">
                        <i class="fab fa-whatsapp"></i> Comprar ahora
                    </a>
                </div>
                <div class="trade-card trade-sell">
                    <div class="trade-icon"><i class="fas fa-hand-holding-usd"></i></div>
                    <h3>Quiero Vender</h3>
                    <p>Vende tu vehículo al mejor precio. Te ayudamos con la valoración, documentación y todo el proceso.</p>
                    <ul class="trade-features">
                        <li><i class="fas fa-check-circle"></i> Valoración justa</li>
                        <li><i class="fas fa-check-circle"></i> Trámites incluidos</li>
                        <li><i class="fas fa-check-circle"></i> Pago rápido</li>
                    </ul>
                    <a href="https://wa.me/573001234567?text=Hola%20AutoValor%20360!%20Quiero%20VENDER." target="_blank" class="btn-trade btn-trade-sell">
                        <i class="fab fa-whatsapp"></i> Vender ahora
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Botón flotante WhatsApp -->
    <style>
        .whatsapp-float {
            position: fixed; bottom: 25px; right: 25px; z-index: 99999; display: flex; align-items: center; justify-content: center;
            width: 60px; height: 60px; background-color: #25D366; color: #fff; border-radius: 50px; text-align: center;
            font-size: 30px; box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.3); text-decoration: none; transition: all 0.3s ease;
            animation: pulse-whatsapp 2s infinite;
        }
        @keyframes pulse-whatsapp {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.7); }
            70% { transform: scale(1.05); box-shadow: 0 0 0 15px rgba(37, 211, 102, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(37, 211, 102, 0); }
        }
        .whatsapp-float:hover { background-color: #128C7E; transform: scale(1.1); }
        .whatsapp-float::after {
            content: '¡Escríbenos por WhatsApp!'; position: absolute; right: 75px; top: 50%; transform: translateY(-50%);
            background: #1a2332; color: #fff; padding: 8px 15px; border-radius: 8px; font-size: 14px; font-family: 'Inter', sans-serif;
            font-weight: 600; white-space: nowrap; opacity: 0; visibility: hidden; transition: all 0.3s ease; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }
        .whatsapp-float::before {
            content: ''; position: absolute; right: 70px; top: 50%; transform: translateY(-50%); border-width: 8px;
            border-style: solid; border-color: transparent transparent transparent #1a2332; opacity: 0; visibility: hidden; transition: all 0.3s ease;
        }
        .whatsapp-float:hover::after, .whatsapp-float:hover::before { opacity: 1; visibility: visible; right: 80px; }
        @media (max-width: 768px) {
            .whatsapp-float::after { font-size: 12px; padding: 6px 10px; right: 65px; }
            .whatsapp-float:hover::after, .whatsapp-float:hover::before { right: 70px; }
        }
    </style>

    <a href="https://wa.me/573001234567" class="whatsapp-float" target="_blank" aria-label="Contactar por WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- SECCIÓN VEHÍCULOS -->
    <section id="vehiculos" class="vehicles">
        <div class="container">
            <div class="section-header">
                <div class="section-tag"><i class="fas fa-car"></i> Nuestro Catálogo</div>
                <h2>Vehículos <span>Premium</span></h2>
                <p>Selecciona el auto de tus sueños y dale la vuelta a tu mundo</p>

                <div class="header-stats">
                    <div class="header-stat"><i class="fas fa-car"></i><span><?= $totalVehiculos ?></span><label>Vehículos</label></div>
                    <div class="header-stat"><i class="fas fa-star"></i><span>4.9</span><label>Calificación</label></div>
                    <div class="header-stat"><i class="fas fa-clock"></i><span>24/7</span><label>Disponibles</label></div>
                    <div class="header-stat"><i class="fas fa-shield-alt"></i><span>100%</span><label>Garantía</label></div>
                </div>
            </div>

            <div class="filters-wrapper">
                <div class="filters-scroll">
                    <button class="filter-btn active" data-filter="all"><i class="fas fa-th-large"></i> Todos <span class="filter-count"><?= $totalVehiculos ?></span></button>
                    <button class="filter-btn" data-filter="destacado"><i class="fas fa-star"></i> Destacados <span class="filter-count"><?= $totalDestacados ?></span></button>
                    <button class="filter-btn" data-filter="disponible"><i class="fas fa-check-circle"></i> Disponibles <span class="filter-count"><?= $totalDisponibles ?></span></button>
                    <button class="filter-btn" data-filter="reservado"><i class="fas fa-tag"></i> Reservados <span class="filter-count"><?= $totalReservados ?></span></button>
                    <button class="filter-btn" data-filter="vendido"><i class="fas fa-ban"></i> Vendidos <span class="filter-count"><?= $totalVendidos ?></span></button>
                </div>
                <div class="filter-search">
                    <input type="text" placeholder="Buscar vehículo..." id="vehicleSearch">
                </div>
            </div>

            <div class="vehicle-grid" id="vehicleGrid">

<?php if (!empty($vehiculos)): ?>
    <?php foreach ($vehiculos as $v): ?>

        <?php
        $categorias = [];
        if (!empty($v["destacado"]))        $categorias[] = "destacado";
        if ($v["estado"] === "disponible")  $categorias[] = "disponible";
        if ($v["estado"] === "reservado")   $categorias[] = "reservado";
        if ($v["estado"] === "vendido")     $categorias[] = "vendido";

        $categoria      = implode(" ", $categorias);
        $nombreBusqueda = strtolower(($v["marca"] ?? '') . " " . ($v["linea"] ?? ''));
        
        // Obtenemos la foto. Si no hay, usamos "sin-foto.jpg"
        $foto = rutaImagenVehiculo($v["fotografia"] ?? null);
        ?>

        <div class="vehicle-card"
             data-id="<?= (int)$v["id"] ?>"
             data-category="<?= e($categoria) ?>"
             data-name="<?= e($nombreBusqueda) ?>"
             data-marca="<?= e($v["marca"]) ?>"
             data-linea="<?= e($v["linea"]) ?>"
             data-modelo="<?= e($v["modelo"]) ?>"
             data-codigo="<?= e($v["codigo"]) ?>"
             data-precio="<?= (float)$v["precio"] ?>"
             data-kilometraje="<?= (int)$v["kilometraje"] ?>"
             data-estado="<?= e($v["estado"]) ?>"
             data-transmision="<?= e($v["transmision"] ?? 'N/D') ?>"
             data-combustible="<?= e($v["combustible"] ?? 'N/D') ?>"
             data-foto="<?= e($foto) ?>"
             data-descripcion="<?= e($v["descripcion"] ?? '') ?>"
             data-caracteristicas="<?= e($v["caracteristicas"] ?? '') ?>">

            <div class="card-image">
                <img src="<?= e($foto) ?>" alt="<?= e($v["marca"] . " " . $v["linea"]) ?>" style="object-fit: cover; width: 100%; height: 200px; display: block;">

                <div class="card-badges">
                    <?php if (!empty($v["destacado"])): ?>
                        <span class="badge badge-featured"><i class="fas fa-star"></i> Destacado</span>
                    <?php endif; ?>

                    <?php if ($v["estado"] === "reservado"): ?>
                        <span class="badge badge-offer"><i class="fas fa-tag"></i> Reservado</span>
                    <?php endif; ?>

                    <?php if ($v["estado"] === "vendido"): ?>
                        <span class="badge badge-offer" style="background:#6651ad;color:#fff;"><i class="fas fa-ban"></i> Vendido</span>
                    <?php endif; ?>
                </div>

                <div class="card-actions-top">
                    <button class="btn-favorite"><i class="far fa-heart"></i></button>
                    <button class="btn-share"><i class="fas fa-share-alt"></i></button>
                </div>

                <div class="card-overlay">
                    <button class="btn-quick-view" data-id="<?= (int)$v["id"] ?>"><i class="fas fa-eye"></i> Vista Rápida</button>
                </div>
            </div>

            <div class="card-body">
                <div class="card-header">
                    <h3><?= e($v["marca"] . " " . $v["linea"]) ?></h3>
                    <span class="year"><?= e($v["modelo"]) ?></span>
                </div>

                <div class="card-specs">
                    <span><i class="fas fa-road"></i> <?= number_format((int)$v["kilometraje"], 0, ",", ".") ?> km</span>
                    <span><i class="fas fa-gas-pump"></i> <?= e($v["combustible"] ?? "N/D") ?></span>
                    <span><i class="fas fa-cog"></i> <?= e($v["transmision"] ?? "N/D") ?></span>
                </div>

                <div class="card-features">
                    <span><i class="fas fa-check-circle"></i> <?= e(ucfirst($v["estado"])) ?></span>
                    <span><i class="fas fa-map-marker-alt"></i> Colombia</span>
                    <span><i class="fas fa-barcode"></i> <?= e($v["codigo"]) ?></span>
                </div>

                <div class="card-footer">
                    <div class="price-wrapper">
                        <span class="price">$<?= number_format((float)$v["precio"], 0, ",", ".") ?></span>
                        <span class="price-label">COP</span>
                    </div>
                    <div class="card-buttons">
                        <button class="btn-detail" data-id="<?= (int)$v["id"] ?>"><i class="fas fa-arrow-right"></i> Ver Detalles</button>
                    </div>
                </div>
            </div>
        </div>

    <?php endforeach; ?>
<?php else: ?>
    <p style="grid-column:1/-1;text-align:center;padding:40px;color:#666;">No hay vehículos publicados por el momento.</p>
<?php endif; ?>

            </div>

            <div class="view-more">
                <button class="btn-view-more">Cargar más vehículos <i class="fas fa-arrow-right"></i></button>
            </div>
        </div>
    </section>

    <!-- MODAL DE DETALLES DEL VEHÍCULO -->
    <div id="vehicleDetailModal" class="detail-modal">
        <div class="detail-modal-overlay" onclick="closeDetailModal()"></div>
        <div class="detail-modal-content">
            <button class="detail-close" onclick="closeDetailModal()"><i class="fas fa-times"></i></button>

            <div class="detail-container">
                <!-- Galería -->
                <div class="detail-gallery">
                    <div class="detail-main-image">
                        <img id="detailMainImage" src="" alt="Vehículo" style="width: 100%; height: 100%; object-fit: cover;">
                        <div class="detail-badges">
                            <span id="detailBadge1" class="badge badge-deportivo">Disponible</span>
                            <span id="detailBadge2" class="badge badge-featured">Destacado</span>
                        </div>
                        <div class="detail-rating">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <span id="detailRating">4.8</span>
                        </div>
                    </div>
                    <div class="detail-thumbnails">
                        <img src="" alt="Thumb 1" class="active" onclick="changeDetailImage(this)">
                    </div>
                </div>

                <!-- Información -->
                <div class="detail-info">
                    <div class="detail-header">
                        <div>
                            <h2 id="detailTitle">Vehículo</h2>
                            <div class="detail-meta">
                                <span id="detailYear">-</span>
                                <span id="detailMileage">-</span>
                                <span id="detailTransmission">-</span>
                                <span id="detailFuel">-</span>
                            </div>
                        </div>
                        <div class="detail-code">
                            <span>Código: <strong id="detailCode">-</strong></span>
                        </div>
                    </div>

                    <div class="detail-price-section">
                        <div class="detail-price-wrapper">
                            <span class="detail-price" id="detailPrice">$0</span>
                            <span class="detail-price-label">COP</span>
                        </div>
                        <div class="detail-price-badges">
                            <span class="price-badge" id="detailPriceBadge">¡Precio Especial!</span>
                            <span class="price-badge price-save" id="detailSaveBadge"></span>
                        </div>
                        <div class="detail-financing">
                            <i class="fas fa-calculator"></i> <span>Financiamiento disponible — consulta por WhatsApp</span>
                        </div>
                    </div>

                    <!-- DESCRIPCIÓN Y CARACTERÍSTICAS -->
                    <div class="detail-description">
                        <h4><i class="fas fa-info-circle"></i> Descripción</h4>
                        <p id="detailDescription">-</p>
                        
                        <div id="contenedorCaracteristicas" style="margin-top: 15px; display: none;">
                            <h4 style="font-size: 14px; margin-bottom: 8px;"><i class="fas fa-list-check"></i> Características</h4>
                            <p id="detailCaracteristicas" style="white-space: pre-line; font-size: 13px; color: #555; background: #f9f9f9; padding: 10px; border-radius: 6px;">-</p>
                        </div>
                    </div>

                    <div class="detail-specs-grid">
                        <div class="detail-spec">
                            <i class="fas fa-gas-pump"></i>
                            <div><label>Combustible</label><span id="detailFuelSpec">-</span></div>
                        </div>
                        <div class="detail-spec">
                            <i class="fas fa-cog"></i>
                            <div><label>Transmisión</label><span id="detailTransmissionSpec">-</span></div>
                        </div>
                        <div class="detail-spec">
                            <i class="fas fa-road"></i>
                            <div><label>Kilometraje</label><span id="detailKmSpec">-</span></div>
                        </div>
                    </div>

                    <div class="detail-actions">
                        <button class="btn-detail-close" onclick="closeDetailModal()"><i class="fas fa-times"></i> Cerrar</button>
                        <a href="#" target="_blank" class="btn-detail-whatsapp" id="detailWhatsAppLink">
                            <i class="fab fa-whatsapp"></i> Solicitar Cotización
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Servicios Section -->
    <section id="servicios" class="services">
        <div class="container">
            <div class="section-header">
                <div class="section-tag">Nuestros Servicios</div>
                <h2>Servicios <span>360°</span></h2>
                <p>Soluciones integrales para tu vehículo en Colombia</p>
            </div>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-tools"></i></div>
                    <h3>Mantenimiento</h3>
                    <p>Servicio técnico especializado con piezas originales y garantía en toda Colombia.</p>
                    <a href="#" class="service-link">Saber más <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-handshake"></i></div>
                    <h3>Financiamiento</h3>
                    <p>Planes de pago flexibles y financiamiento con las mejores tasas del mercado.</p>
                    <a href="#" class="service-link">Saber más <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-shield-alt"></i></div>
                    <h3>Seguros</h3>
                    <p>Cobertura completa con las principales aseguradoras de Colombia.</p>
                    <a href="#" class="service-link">Saber más <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-exchange-alt"></i></div>
                    <h3>Trade-In</h3>
                    <p>Valoramos tu auto usado como parte de pago para tu nuevo vehículo.</p>
                    <a href="#" class="service-link">Saber más <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-column">
                <div class="footer-logo">
                    <img src="img/WhatsApp_Image_2026-08-05_at_9.32.30_PM-removebg-preview.png" alt="AutoValor 360" class="logo-img">
                    <div>
                        <span class="logo-name">Auto<span class="highlight">Valor</span> 360</span>
                        <span class="logo-slogan">Tu mejor decisión sobre ruedas</span>
                    </div>
                </div>
                <p>Empresa colombiana líder en el sector automotriz. Más de 15 años ofreciendo calidad, confianza y servicio 360°.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                    <a href="#"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            <div class="footer-column">
                <h4>Enlaces Rápidos</h4>
                <ul>
                    <li><a href="#inicio">Inicio</a></li>
                    <li><a href="#vehiculos">Vehículos</a></li>
                    <li><a href="#servicios">Servicios</a></li>
                    <li><a href="#nosotros">Nosotros</a></li>
                    <li><a href="#contacto">Contacto</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Horario</h4>
                <ul>
                    <li><i class="fas fa-clock"></i> Lunes - Sábado: 8am - 8pm</li>
                    <li><i class="fas fa-clock"></i> Domingo: 10am - 6pm</li>
                    <li><i class="fas fa-phone"></i> +57 300 123 4567</li>
                    <li><i class="fas fa-envelope"></i> info@autovalor360.com</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 AutoValor 360 - Colombia. Todos los derechos reservados.</p>
            <p class="footer-country"><i class="fas fa-flag"></i> Hecho en Colombia</p>
        </div>
    </footer>

    <!-- SCRIPT DE FILTROS Y MODAL -->
    <script>
    (function () {
        const fmtCOP = n => '$' + Number(n).toLocaleString('es-CO');
        const cards  = () => Array.from(document.querySelectorAll('.vehicle-card'));

        // FILTROS
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                const filter = btn.dataset.filter;
                const q = (document.getElementById('vehicleSearch').value || '').toLowerCase().trim();
                cards().forEach(card => {
                    const cats = (card.dataset.category || '').split(' ');
                    const name = (card.dataset.name || '');
                    const okCat = filter === 'all' || cats.includes(filter);
                    const okQ = q === '' || name.includes(q);
                    card.style.display = (okCat && okQ) ? '' : 'none';
                });
            });
        });

        // BUSCADOR
        const searchInput = document.getElementById('vehicleSearch');
        if (searchInput) {
            searchInput.addEventListener('input', () => {
                const q = searchInput.value.toLowerCase().trim();
                const active = document.querySelector('.filter-btn.active');
                const filter = active ? active.dataset.filter : 'all';
                cards().forEach(card => {
                    const cats = (card.dataset.category || '').split(' ');
                    const name = (card.dataset.name || '');
                    const okCat = filter === 'all' || cats.includes(filter);
                    const okQ = q === '' || name.includes(q);
                    card.style.display = (okCat && okQ) ? '' : 'none';
                });
            });
        }

        // MODAL DE DETALLE
        function abrirModal(card) {
            const d = card.dataset;

            document.getElementById('detailTitle').textContent       = `${d.marca} ${d.linea}`;
            document.getElementById('detailYear').textContent        = d.modelo;
            document.getElementById('detailMileage').textContent     = Number(d.kilometraje).toLocaleString('es-CO') + ' km';
            document.getElementById('detailTransmission').textContent = d.transmision;
            document.getElementById('detailFuel').textContent        = d.combustible;
            document.getElementById('detailCode').textContent        = d.codigo;
            document.getElementById('detailPrice').textContent       = fmtCOP(d.precio);
            document.getElementById('detailMainImage').src           = d.foto;
            document.getElementById('detailFuelSpec').textContent    = d.combustible;
            document.getElementById('detailTransmissionSpec').textContent = d.transmision;
            document.getElementById('detailKmSpec').textContent      = Number(d.kilometraje).toLocaleString('es-CO') + ' km';

            // DESCRIPCIÓN
            const desc = document.getElementById('detailDescription');
            desc.textContent = d.descripcion && d.descripcion.trim() !== ''
                ? d.descripcion
                : `${d.marca} ${d.linea} modelo ${d.modelo}, estado ${d.estado}. Vehículo disponible en AutoValor 360.`;

            // CARACTERÍSTICAS TÉCNICAS
            const contCarac = document.getElementById('contenedorCaracteristicas');
            const txtCarac = document.getElementById('detailCaracteristicas');
            
            if (d.caracteristicas && d.caracteristicas.trim() !== '') {
                contCarac.style.display = 'block';
                txtCarac.textContent = d.caracteristicas;
            } else {
                contCarac.style.display = 'none';
            }

            const badge1 = document.getElementById('detailBadge1');
            badge1.textContent = d.estado.charAt(0).toUpperCase() + d.estado.slice(1);
            badge1.className = 'badge badge-' + d.estado;

            const badge2 = document.getElementById('detailBadge2');
            const esDestacado = (d.category || '').split(' ').includes('destacado');
            badge2.style.display = esDestacado ? '' : 'none';

            const msg = encodeURIComponent(`Hola AutoValor 360! Me interesa el ${d.marca} ${d.linea} (código ${d.codigo}) publicado en su web.`);
            document.getElementById('detailWhatsAppLink').href = `https://wa.me/573001234567?text=${msg}`;

            const thumbs = document.querySelectorAll('.detail-thumbnails img');
            thumbs.forEach((t, i) => {
                t.src = d.foto;
                t.classList.toggle('active', i === 0);
                t.style.display = i === 0 ? '' : 'none';
            });

            document.getElementById('vehicleDetailModal').classList.add('active');
        }

        document.querySelectorAll('.btn-detail, .btn-quick-view').forEach(btn => {
            btn.addEventListener('click', () => {
                const card = btn.closest('.vehicle-card');
                if (card) abrirModal(card);
            });
        });

        window.closeDetailModal = function () {
            document.getElementById('vehicleDetailModal').classList.remove('active');
        };

        window.changeDetailImage = function (el) {
            document.getElementById('detailMainImage').src = el.src;
            document.querySelectorAll('.detail-thumbnails img').forEach(i => i.classList.remove('active'));
            el.classList.add('active');
        };

        document.addEventListener('keydown', ev => {
            if (ev.key === 'Escape') window.closeDetailModal();
        });
    })();
    </script>
</body>
</html>