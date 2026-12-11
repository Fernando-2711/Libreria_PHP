DROP DATABASE IF EXISTS libreria;
CREATE DATABASE libreria CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;
USE libreria;
CREATE TABLE Clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);


CREATE TABLE Libros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    autor VARCHAR(150) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(8,2) NOT NULL
);


CREATE TABLE Facturas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_factura_cliente FOREIGN KEY (cliente_id) REFERENCES Clientes(id)
);

CREATE TABLE Lineas_Factura (
    id INT AUTO_INCREMENT PRIMARY KEY,
    factura_id INT NOT NULL,
    libro_id INT NOT NULL,
    cantidad INT NOT NULL,
    precio DECIMAL(8,2) NOT NULL,
    importe DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_linea_factura FOREIGN KEY (factura_id) REFERENCES Facturas(id) ON DELETE CASCADE,
    CONSTRAINT fk_linea_libro FOREIGN KEY (libro_id) REFERENCES Libros(id)
);

INSERT INTO Clientes (nombre, email, password)
VALUES ('Paco Lopez', 'paco@gmail.com', '1234');


INSERT INTO Libros (titulo, autor, descripcion, precio) VALUES
('El Quijote', 'Miguel de Cervantes', 'Clasico de la literatura espanola.', 19.95),
('1984', 'George Orwell', 'Distopia sobre una sociedad controlada.', 14.95),
('Rebelion en la granja', 'George Orwell', 'Fabula politica sobre el poder.', 12.50),
('La sombra del viento', 'Carlos Ruiz Zafon', 'Misterio ambientado en Barcelona.', 21.90),
('El juego del angel', 'Carlos Ruiz Zafon', 'Novela de suspense y fantasia.', 22.50),
('Los pilares de la tierra', 'Ken Follett', 'Novela historica medieval.', 24.95),
('Un mundo sin fin', 'Ken Follett', 'Continuacion de Los pilares de la tierra.', 25.95),
('Codigo Limpio', 'Robert C. Martin', 'Buenas practicas para programadores.', 39.95),
('El programador pragmatico', 'Andrew Hunt', 'Consejos para desarrollo profesional.', 37.50),
('PHP Moderno', 'Josh Lockhart', 'Desarrollo moderno con PHP.', 29.95),
('Aprendiendo SQL', 'Alan Beaulieu', 'Introduccion practica a SQL.', 28.90),
('Docker para desarrolladores', 'Richard Bullington', 'Guia practica de Docker.', 31.95),
('JavaScript: The Good Parts', 'Douglas Crockford', 'Fundamentos de JavaScript.', 26.90),
('Clean Architecture', 'Robert C. Martin', 'Arquitecturas mantenibles.', 42.50),
('Patrones de Diseño', 'Erich Gamma', 'Patrones clasicos de software.', 44.95),
('Harry Potter y la piedra filosofal', 'J.K. Rowling', 'Inicio de la saga magica.', 18.95),
('Harry Potter y la camara secreta', 'J.K. Rowling', 'Segunda aventura de Harry.', 18.95),
('El Hobbit', 'J.R.R. Tolkien', 'Aventura previa al Senor de los Anillos.', 17.50),
('El Senor de los Anillos', 'J.R.R. Tolkien', 'Trilogia epica de fantasia.', 34.95),
('Dune', 'Frank Herbert', 'Clasico de la ciencia ficcion.', 27.95);

INSERT INTO Facturas (cliente_id, total)
VALUES (1, 74.85);

INSERT INTO Lineas_Factura
(factura_id, libro_id, cantidad, precio, importe)
VALUES
    (1, 1, 1, 19.95, 19.95),
    (1, 4, 1, 21.90, 21.90),
    (1, 8, 1, 39.95, 39.95);