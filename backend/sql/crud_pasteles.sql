CREATE DATABASE crud_pasteles;
USE crud_pasteles;

-- Tabla ingrediente
CREATE TABLE ingrediente (
  id_ingrediente INT(11) NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(100) NOT NULL,
  descripcion VARCHAR(150) NOT NULL,
  fecha_ingreso DATE NOT NULL,
  fecha_vencimiento DATE NOT NULL,
  PRIMARY KEY (id_ingrediente)
);

INSERT INTO ingrediente (id_ingrediente, nombre, descripcion, fecha_ingreso, fecha_vencimiento) VALUES
(2, 'Harina', 'Harina de trigo', '2026-07-20', '2026-08-20'),
(3, 'fresas', 'fresas cortadas', '2026-07-17', '2026-07-27'),
(4, 'huevo', 'claras de huevo', '2026-07-22', '2026-08-12'),
(7, 'chocolate', '', '2026-07-09', '2026-08-05'),
(8, 'melocoton', 'trozos de melocoton', '2026-07-16', '2026-07-31'),
(9, 'cerezas', '', '2026-07-24', '2026-07-31');

-- Tabla pastel
CREATE TABLE pastel (
  id_pastel INT(11) NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(50) NOT NULL,
  descripcion VARCHAR(150) NOT NULL,
  preparado_por VARCHAR(50) NOT NULL,
  fecha_creacion DATE NOT NULL,
  fecha_vencimiento DATE NOT NULL,
  PRIMARY KEY (id_pastel)
);

INSERT INTO pastel (id_pastel, nombre, descripcion, preparado_por, fecha_creacion, fecha_vencimiento) VALUES
(1, 'Pastel de chocolate', 'Pastel de pan, cubierto con chocolate', 'Daniel Lima', '2026-07-24', '2026-07-27'),
(2, 'Pastel de fresas con crema', 'pastel de pan, con relleno cremoso, turron y fresas', 'Daniel Lima', '2026-07-24', '2026-07-26'),
(3, 'pastel de frutas', 'pastel de pan humedo, con frutas mixtas ', 'Daniel Lima', '2026-07-24', '2026-07-27'),
(4, 'pastel de frutos rojos', 'pastel de fresas, cerezas', 'Daniel Lima', '2026-07-24', '2026-07-26');

-- Tabla pastel_ingredientes
CREATE TABLE pastel_ingredientes (
  id_pastel_ingrediente INT(11) NOT NULL AUTO_INCREMENT,
  id_pastel INT(11) NOT NULL,
  id_ingrediente INT(11) NOT NULL,
  PRIMARY KEY (id_pastel_ingrediente),
  FOREIGN KEY (id_pastel) REFERENCES pastel(id_pastel) ON DELETE CASCADE,
  FOREIGN KEY (id_ingrediente) REFERENCES ingrediente(id_ingrediente) ON DELETE CASCADE
);

INSERT INTO pastel_ingredientes (id_pastel_ingrediente, id_pastel, id_ingrediente) VALUES
(3, 2, 3),
(4, 2, 2),
(5, 2, 4),
(6, 1, 2),
(8, 3, 3),
(9, 3, 8),
(10, 4, 3),
(11, 4, 9),
(12, 4, 2),
(13, 4, 4);
