CREATE DATABASE IF NOT EXISTS db_catalogo
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE db_catalogo;

CREATE TABLE IF NOT EXISTS produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    categoria VARCHAR(255) NOT NULL,
    preco DECIMAL(10, 2) NOT NULL,
    data_cadastro DATE NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Ativo'
);

INSERT INTO produtos (nome, categoria, preco, data_cadastro, status) VALUES
('Teclado Mecânico RGB', 'Periféricos', 299.90, '2026-12-01', 'Ativo'),
('Mouse Sem Fio Ergonômico', 'Periféricos', 149.50, '2026-12-03', 'Ativo'),
('Monitor LED 24 Polegadas', 'Monitores', 899.00, '2026-12-05', 'Ativo'),
('Headset Gamer Surround', 'Áudio', 249.00, '2026-12-10', 'Inativo');
