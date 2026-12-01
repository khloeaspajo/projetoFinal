-- Cria o banco de dados da loja Beauty Store
CREATE DATABASE IF NOT EXISTS beauty_store
    DEFAULT CHARACTER SET utf8mb4
    DEFAULT COLLATE utf8mb4_unicode_ci;

USE beauty_store;

-- Remove tabelas antigas caso já existam (na ordem correta por causa das chaves estrangeiras)
DROP TABLE IF EXISTS carrinho;
DROP TABLE IF EXISTS produtos;
DROP TABLE IF EXISTS usuarios;

-- Tabela de usuários (comuns e administradores)
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    tipo VARCHAR(20) NOT NULL DEFAULT 'comum'
);

-- Tabela de produtos da loja
CREATE TABLE produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    descricao TEXT NOT NULL,
    preco DECIMAL(10, 2) NOT NULL,
    imagem VARCHAR(255) NOT NULL
);

-- Tabela de carrinho individual por usuário
CREATE TABLE carrinho (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    produto_id INT NOT NULL,
    quantidade INT NOT NULL DEFAULT 1,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE CASCADE
);

-- Contas iniciais de teste (senha para ambos: 123456)
INSERT INTO usuarios (nome, email, senha, tipo) VALUES
('Administradora', 'admin@beautystore.com', '$2y$10$h0ItyYdsZyX21DGcBZl8HeX3hvtVX8upm6RK/Qpr8YJUTkM2Zl6Ge', 'admin'),
('Maria Cliente', 'cliente@beautystore.com', '$2y$10$h0ItyYdsZyX21DGcBZl8HeX3hvtVX8upm6RK/Qpr8YJUTkM2Zl6Ge', 'comum');

-- Produtos iniciais da loja
INSERT INTO produtos (nome, descricao, preco, imagem) VALUES
('Batom Matte Rosé', 'Batom de acabamento matte confortável e cor rosé suave para o dia a dia.', 39.90, 'imagens/batom.png'),
('Base Líquida Soft Glow', 'Base líquida de cobertura média com toque leve e acabamento natural.', 64.90, 'imagens/base.png'),
('Paleta de Sombras Nude', 'Paleta com 9 tons neutros e rosados entre acabamentos opacos e cintilantes.', 79.90, 'imagens/paleta.png'),
('Máscara de Cílios Volume', 'Máscara preta que ajuda a alongar e dar volume aos cílios sem empelotar.', 45.00, 'imagens/mascara.png');
