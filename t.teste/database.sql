-- =============================================
-- BANCO DE DADOS: locafacil
-- SISTEMA: LocaFácil - Aluguel de Carros
-- VERSÃO: 1.0
-- =============================================

-- Criar banco de dados
CREATE DATABASE IF NOT EXISTS locafacil 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE locafacil;


-- =============================================
-- TABELA: categorias
-- =============================================
CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(80) NOT NULL UNIQUE,
    slug VARCHAR(80) NOT NULL UNIQUE,
    descricao VARCHAR(300),
    ativa ENUM('sim', 'nao') DEFAULT 'sim' NOT NULL,
    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- TABELA: usuarios
-- =============================================
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(160) NOT NULL,
    email VARCHAR(320) NOT NULL UNIQUE,
    telefone VARCHAR(24) NOT NULL,
    senhaHash VARCHAR(255) NOT NULL,
    situacao ENUM('ativo', 'inativo') DEFAULT 'ativo' NOT NULL,
    token_recuperacao VARCHAR(255) NULL,
    token_expira DATETIME NULL,
    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_situacao (situacao)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- TABELA: veiculos
-- =============================================
CREATE TABLE IF NOT EXISTS veiculos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categoriaId INT NOT NULL,
    marca VARCHAR(80) NOT NULL,
    modelo VARCHAR(120) NOT NULL,
    placa VARCHAR(12) NOT NULL UNIQUE,
    ano INT NOT NULL,
    transmissao ENUM('automatico', 'manual') NOT NULL,
    combustivel ENUM('flex', 'gasolina', 'diesel', 'eletrico', 'hibrido') NOT NULL,
    passageiros INT NOT NULL,
    diaria DECIMAL(10, 2) NOT NULL,
    imagemUrl VARCHAR(500),
    descricao TEXT,
    status ENUM('disponivel', 'reservado', 'manutencao', 'inativo') DEFAULT 'disponivel' NOT NULL,
    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (categoriaId) REFERENCES categorias(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    INDEX idx_categoria (categoriaId),
    INDEX idx_status (status),
    INDEX idx_placa (placa)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- TABELA: reservas
-- =============================================
CREATE TABLE IF NOT EXISTS reservas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuarioId INT NOT NULL,
    veiculoId INT NOT NULL,
    data_inicio DATE NOT NULL,
    data_fim DATE NOT NULL,
    valor_total DECIMAL(10, 2) NOT NULL,
    status ENUM('pendente', 'confirmada', 'cancelada', 'finalizada') DEFAULT 'pendente' NOT NULL,
    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (usuarioId) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (veiculoId) REFERENCES veiculos(id) ON DELETE CASCADE,
    INDEX idx_usuario (usuarioId),
    INDEX idx_veiculo (veiculoId),
    INDEX idx_datas (data_inicio, data_fim),
    INDEX idx_status_reserva (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- TABELA: logs_atividades
-- =============================================
CREATE TABLE IF NOT EXISTS logs_atividades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuarioId INT NULL,
    acao VARCHAR(100) NOT NULL,
    detalhes TEXT,
    ip VARCHAR(45),
    user_agent VARCHAR(255),
    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuarioId) REFERENCES usuarios(id) ON DELETE SET NULL,
    INDEX idx_usuario_log (usuarioId),
    INDEX idx_acao (acao),
    INDEX idx_created (createdAt)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- DADOS INICIAIS
-- =============================================

-- Inserir Categorias
INSERT INTO categorias (nome, slug, descricao) VALUES 
('Sedan', 'sedan', 'Carros confortáveis e espaçosos ideais para viagens e uso diário.'),
('SUV', 'suv', 'Veículos utilitários esportivos com alto desempenho e espaço.'),
('Esportivo', 'esportivo', 'Carros de alta performance para momentos especiais.'),
('Pickup', 'pickup', 'Veículos robustos para trabalho e aventura.'),
('Hatch', 'hatch', 'Carros compactos, ágeis e econômicos para a cidade.')
ON DUPLICATE KEY UPDATE nome = VALUES(nome);

-- Inserir Veículos
INSERT INTO veiculos (categoriaId, marca, modelo, placa, ano, transmissao, combustivel, passageiros, diaria, descricao) VALUES 
(1, 'Honda', 'Civic', 'ABC-1234', 2025, 'automatico', 'flex', 5, 300.00, 'Precisão e conforto para trajetos urbanos e executivos.'),
(2, 'Jeep', 'Compass', 'DEF-5678', 2025, 'automatico', 'flex', 5, 400.00, 'Versatilidade sofisticada para descobrir novos caminhos.'),
(3, 'Porsche', '911', 'GHI-9012', 2025, 'automatico', 'gasolina', 2, 900.00, 'Um ícone de desempenho para ocasiões inesquecíveis.'),
(4, 'Toyota', 'Hilux', 'JKL-3456', 2025, 'automatico', 'diesel', 5, 900.00, 'Robustez refinada para trabalho, lazer e aventura.'),
(5, 'VW', 'Golf', 'MNO-7890', 2024, 'automatico', 'gasolina', 5, 250.00, 'Agilidade, design e prazer ao dirigir em equilíbrio.'),
(2, 'Mercedes-Benz', 'GLE', 'PQR-1234', 2025, 'automatico', 'hibrido', 5, 1200.00, 'Presença marcante, acabamento premium e tecnologia.')
ON DUPLICATE KEY UPDATE modelo = VALUES(modelo);



-- =============================================
-- USUÁRIO ADMIN (opcional - para testes)
-- Senha: Admin@123
-- =============================================
-- INSERT INTO usuarios (nome, email, telefone, senhaHash, situacao) 
-- VALUES ('Administrador', 'admin@locafacil.com', '(11) 99999-9999', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ativo');

-- =============================================
-- CONSULTAS ÚTEIS
-- =============================================

-- Ver todos os veículos disponíveis
-- SELECT v.*, c.nome as categoria 
-- FROM veiculos v 
-- JOIN categorias c ON v.categoriaId = c.id 
-- WHERE v.status = 'disponivel';

-- Ver reservas ativas
-- SELECT r.*, u.nome as usuario, v.modelo as veiculo 
-- FROM reservas r 
-- JOIN usuarios u ON r.usuarioId = u.id 
-- JOIN veiculos v ON r.veiculoId = v.id 
-- WHERE r.status IN ('pendente', 'confirmada') 
-- ORDER BY r.data_inicio;

-- Ver logs recentes
-- SELECT * FROM logs_atividades ORDER BY createdAt DESC LIMIT 20;

-- =============================================
-- FIM DO SCRIPT
-- =============================================