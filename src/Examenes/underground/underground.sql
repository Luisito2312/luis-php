CREATE DATABASE IF NOT EXISTS underground CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE underground;

CREATE TABLE ESTACION (
    idEstacion INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    linea VARCHAR(20) NOT NULL
);

CREATE TABLE INCIDENCIA (
    idIncidencia INT AUTO_INCREMENT PRIMARY KEY,
    idEstacion INT NOT NULL,
    codigo VARCHAR(20) NOT NULL UNIQUE,
    descripcion VARCHAR(255) NOT NULL,
    fecha DATETIME NOT NULL,
    gravedad TINYINT NOT NULL CHECK (gravedad BETWEEN 1 AND 5),
    estado CHAR(1) NOT NULL CHECK (estado IN ('N', 'I', 'R')),
    FOREIGN KEY (idEstacion) REFERENCES ESTACION(idEstacion)
);

INSERT INTO ESTACION (idEstacion, nombre, linea) VALUES
(1, 'Atarazanas', 'L1'),
(2, 'El Perchel', 'L2'),
(3, 'Universidad', 'L1'),
(4, 'La Luz - La Paz', 'L2'),
(5, 'Andalucía Tech', 'L1'),
(6, 'Palacio de los Deportes', 'L2'),
(7, 'Ciudad de la Justicia', 'L1'),
(8, 'Princesa - Huelin', 'L2');

INSERT INTO INCIDENCIA (idEstacion, codigo, descripcion, fecha, gravedad, estado) VALUES
(1, 'INC-1024', 'Avería en las escaleras mecánicas.', '2026-12-01 10:24:00', 5, 'N'),
(1, 'INC-1021', 'Fallo en la señalización del andén.', '2026-12-01 09:17:00', 4, 'I'),
(1, 'INC-1019', 'Iluminación intermitente en vestíbulo.', '2026-11-30 18:42:00', 3, 'I'),
(1, 'INC-1016', 'Puerta de acceso bloqueada.', '2026-11-30 14:05:00', 2, 'N'),
(1, 'INC-1014', 'Incidencia en el torno de salida.', '2026-11-30 11:20:00', 1, 'I'),
(2, 'INC-1105', 'Ascensor fuera de servicio.', '2026-11-25 13:15:00', 5, 'N'),
(2, 'INC-1106', 'Panel informativo apagado.', '2026-11-26 14:15:00', 2, 'I'),
(2, 'INC-1107', 'Cristal deteriorado.', '2026-11-27 15:15:00', 3, 'N'),
(2, 'INC-1108', 'Fallo de megafonía.', '2026-11-28 16:15:00', 4, 'R'),
(3, 'INC-1109', 'Fuga de agua.', '2026-11-29 17:15:00', 4, 'N'),
(3, 'INC-1110', 'Máquina de billetes averiada.', '2026-11-20 08:15:00', 2, 'R'),
(3, 'INC-1111', 'Luz de emergencia defectuosa.', '2026-11-21 09:15:00', 5, 'R'),
(4, 'INC-1112', 'Torno de entrada bloqueado.', '2026-11-22 10:15:00', 3, 'I'),
(4, 'INC-1113', 'Señal deteriorada.', '2026-11-23 11:15:00', 1, 'R'),
(4, 'INC-1114', 'Puerta automática averiada.', '2026-11-24 12:15:00', 4, 'R'),
(1, 'INC-1115', 'Filtración en el techo.', '2026-11-25 13:15:00', 5, 'R'),
(6, 'INC-1116', 'Papelera dañada.', '2026-11-26 14:15:00', 1, 'R'),
(6, 'INC-1117', 'Escalón deteriorado.', '2026-11-27 15:15:00', 3, 'R'),
(7, 'INC-1118', 'Fallo eléctrico.', '2026-11-28 16:15:00', 5, 'N'),
(7, 'INC-1119', 'Ascensor detenido.', '2026-11-29 17:15:00', 4, 'I'),
(7, 'INC-1120', 'Pantalla sin servicio.', '2026-11-20 08:15:00', 2, 'N'),
(7, 'INC-1121', 'Pasamanos suelto.', '2026-11-21 09:15:00', 3, 'R'),
(8, 'INC-1122', 'Sensor de puerta averiado.', '2026-11-22 10:15:00', 4, 'I'),
(8, 'INC-1123', 'Ruido en ventilación.', '2026-11-23 11:15:00', 2, 'N'),
(8, 'INC-1124', 'Luminaria fundida.', '2026-11-24 12:15:00', 1, 'R');
