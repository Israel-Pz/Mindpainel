-- Criação do banco de dados
CREATE DATABASE IF NOT EXISTS mindpanel_db;

-- Seleciona o banco de dados
USE mindpanel_db;

-- Tabela de usuários
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    nivel ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de consultas
CREATE TABLE IF NOT EXISTS consultas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo VARCHAR(50) NOT NULL,
    valor_consultado VARCHAR(255) NOT NULL,
    resultado TEXT NOT NULL,
    usuario_id INT NOT NULL,
    data_consulta TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Inserir um usuário administrador padrão
INSERT INTO users (nome, email, senha, nivel) VALUES ('Admin', 'admin@mindpanel.com', 'admin', 'admin');
