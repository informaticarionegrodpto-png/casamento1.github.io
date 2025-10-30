CREATE DATABASE casamento;
USE casamento;

CREATE TABLE historia (
  id INT PRIMARY KEY AUTO_INCREMENT,
  conteudo TEXT
);

CREATE TABLE presentes (
  id INT PRIMARY KEY AUTO_INCREMENT,
  nome VARCHAR(255),
  descricao TEXT,
  status ENUM('disponivel', 'reservado', 'comprado') DEFAULT 'disponivel'
);

CREATE TABLE fotos (
  id INT PRIMARY KEY AUTO_INCREMENT,
  arquivo VARCHAR(255),
  legenda VARCHAR(255)
);

CREATE TABLE admin (
  id INT PRIMARY KEY AUTO_INCREMENT,
  usuario VARCHAR(50),
  senha VARCHAR(255)
);

INSERT INTO admin (usuario, senha) VALUES ('admin', MD5('admin123'));