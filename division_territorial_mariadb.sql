-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 04-03-2025 a las 02:14:50
-- Versión del servidor: 8.3.0
-- Versión de PHP: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `division_territorial`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `añoescolar`
--

DROP TABLE IF EXISTS `añoescolar`;
CREATE TABLE IF NOT EXISTS `añoescolar` (
  `Id_AñoE` int NOT NULL AUTO_INCREMENT,
  `Descripcion_AÑ` varchar(20) NOT NULL,
  `Nivel` enum('Primaria','Secundaria') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`Id_AñoE`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `añoescolar`
--

INSERT INTO `añoescolar` (`Id_AñoE`, `Descripcion_AÑ`, `Nivel`) VALUES
(1, '1er grado', 'Primaria'),
(2, '2do grado', 'Primaria'),
(3, '3er grado', 'Primaria');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ciudad`
--

DROP TABLE IF EXISTS `ciudad`;
CREATE TABLE IF NOT EXISTS `ciudad` (
  `Id_Ciudad` int NOT NULL AUTO_INCREMENT,
  `Descripcion_C` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `Id_Parroquias` int NOT NULL,
  PRIMARY KEY (`Id_Ciudad`),
  KEY `IdParroquia` (`Id_Parroquias`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ciudad`
--

INSERT INTO `ciudad` (`Id_Ciudad`, `Descripcion_C`, `Id_Parroquias`) VALUES
(1, 'Villa rosa', 1),
(2, 'El boton', 2),
(3, 'Maracaibo', 3),
(4, 'La plata', 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado`
--

DROP TABLE IF EXISTS `estado`;
CREATE TABLE IF NOT EXISTS `estado` (
  `Id_Estados` int NOT NULL AUTO_INCREMENT,
  `Descripcion_E` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `Id_Pais` int NOT NULL,
  `Status_E` enum('Activo','Inactivo') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'Activo',
  PRIMARY KEY (`Id_Estados`),
  KEY `Id_Pais` (`Id_Pais`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `estado`
--

INSERT INTO `estado` (`Id_Estados`, `Descripcion_E`, `Id_Pais`, `Status_E`) VALUES
(1, 'Nueva esparta', 1, 'Activo'),
(2, 'Zulia', 1, 'Activo'),
(3, 'Buenos aires', 2, 'Activo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estudiante`
--

DROP TABLE IF EXISTS `estudiante`;
CREATE TABLE IF NOT EXISTS `estudiante` (
  `Id_Estudiante` int NOT NULL AUTO_INCREMENT,
  `Id_Persona` int DEFAULT NULL,
  `CedulaEstudiantil` varchar(20) NOT NULL,
  `NoPartidaNacimiento` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `FechaNacimiento` date NOT NULL,
  `Sexo` enum('Masculino','Femenino') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `LugarNacimiento` int DEFAULT NULL,
  `TelefonoEmergencia` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `AlergicoMedicamento` varchar(50) DEFAULT NULL,
  `AlergicoComida` varchar(50) DEFAULT NULL,
  `Enfermedades` text,
  `ConQuienVive` int DEFAULT NULL,
  `Estatura` float DEFAULT NULL,
  `Peso` float DEFAULT NULL,
  `TallaCamisa` varchar(10) DEFAULT NULL,
  `TallaCalzado` varchar(10) DEFAULT NULL,
  `TallaPantalon` varchar(10) DEFAULT NULL,
  `DocumentosAnexos` text,
  PRIMARY KEY (`Id_Estudiante`),
  UNIQUE KEY `CedulaEstudiantil` (`CedulaEstudiantil`),
  KEY `Id_Persona` (`Id_Persona`),
  KEY `LugarNacimiento` (`LugarNacimiento`),
  KEY `ConQuienVive` (`ConQuienVive`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `estudiante`
--

INSERT INTO `estudiante` (`Id_Estudiante`, `Id_Persona`, `CedulaEstudiantil`, `NoPartidaNacimiento`, `FechaNacimiento`, `Sexo`, `LugarNacimiento`, `TelefonoEmergencia`, `AlergicoMedicamento`, `AlergicoComida`, `Enfermedades`, `ConQuienVive`, `Estatura`, `Peso`, `TallaCamisa`, `TallaCalzado`, `TallaPantalon`, `DocumentosAnexos`) VALUES
(1, 17, 'V11429985921', '431', '2014-01-03', 'Masculino', 3, '04248941939', 'No', 'Pan', 'Loco', 1, 104, 20, '26', '30', '26', NULL),
(2, 20, 'V11629985921', '1234567', '2016-12-10', 'Femenino', 1, '04248941939', 'acetaminofen', 'pollo', 'covid', 1, 104, 20, '20', '30', '32', NULL),
(3, 22, 'V11112345678', '4312', '2011-11-11', 'Masculino', 4, '04141234567', 'loratadina', 'Gato', 'Miope', 2, 120, 40, '33', '40', '31', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inscripcion`
--

DROP TABLE IF EXISTS `inscripcion`;
CREATE TABLE IF NOT EXISTS `inscripcion` (
  `Id_Inscripcion` int NOT NULL AUTO_INCREMENT,
  `Id_Estudi` int NOT NULL,
  `Id_Perio` int NOT NULL,
  `Id_Ano` int NOT NULL,
  `Fecha_Inscripcion` date NOT NULL,
  `Calificacion` enum('A - Excelente','B - Bueno','C - Regular','D - Deficiente') NOT NULL,
  PRIMARY KEY (`Id_Inscripcion`),
  KEY `Id_Estudi` (`Id_Estudi`),
  KEY `Id_Perio` (`Id_Perio`),
  KEY `Id_Ano` (`Id_Ano`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `inscripcion`
--

INSERT INTO `inscripcion` (`Id_Inscripcion`, `Id_Estudi`, `Id_Perio`, `Id_Ano`, `Fecha_Inscripcion`, `Calificacion`) VALUES
(1, 3, 1, 2, '2025-03-03', 'B - Bueno'),
(2, 1, 1, 3, '2025-03-03', 'C - Regular'),
(3, 2, 1, 1, '2025-03-03', 'A - Excelente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `municipio`
--

DROP TABLE IF EXISTS `municipio`;
CREATE TABLE IF NOT EXISTS `municipio` (
  `Id_Municipio` int NOT NULL AUTO_INCREMENT,
  `Descripcion_M` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `Id_Estado` int NOT NULL,
  PRIMARY KEY (`Id_Municipio`),
  KEY `IdEstado` (`Id_Estado`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `municipio`
--

INSERT INTO `municipio` (`Id_Municipio`, `Descripcion_M`, `Id_Estado`) VALUES
(1, 'Garcia', 1),
(2, 'Villalba', 1),
(3, 'Maracaibo', 2),
(4, 'Santa fe', 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `padremadrerepresentante`
--

DROP TABLE IF EXISTS `padremadrerepresentante`;
CREATE TABLE IF NOT EXISTS `padremadrerepresentante` (
  `Id_Padre` int NOT NULL AUTO_INCREMENT,
  `Id_Persona` int DEFAULT NULL,
  `DireccionTrabajo` int DEFAULT NULL,
  PRIMARY KEY (`Id_Padre`),
  KEY `DireccionTrabajo` (`DireccionTrabajo`),
  KEY `Id_Persona` (`Id_Persona`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `padremadrerepresentante`
--

INSERT INTO `padremadrerepresentante` (`Id_Padre`, `Id_Persona`, `DireccionTrabajo`) VALUES
(1, 1, 1),
(2, 21, 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pais`
--

DROP TABLE IF EXISTS `pais`;
CREATE TABLE IF NOT EXISTS `pais` (
  `Id_Pais` int NOT NULL AUTO_INCREMENT,
  `Descripcion` varchar(100) NOT NULL,
  `Status` enum('Activo','Inactivo') DEFAULT 'Activo',
  PRIMARY KEY (`Id_Pais`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pais`
--

INSERT INTO `pais` (`Id_Pais`, `Descripcion`, `Status`) VALUES
(1, 'Venezuela', 'Activo'),
(2, 'Argentina', 'Activo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `parroquia`
--

DROP TABLE IF EXISTS `parroquia`;
CREATE TABLE IF NOT EXISTS `parroquia` (
  `Id_Parroquia` int NOT NULL AUTO_INCREMENT,
  `Descripcion_P` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `Id_Municipios` int NOT NULL,
  PRIMARY KEY (`Id_Parroquia`),
  KEY `IdMunicipio` (`Id_Municipios`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `parroquia`
--

INSERT INTO `parroquia` (`Id_Parroquia`, `Descripcion_P`, `Id_Municipios`) VALUES
(1, 'Francisco fajardo', 1),
(2, 'San pedro', 2),
(3, 'Chiquinquirá', 3),
(4, 'Basílica catedral metropolitana de la plata', 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `periodoescolar`
--

DROP TABLE IF EXISTS `periodoescolar`;
CREATE TABLE IF NOT EXISTS `periodoescolar` (
  `Id_PeriodoE` int NOT NULL AUTO_INCREMENT,
  `Descripcion_PE` varchar(20) NOT NULL,
  `Fecha_Inicio` date NOT NULL,
  `Fecha_Final` date NOT NULL,
  PRIMARY KEY (`Id_PeriodoE`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `periodoescolar`
--

INSERT INTO `periodoescolar` (`Id_PeriodoE`, `Descripcion_PE`, `Fecha_Inicio`, `Fecha_Final`) VALUES
(1, 'Periodo 2026-2027', '2026-01-01', '2027-01-01'),
(2, 'Periodo 2027-2028', '2027-01-01', '2028-01-01');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `persona`
--

DROP TABLE IF EXISTS `persona`;
CREATE TABLE IF NOT EXISTS `persona` (
  `Id_Persona` int NOT NULL AUTO_INCREMENT,
  `Cedula` varchar(20) NOT NULL,
  `Nombre` varchar(50) NOT NULL,
  `Apellido` varchar(50) NOT NULL,
  `EstadoCivil` enum('Soltero','Casado','Divorciado','Viudo') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `DireccionVive` int DEFAULT NULL,
  `Telefono1` varchar(15) DEFAULT NULL,
  `Telefono2` varchar(15) DEFAULT NULL,
  `CorreoElectronico` varchar(100) DEFAULT NULL,
  `Status` enum('Activo','Inactivo') DEFAULT 'Activo',
  PRIMARY KEY (`Id_Persona`),
  UNIQUE KEY `Cedula` (`Cedula`),
  KEY `DireccionVive` (`DireccionVive`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `persona`
--

INSERT INTO `persona` (`Id_Persona`, `Cedula`, `Nombre`, `Apellido`, `EstadoCivil`, `DireccionVive`, `Telefono1`, `Telefono2`, `CorreoElectronico`, `Status`) VALUES
(1, '29985921', 'Luis', 'Lunar', 'Soltero', 4, '04248941939', NULL, 'luislunar54321@gmail.com', 'Activo'),
(16, '13190153', 'aña', 'año', 'Soltero', 4, '0422222', NULL, 'asdasd@gmail.com', 'Activo'),
(17, 'V11429985921', 'Ben', 'Ben', NULL, 4, '04248941939', NULL, 'luislunar54321@gmail.com', 'Activo'),
(18, '10101010', 'Leo', 'Messi', 'Soltero', 4, '04160319047', NULL, 'messi@gmail.com', 'Activo'),
(20, 'V11629985921', 'Pedro', 'Lukaku', 'Soltero', 4, '04248941939', '', 'luislunar543219@gmail.com', 'Activo'),
(21, '12345678', 'Simon', 'Bolivar', 'Viudo', 2, '04241234567', NULL, 'simonbolivar@gmail.com', 'Activo'),
(22, 'V11112345678', 'Seman', 'Bolivar', NULL, 2, '04241234567', NULL, 'simonbolivar@gmail.com', 'Activo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `profesor`
--

DROP TABLE IF EXISTS `profesor`;
CREATE TABLE IF NOT EXISTS `profesor` (
  `Id_Profesor` int NOT NULL AUTO_INCREMENT,
  `Id_Persona` int DEFAULT NULL,
  `Sexo` enum('Masculino','Femenino') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `FechaNacimiento` date NOT NULL,
  `LugarNacimiento` int DEFAULT NULL,
  `TelefonoResidencial` varchar(15) DEFAULT NULL,
  `CorreoElectronico2` varchar(100) DEFAULT NULL,
  `CargoActual` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`Id_Profesor`),
  KEY `Id_Persona` (`Id_Persona`),
  KEY `LugarNacimiento` (`LugarNacimiento`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `profesor`
--

INSERT INTO `profesor` (`Id_Profesor`, `Id_Persona`, `Sexo`, `FechaNacimiento`, `LugarNacimiento`, `TelefonoResidencial`, `CorreoElectronico2`, `CargoActual`) VALUES
(1, 16, 'Masculino', '1993-01-03', 4, '', '', 'Docente');

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `ciudad`
--
ALTER TABLE `ciudad`
  ADD CONSTRAINT `ciudad_ibfk_1` FOREIGN KEY (`Id_Parroquias`) REFERENCES `parroquia` (`Id_Parroquia`);

--
-- Filtros para la tabla `estado`
--
ALTER TABLE `estado`
  ADD CONSTRAINT `estado_ibfk_1` FOREIGN KEY (`Id_Pais`) REFERENCES `pais` (`Id_Pais`);

--
-- Filtros para la tabla `estudiante`
--
ALTER TABLE `estudiante`
  ADD CONSTRAINT `estudiante_ibfk_1` FOREIGN KEY (`Id_Persona`) REFERENCES `persona` (`Id_Persona`),
  ADD CONSTRAINT `estudiante_ibfk_2` FOREIGN KEY (`LugarNacimiento`) REFERENCES `ciudad` (`Id_Ciudad`),
  ADD CONSTRAINT `estudiante_ibfk_3` FOREIGN KEY (`ConQuienVive`) REFERENCES `padremadrerepresentante` (`Id_Padre`);

--
-- Filtros para la tabla `inscripcion`
--
ALTER TABLE `inscripcion`
  ADD CONSTRAINT `inscripcion_ibfk_1` FOREIGN KEY (`Id_Estudi`) REFERENCES `estudiante` (`Id_Estudiante`),
  ADD CONSTRAINT `inscripcion_ibfk_2` FOREIGN KEY (`Id_Perio`) REFERENCES `periodoescolar` (`Id_PeriodoE`),
  ADD CONSTRAINT `inscripcion_ibfk_3` FOREIGN KEY (`Id_Ano`) REFERENCES `añoescolar` (`Id_AñoE`);

--
-- Filtros para la tabla `municipio`
--
ALTER TABLE `municipio`
  ADD CONSTRAINT `municipio_ibfk_1` FOREIGN KEY (`Id_Estado`) REFERENCES `estado` (`Id_Estados`);

--
-- Filtros para la tabla `padremadrerepresentante`
--
ALTER TABLE `padremadrerepresentante`
  ADD CONSTRAINT `padremadrerepresentante_ibfk_1` FOREIGN KEY (`DireccionTrabajo`) REFERENCES `ciudad` (`Id_Ciudad`),
  ADD CONSTRAINT `padremadrerepresentante_ibfk_2` FOREIGN KEY (`Id_Persona`) REFERENCES `persona` (`Id_Persona`);

--
-- Filtros para la tabla `parroquia`
--
ALTER TABLE `parroquia`
  ADD CONSTRAINT `parroquia_ibfk_1` FOREIGN KEY (`Id_Municipios`) REFERENCES `municipio` (`Id_Municipio`);

--
-- Filtros para la tabla `persona`
--
ALTER TABLE `persona`
  ADD CONSTRAINT `persona_ibfk_1` FOREIGN KEY (`DireccionVive`) REFERENCES `ciudad` (`Id_Ciudad`);

--
-- Filtros para la tabla `profesor`
--
ALTER TABLE `profesor`
  ADD CONSTRAINT `profesor_ibfk_1` FOREIGN KEY (`Id_Persona`) REFERENCES `persona` (`Id_Persona`),
  ADD CONSTRAINT `profesor_ibfk_2` FOREIGN KEY (`LugarNacimiento`) REFERENCES `ciudad` (`Id_Ciudad`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
