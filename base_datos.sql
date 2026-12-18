CREATE DATABASE IF NOT EXISTS pasificode_soporte CHARACTER SET utf8mb4;
USE pasificode_soporte;

CREATE TABLE clientes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  telefono VARCHAR(20) NOT NULL,
  direccion VARCHAR(150),
  creado DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE equipos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cliente_id INT NOT NULL,
  tipo ENUM('Computador','Impresora','Biométrico','Red') NOT NULL,
  descripcion VARCHAR(150) NOT NULL,
  FOREIGN KEY (cliente_id) REFERENCES clientes(id)
);

CREATE TABLE solicitudes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  equipo_id INT NOT NULL,
  problema TEXT NOT NULL,
  solucion TEXT,
  estado ENUM('Pendiente','En proceso','Terminada') DEFAULT 'Pendiente',
  creada DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (equipo_id) REFERENCES equipos(id)
);
