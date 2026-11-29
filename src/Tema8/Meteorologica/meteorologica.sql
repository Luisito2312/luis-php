USE meteorologia;

CREATE TABLE IF NOT EXISTS medicion (
    identificador INT AUTO_INCREMENT PRIMARY KEY,
    ubicacion VARCHAR(100) NOT NULL,
    tipo ENUM('temperatura', 'humedad', 'presion atmosferica') NOT NULL,
    valor DECIMAL(6, 2) NOT NULL,
    fecha DATE NOT NULL,
    hora TIME NOT NULL
);

INSERT INTO medicion (ubicacion, tipo, valor, fecha, hora) VALUES
('Estación Norte', 'temperatura', 21.50, '2026-11-29', '08:30:00'),
('Estación Norte', 'humedad', 64.00, '2026-11-29', '08:30:00'),
('Estación Sur', 'presion atmosferica', 1013.25, '2026-11-29', '09:00:00');