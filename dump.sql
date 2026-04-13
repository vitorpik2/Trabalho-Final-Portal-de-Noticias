-- Dump SQL para o Portal de Notícias Ambiental
-- Criar banco de dados
CREATE DATABASE IF NOT EXISTS portal_noticias;
USE portal_noticias;

-- Tabela de usuários
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL
);

-- Tabela de notícias com campo impacto para tema ambiental
CREATE TABLE noticias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    noticia TEXT NOT NULL,
    data DATETIME DEFAULT CURRENT_TIMESTAMP,
    autor INT NOT NULL,
    imagem VARCHAR(255),
    impacto VARCHAR(50) NOT NULL, -- Campo obrigatório para diferenciação: baixo, médio, alto
    FOREIGN KEY (autor) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- Inserir usuário admin para teste (senha: admin123)
INSERT INTO usuarios (nome, email, senha) VALUES ('Admin', 'admin@exemplo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Inserir notícias de exemplo
INSERT INTO noticias (titulo, noticia, autor, imagem, impacto) VALUES
('Desmatamento na Amazônia', 'Notícia sobre desmatamento...', 1, 'images/amazonia.jpg', 'alto'),
('Reciclagem em São Paulo', 'Campanha de reciclagem...', 1, NULL, 'baixo'),
('Poluição dos Rios', 'Impacto da poluição...', 1, 'images/rios.jpg', 'medio');