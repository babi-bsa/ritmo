CREATE DATABASE IF NOT EXISTS ritmoenem
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE ritmoenem;

-- Tabela de usuários
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    foto VARCHAR(255) DEFAULT NULL,
    estilos TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela principal dos cronogramas
CREATE TABLE cronogramas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    horas INT NOT NULL,
    bloco_min INT NOT NULL,
    horario_inicio TIME NOT NULL,
    horario_fim TIME NOT NULL,
    dias JSON NOT NULL,
    prioridades JSON NOT NULL,
    usuario_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_cronogramas_usuario
        FOREIGN KEY (usuario_id)
        REFERENCES usuarios(id)
        ON DELETE CASCADE
);

-- Tabela dos blocos do cronograma
CREATE TABLE cronograma_blocos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cronograma_id INT NOT NULL,
    dia ENUM('seg','ter','qua','qui','sex','sab','dom') NOT NULL,
    inicio TIME NOT NULL,
    fim TIME NOT NULL,
    materia VARCHAR(255) NOT NULL,
    dificuldade ENUM('Fácil','Médio','Difícil') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_blocos_cronograma
        FOREIGN KEY (cronograma_id)
        REFERENCES cronogramas(id)
        ON DELETE CASCADE
);