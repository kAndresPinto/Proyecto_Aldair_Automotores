-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 12-12-2026 a las 21:53:52
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `aldair_automotores`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `contactos`
--

CREATE TABLE `contactos` (
  `id` int(11) NOT NULL,
  `vehiculo_id` int(11) DEFAULT NULL,
  `nombre` varchar(120) NOT NULL,
  `telefono` varchar(30) NOT NULL,
  `correo` varchar(150) DEFAULT NULL,
  `asunto` varchar(150) DEFAULT NULL,
  `mensaje` text NOT NULL,
  `estado` enum('pendiente','contactado','cerrado') DEFAULT 'pendiente',
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `lineas`
--

CREATE TABLE `lineas` (
  `id` int(11) NOT NULL,
  `marca_id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `estado` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `lineas`
--

INSERT INTO `lineas` (`id`, `marca_id`, `nombre`, `estado`) VALUES
(1, 1, 'Onix', 1),
(2, 1, 'Spark GT', 1),
(3, 1, 'Tracker', 1),
(4, 1, 'Captiva', 1),
(5, 2, 'Logan', 1),
(6, 2, 'Sandero', 1),
(7, 2, 'Duster', 1),
(8, 2, 'Kwid', 1),
(9, 3, 'Mazda 2', 1),
(10, 3, 'Mazda 3', 1),
(11, 3, 'CX-5', 1),
(12, 4, 'Corolla', 1),
(13, 4, 'Hilux', 1),
(14, 4, 'Fortuner', 1),
(15, 5, 'Picanto', 1),
(16, 5, 'Rio', 1),
(17, 5, 'Sportage', 1),
(18, 6, 'Accent', 1),
(19, 6, 'Tucson', 1),
(20, 7, 'March', 1),
(21, 7, 'Versa', 1),
(22, 7, 'Kicks', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `marcas`
--

CREATE TABLE `marcas` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `estado` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `marcas`
--

INSERT INTO `marcas` (`id`, `nombre`, `estado`) VALUES
(1, 'Chevrolet', 1),
(2, 'Renault', 1),
(3, 'Mazda', 1),
(4, 'Toyota', 1),
(5, 'Kia', 1),
(6, 'Hyundai', 1),
(7, 'Nissan', 1),
(8, 'Volkswagen', 1),
(9, 'Ford', 1),
(10, 'BMW', 1),
(11, 'Mercedes-Benz', 1),
(12, 'Suzuki', 1),
(13, 'Honda', 1),
(14, 'Audi', 1),
(15, 'Jeep', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitudes_venta`
--

CREATE TABLE `solicitudes_venta` (
  `id` int(11) NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `telefono` varchar(30) NOT NULL,
  `correo` varchar(150) DEFAULT NULL,
  `marca` varchar(100) NOT NULL,
  `linea` varchar(100) DEFAULT NULL,
  `modelo` year(4) DEFAULT NULL,
  `kilometraje` int(10) UNSIGNED DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `estado` enum('pendiente','en_revision','aprobada','rechazada') DEFAULT 'pendiente',
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `usuario` varchar(60) NOT NULL,
  `correo` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('administrador','editor') DEFAULT 'administrador',
  `estado` tinyint(1) DEFAULT 1,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `usuario`, `correo`, `password`, `rol`, `estado`, `fecha_creacion`) VALUES
(1, 'Administrador', 'admin', 'admin@aldairautomotores.com', '123\n', 'administrador', 1, '2026-11-16 14:49:51'),
(2, 'Usuario Pruebas', 'prueba01', 'prueba01@ejemplo.com', '$2y$10$PL31rNz34HCxitm9c0uVCOBT3RxOXiGR4MRb1eAxUcB4dVbMF8PJi', 'administrador', 1, '2026-12-12 18:14:44');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vehiculos`
--

CREATE TABLE `vehiculos` (
  `id` int(11) NOT NULL,
  `codigo` varchar(30) NOT NULL,
  `marca_id` int(11) NOT NULL,
  `linea_id` int(11) NOT NULL,
  `modelo` year(4) NOT NULL,
  `kilometraje` int(10) UNSIGNED DEFAULT 0,
  `transmision` enum('Mecánica','Automática','Otra') DEFAULT 'Mecánica',
  `combustible` enum('Gasolina','Diésel','Gas','Híbrido','Eléctrico','Otro') DEFAULT 'Gasolina',
  `precio` decimal(15,2) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `caracteristicas` text DEFAULT NULL,
  `estado` enum('disponible','reservado','vendido') DEFAULT 'disponible',
  `destacado` tinyint(1) DEFAULT 0,
  `publicado` tinyint(1) DEFAULT 1,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `vehiculos`
--

INSERT INTO `vehiculos` (`id`, `codigo`, `marca_id`, `linea_id`, `modelo`, `kilometraje`, `transmision`, `combustible`, `precio`, `descripcion`, `caracteristicas`, `estado`, `destacado`, `publicado`, `fecha_registro`, `fecha_actualizacion`) VALUES
(1, 'ALD-001', 7, 22, '2026', 22195, 'Mecánica', 'Gasolina', 19999999.94, '', '', 'disponible', 0, 1, '2026-11-16 14:59:46', '2026-12-12 20:35:13');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vehiculo_fotos`
--

CREATE TABLE `vehiculo_fotos` (
  `id` int(11) NOT NULL,
  `vehiculo_id` int(11) NOT NULL,
  `ruta_imagen` varchar(255) NOT NULL,
  `imagen_principal` tinyint(1) DEFAULT 0,
  `orden` int(11) DEFAULT 0,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `vehiculo_fotos`
--

INSERT INTO `vehiculo_fotos` (`id`, `vehiculo_id`, `ruta_imagen`, `imagen_principal`, `orden`, `fecha_creacion`) VALUES
(1, 1, 'img/297e1599299f4301e719807f06228cf68aac203b.png', 0, 1, '2026-12-12 20:25:37'),
(2, 1, 'img/109d5eef522fb70a5049cf6a7e6ea12000399fbb.png', 0, 0, '2026-12-12 20:32:30'),
(3, 1, 'img/1219281bb378da8988bc31947087766532c17980.png', 1, 0, '2026-12-12 20:32:52');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `contactos`
--
ALTER TABLE `contactos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_contacto_vehiculo` (`vehiculo_id`),
  ADD KEY `idx_contactos_estado` (`estado`);

--
-- Indices de la tabla `lineas`
--
ALTER TABLE `lineas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_marca_linea` (`marca_id`,`nombre`);

--
-- Indices de la tabla `marcas`
--
ALTER TABLE `marcas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `solicitudes_venta`
--
ALTER TABLE `solicitudes_venta`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- Indices de la tabla `vehiculos`
--
ALTER TABLE `vehiculos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo` (`codigo`),
  ADD KEY `fk_vehiculo_marca` (`marca_id`),
  ADD KEY `fk_vehiculo_linea` (`linea_id`),
  ADD KEY `idx_vehiculo_estado` (`estado`),
  ADD KEY `idx_vehiculo_destacado` (`destacado`),
  ADD KEY `idx_vehiculo_modelo` (`modelo`),
  ADD KEY `idx_vehiculo_precio` (`precio`);

--
-- Indices de la tabla `vehiculo_fotos`
--
ALTER TABLE `vehiculo_fotos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_fotos_vehiculo` (`vehiculo_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `contactos`
--
ALTER TABLE `contactos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `lineas`
--
ALTER TABLE `lineas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT de la tabla `marcas`
--
ALTER TABLE `marcas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `solicitudes_venta`
--
ALTER TABLE `solicitudes_venta`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `vehiculos`
--
ALTER TABLE `vehiculos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `vehiculo_fotos`
--
ALTER TABLE `vehiculo_fotos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `contactos`
--
ALTER TABLE `contactos`
  ADD CONSTRAINT `fk_contacto_vehiculo` FOREIGN KEY (`vehiculo_id`) REFERENCES `vehiculos` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Filtros para la tabla `lineas`
--
ALTER TABLE `lineas`
  ADD CONSTRAINT `fk_lineas_marca` FOREIGN KEY (`marca_id`) REFERENCES `marcas` (`id`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `vehiculos`
--
ALTER TABLE `vehiculos`
  ADD CONSTRAINT `fk_vehiculo_linea` FOREIGN KEY (`linea_id`) REFERENCES `lineas` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_vehiculo_marca` FOREIGN KEY (`marca_id`) REFERENCES `marcas` (`id`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `vehiculo_fotos`
--
ALTER TABLE `vehiculo_fotos`
  ADD CONSTRAINT `fk_fotos_vehiculo` FOREIGN KEY (`vehiculo_id`) REFERENCES `vehiculos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
