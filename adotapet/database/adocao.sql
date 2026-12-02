CREATE DATABASE adocao;
USE adocao;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    email VARCHAR(100),
    senha VARCHAR(255)
);

CREATE TABLE abrigos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    email VARCHAR(100),
    telefone VARCHAR(20),
    cep VARCHAR(8),
    cidade VARCHAR(100),
    uf VARCHAR(2)
);

CREATE TABLE animais (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    especie VARCHAR(50),
    raca VARCHAR(100),
    idade VARCHAR(30),
    tempo_adocao VARCHAR(50),
    id_abrigo INT,
    FOREIGN KEY (id_abrigo) REFERENCES abrigos(id)
);

INSERT INTO abrigos (nome, email, telefone, cep, cidade, uf) VALUES
('Abrigo Patas Felizes', 'patas@email.com', '14999990000', '17015000', 'Bauru', 'SP'),
('Lar dos Bichinhos', 'lar@email.com', '14988880000', '17053000', 'Bauru', 'SP');

INSERT INTO animais (nome, especie, raca, idade, tempo_adocao, id_abrigo) VALUES
('Luna', 'Gato', 'SRD', '1 ano', '2 meses', 1),
('Thor', 'Cachorro', 'Labrador', '3 anos', '5 meses', 1),
('Mel', 'Cachorro', 'SRD', '8 meses', '1 mês', 2),
('Nino', 'Gato', 'Siamês', '2 anos', '4 meses', 2);
