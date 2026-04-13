CREATE DATABASE IF NOT EXISTS ferreteria_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ferreteria_db;
CREATE TABLE IF NOT EXISTS categorias (id INT AUTO_INCREMENT PRIMARY KEY, nombre VARCHAR(100) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE IF NOT EXISTS productos (id INT AUTO_INCREMENT PRIMARY KEY, nombre VARCHAR(200) NOT NULL, categoria_id INT, stock INT DEFAULT 0, stock_minimo INT DEFAULT 5, precio DECIMAL(10,2) NOT NULL, codigo VARCHAR(50) UNIQUE, activo TINYINT DEFAULT 1, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (categoria_id) REFERENCES categorias(id));
CREATE TABLE IF NOT EXISTS ventas (id INT AUTO_INCREMENT PRIMARY KEY, cliente VARCHAR(200) DEFAULT 'Consumidor final', total DECIMAL(10,2), fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP, usuario_id INT);
CREATE TABLE IF NOT EXISTS detalle_ventas (id INT AUTO_INCREMENT PRIMARY KEY, venta_id INT, producto_id INT, cantidad INT, precio_unitario DECIMAL(10,2), subtotal DECIMAL(10,2), FOREIGN KEY (venta_id) REFERENCES ventas(id), FOREIGN KEY (producto_id) REFERENCES productos(id));
INSERT INTO categorias (nombre) VALUES ('Herramientas'),('Electricidad'),('Plomería'),('Pinturas'),('Tornillería'),('Madera');
INSERT INTO productos (nombre, categoria_id, stock, stock_minimo, precio, codigo) VALUES
('Martillo de Carpintero',1,25,5,8.50,'HRR-001'),('Clavos 2"',5,500,50,0.80,'CLV-001'),
('Cable eléctrico 12AWG',2,3,10,1.20,'ELC-001'),('Tubo PVC 1/2"',3,30,10,2.50,'PLM-001'),
('Pintura blanca 1L',4,2,5,6.00,'PNT-001'),('Destornillador Phillips',1,40,8,3.25,'HRR-002'),
('Llaves mixtas set',1,12,4,15.00,'HRR-003'),('Tornillos autoperfo 1"',5,200,30,1.50,'TRN-001');
