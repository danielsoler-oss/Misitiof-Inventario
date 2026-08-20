-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 29-07-2026 a las 04:23:25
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
-- Base de datos: `sistema_fares`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `idcli` int(11) NOT NULL,
  `nomcli` text NOT NULL,
  `direccion` text DEFAULT NULL,
  `telres_cli` text DEFAULT NULL,
  `telcel_cli` text DEFAULT NULL,
  `email_cli` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`idcli`, `nomcli`, `direccion`, `telres_cli`, `telcel_cli`, `email_cli`) VALUES
(1, 'Alexandra Valeriano', 'Ajuterique', '1234-6798', '8976-3455', 'alexandra@gmail'),
(2, 'Carlos', 'Comayagua', '6543-8907', '2345-6452', 'carlos@gmail'),
(3, 'Axel', 'La sabana', '5432-6789', '9087-1234', 'axel@gmail'),
(4, 'Ashley', 'San blas', '3455-2289', '1256-7890', 'ashley@gmail'),
(5, 'David', 'Santa Lucia', '7789-6563', '2344-5698', 'david@gmail'),
(6, 'Seyli', 'Col. Piedras Bonitas', '7689-5543', '2243-6155', 'seyli@gmail'),
(7, 'Daniel', 'Lomas del rio', '3250-4432', '8879-6040', 'daniel@gmail');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`idcli`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `idcli` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
