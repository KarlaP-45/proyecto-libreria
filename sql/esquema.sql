CREATE TABLE IF NOT EXISTS generos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS libros (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(150) NOT NULL,
  genero_id INT NOT NULL,
  sinopsis TEXT,
  precio DECIMAL(10, 2) NOT NULL,
  ejemplares INT NOT NULL,
  FOREIGN KEY (genero_id) REFERENCES generos(id)
);

INSERT INTO generos (id, nombre) VALUES
  (1, 'Novela'), (2, 'Cuento'), (3, 'Divulgación')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

INSERT INTO libros (id, titulo, genero_id, sinopsis, precio, ejemplares) VALUES
  (1, 'Cien años de soledad', 1, 'Siete generaciones de la familia Buendía en el pueblo de Macondo.', 189.00, 3),
  (2, 'Pedro Páramo', 1, 'Juan Preciado llega a Comala a buscar a un padre que nunca conoció.', 120.00, 5),
  (3, 'El llano en llamas', 2, 'Diecisiete cuentos sobre la vida en el campo mexicano.', 110.00, 0),
  (4, 'Aura', 1, 'Un joven historiador acepta un empleo extraño en una casona del centro.', 95.00, 2),
  (5, 'Breve historia del tiempo', 3, 'El origen y el destino del universo explicados sin fórmulas.', 210.00, 1),
  (6, 'Cosmos', 3, 'Un recorrido por la historia de la ciencia y nuestro lugar en el universo.', 245.00, 4),
  (7, 'Ficciones', 2, 'Laberintos, bibliotecas infinitas y espejos en relatos breves.', 160.00, 2),
  (8, 'Confabulario', 2, 'Relatos muy breves llenos de humor e ironía.', 130.00, 3)
ON DUPLICATE KEY UPDATE
  titulo = VALUES(titulo), genero_id = VALUES(genero_id),
  sinopsis = VALUES(sinopsis), precio = VALUES(precio), ejemplares = VALUES(ejemplares);