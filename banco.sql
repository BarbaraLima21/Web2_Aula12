CREATE DATABASE IF NOT EXISTS aula12 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE aula12;
CREATE TABLE IF NOT EXISTS usuarios (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nome VARCHAR(200) NOT NULL,
 email VARCHAR(200) NOT NULL UNIQUE,
 senha CHAR(64) NOT NULL,
 tipo ENUM('consumidor','entregador','gerente') NOT NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS entregas (
 id INT AUTO_INCREMENT PRIMARY KEY,
 id_consumidor INT NOT NULL,
 id_entregador INT DEFAULT NULL,
 largura DECIMAL(10,2) NOT NULL,
 altura DECIMAL(10,2) NOT NULL,
 profundidade DECIMAL(10,2) NOT NULL,
 peso DECIMAL(10,2) NOT NULL,
 sensivel TINYINT(1) NOT NULL DEFAULT 0,
 status ENUM('disponivel','em_rota','entregue','cancelado') NOT NULL DEFAULT 'disponivel',
 FOREIGN KEY (id_consumidor) REFERENCES usuarios(id),
 FOREIGN KEY (id_entregador) REFERENCES usuarios(id)
) ENGINE=InnoDB;
