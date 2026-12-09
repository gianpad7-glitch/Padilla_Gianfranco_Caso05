SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS caso05_cafeteria_gianfranco CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE caso05_cafeteria_gianfranco;
CREATE TABLE usuarios (
 id INT PRIMARY KEY AUTO_INCREMENT,
 usuario VARCHAR(32) UNIQUE NOT NULL,
 nombre VARCHAR(60) NOT NULL,
 clave VARCHAR(255) NOT NULL,
 rol ENUM('Caja','Cocina') NOT NULL
) ENGINE=InnoDB;
CREATE TABLE productos (
 id INT PRIMARY KEY AUTO_INCREMENT,
 codigo VARCHAR(16) NOT NULL UNIQUE,
 nombre VARCHAR(80) NOT NULL,
 precio DECIMAL(9,2) NOT NULL CHECK (precio >= 0),
 activo BOOLEAN NOT NULL
) ENGINE=InnoDB;
CREATE TABLE pedidos (
 id INT PRIMARY KEY AUTO_INCREMENT,
 producto_id INT NOT NULL,
 cajero_id INT NOT NULL,
 codigo VARCHAR(16) NOT NULL,
 cantidad INT NOT NULL CHECK (cantidad BETWEEN 1 AND 10),
 precio_unitario DECIMAL(9,2) NOT NULL,
 total DECIMAL(11,2) NOT NULL,
 estado ENUM('Pendiente','Preparado') NOT NULL DEFAULT 'Pendiente',
 creado TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (producto_id) REFERENCES productos(id),
 FOREIGN KEY (cajero_id) REFERENCES usuarios(id),
 CHECK (total = precio_unitario * cantidad)
) ENGINE=InnoDB;
INSERT INTO productos(codigo,nombre,precio,activo) VALUES
('CAF-01','Sándwich',6.50,1),('CAF-02','Jugo',4.00,0);
INSERT INTO usuarios(usuario,nombre,clave,rol) VALUES
('diego','Diego','$2y$12$P62t5xNKkHrPqRYZpPedFOUXNijGqT8JOu1EL84is2EiiJ.JGM1qm','Caja'),('cocina','Rosa','$2y$12$.9L4tjkUvf4EhQPLTSbleOIh8SPMj9cZl.T3NG5VeQPD0FiPCaig.','Cocina');
