CREATE DATABASE IF NOT EXISTS academia
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE academia;

CREATE TABLE IF NOT EXISTS alunos (
    codigo INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    plano VARCHAR(50) NOT NULL,
    mensalidade DECIMAL(10, 2) NOT NULL,
    meses INT NOT NULL
);

INSERT INTO alunos (nome, plano, mensalidade, meses) VALUES
    ('Ana Paula', 'Musculação', 120.00, 12),
    ('Carlos Silva', 'Cross Training', 180.00, 6),
    ('Mariana Costa', 'Pilates', 220.00, 3);
