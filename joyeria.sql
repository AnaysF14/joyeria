-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 10-04-2025 a las 01:52:40
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `joyeria`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `contacto`
--

CREATE TABLE `contacto` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mensaje` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `categoria` varchar(255) NOT NULL,
  `descripcion` text NOT NULL,
  `material` varchar(255) NOT NULL,
  `ubicacion` varchar(255) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `imagen` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `categoria`, `descripcion`, `material`, `ubicacion`, `precio`, `imagen`) VALUES
(1, 'Anillo de Rubí', 'anillos', 'Un hermoso anillo de rubí montado en oro de 18 quilates.', 'Oro 18k, Rubí natural', 'Disponible en Joyería Elegancia y tiendas especializadas', 300.00, 'anilloR.webp'),
(2, 'Anillo de Esmeralda', 'anillos', 'Anillo sofisticado con esmeralda engastada en oro blanco.', 'Oro Blanco 18k, Esmeralda Natural', 'Disponible en Joyería Elegancia', 279.99, 'anilloe.webp'),
(3, 'Anillo de Zafiro', 'anillos', 'Anillo con zafiro azul montado en oro amarillo.', 'Oro Amarillo 18k, Zafiro Azul', 'Disponible en tiendas de lujo y Joyería Elegancia', 279.99, 'anilloz.webp'),
(4, 'Collar con Perlas', 'collares', 'Collar elegante de perlas cultivadas con cierre de plata.', 'Perlas naturales, Plata de Ley', 'Disponible en Joyería Elegancia y distribuidores autorizados', 399.99, 'collar.webp'),
(5, 'Collar de Diamantes', 'collares', 'Lujoso collar de diamantes engastados en oro blanco.', 'Oro Blanco 24k, Diamantes Naturales', 'Exclusivo en Joyería Elegancia', 599.99, 'collard.webp'),
(6, 'Collar de Plata con Dije de Corazón', 'collares', 'Collar romántico con dije de corazón en zirconita.', 'Plata de Ley, Circonita', 'Disponible en todas las sucursales', 259.99, 'corazon.webp'),
(7, 'Pulsera de Oro', 'pulseras', 'Pulsera de oro puro con diseño minimalista.', 'Oro 24k', 'Exclusivo en Joyería Elegancia', 789.99, 'pulsera.webp'),
(8, 'Pulsera de Oro Blanco', 'pulseras', 'Pulsera de oro blanco con acabado pulido, elegante y moderna.', 'Oro Blanco 18k', 'Disponible en Joyería Elegancia y tiendas exclusivas', 499.99, 'pulseraOR.webp'),
(9, 'Pulsera de Cuentas de Amatista', 'pulseras', 'Pulsera de cuentas de amatista con cierre ajustable.', 'Cuarzo amatista natural', 'Disponible en línea y tiendas especializadas', 139.99, 'cuentas.webp');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('admin','editor','usuario') NOT NULL DEFAULT 'usuario',
  `mfa_enabled` tinyint(1) DEFAULT 0,
  `avatar` varchar(255) DEFAULT 'default-avatar.jpg',
  `mfa_secret` varchar(255) DEFAULT NULL,
  `iv` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `email`, `password`, `rol`, `mfa_enabled`, `avatar`, `mfa_secret`, `iv`) VALUES
(1, 'Erika', 'QjBjbTNmZzlFWGZVZVJacGs4LzZzNDZBMklrOTN1ekMzdTA1SkVSQVVoTT0=', '$2y$10$j2c1JXt0DkqOEOC0mF8D3OgFv89PusRXJQub4cSI/UY4mtMZmOUhW', 'usuario', 0, 'default-avatar.jpg', NULL, ''),
(2, 'Admin', 'bUQwYVl5NjBqdTVuTzJ0TWQxcHo2Zz09', '$2y$10$DL7eGneRyeJsZYZxtA97JuKxHv/ycwA2wilzZ8FpoSG1yx4FNhmtW', 'admin', 0, 'default-avatar.jpg', NULL, ''),
(3, 'Editor', 'M09EY0x3aHVXMEREazVIUEpoQWRxWmg0T0FmSDFYc0dZb1ZVcXlFV0tyUT0=', '$2y$10$xK/h09siVk9Jr/QVSWql2OjtlSZb71ziSSWDsC2OMqhHsGF8GPaoe', 'editor', 0, 'default-avatar.jpg', NULL, '');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `contacto`
--
ALTER TABLE `contacto`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `contacto`
--
ALTER TABLE `contacto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
