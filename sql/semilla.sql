CREATE DATABASE IF NOT EXISTS reclamos;
USE reclamos;

CREATE TABLE IF NOT EXISTS reclamos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(100) NOT NULL,
  estado VARCHAR(50) NOT NULL DEFAULT 'abierto'
);

INSERT INTO reclamos (titulo, estado) VALUES
  ('Error en inicio de sesion', 'abierto'),
  ('Demora en carga de reporte', 'en_proceso');
