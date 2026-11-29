-- Script para recriar o banco de dados cafeteria
-- Execute no phpMyAdmin ou MySQL Workbench

DROP DATABASE IF EXISTS cafeteria;
CREATE DATABASE cafeteria;
USE cafeteria;

CREATE TABLE clientes
( 
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    gmail VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    telefone VARCHAR(20) NOT NULL,
    cpf VARCHAR(14) NOT NULL UNIQUE,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    endereco VARCHAR(90) NOT NULL,
    foto_perfil VARCHAR(255) NULL DEFAULT NULL
); 

CREATE TABLE produtos (
id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
nome VARCHAR(191) NOT NULL,
marca VARCHAR(100) NOT NULL,
modelo VARCHAR(100) NOT NULL,
cor VARCHAR(50) NOT NULL,
capacidade VARCHAR(50) NOT NULL,
estoque BIGINT UNSIGNED NOT NULL DEFAULT 100000,
preco_normal DECIMAL(18,2) NOT NULL DEFAULT 0.00,
preco_promocional DECIMAL(18,2) DEFAULT NULL,
status_promocao TINYINT(1) NOT NULL DEFAULT 0,
imagem_url VARCHAR(255) NOT NULL,
descricao TEXT NOT NULL,
criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE pedidos (
id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
cliente_id INT NULL,
cliente_nome VARCHAR(200) NOT NULL,
telefone VARCHAR(50) NOT NULL,
endereco TEXT NOT NULL,
forma_pagamento ENUM('PIX','Cartão','Dinheiro','Online','PIX Manual') NOT NULL,
total_pedido DECIMAL(18,2) NOT NULL,
items TEXT NOT NULL,
data_pedido TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
status VARCHAR(50) NOT NULL DEFAULT 'pendente',
status_pagamento VARCHAR(30) NOT NULL DEFAULT 'na_entrega',
hyperswitch_payment_id VARCHAR(128) NULL,
codigo_rastreio VARCHAR(255) NULL,
UNIQUE KEY uq_pedidos_codigo_rastreio (codigo_rastreio),
KEY idx_pedidos_hyperswitch_payment (hyperswitch_payment_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE primecoffee_secrets (
    secret_name VARCHAR(80) PRIMARY KEY,
    secret_value VARCHAR(128) NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE pedido_refundos (
    refund_id VARCHAR(128) PRIMARY KEY,
    pedido_id INT UNSIGNED NOT NULL,
    payment_id VARCHAR(128) NOT NULL,
    amount BIGINT UNSIGNED NOT NULL,
    currency CHAR(3) NOT NULL,
    status VARCHAR(20) NOT NULL,
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_pedido_refundos_payment (payment_id),
    INDEX idx_pedido_refundos_pedido (pedido_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE ITEM_PEDIDO 
( 
    ID_ITEM_PEDIDO INT PRIMARY KEY AUTO_INCREMENT,
    SUBTOTAL DECIMAL(18,2) NOT NULL,
    DATA_PEDIDO DATETIME NOT NULL,
    QUANTIDADE BIGINT UNSIGNED NOT NULL,
    ID_PRODUTO INT NOT NULL,
    ID_PEDIDO INT NOT NULL
); 

CREATE TABLE FUNCIONARIOS 
( 
    ID_FUNCIONARIO INT PRIMARY KEY AUTO_INCREMENT,
    NOME_FUNCIONARIO VARCHAR(100) NOT NULL,
    TELEFONE_FUNCIONARIO VARCHAR(20) NOT NULL,
    GMAIL_FUNCIONARIO VARCHAR(100) NOT NULL,
    SENHA_FUNCIONARIO VARCHAR(255) NOT NULL,
    CPF_FUNCIONARIO VARCHAR(14) NOT NULL,
    data_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CARGO VARCHAR(50) NOT NULL,
    HEC VARCHAR(1000) NOT NULL,
    STATUS VARCHAR(20) NOT NULL DEFAULT 'aprovado'
); 

CREATE TABLE ENTREGA 
( 
    ID_ENTREGA INT PRIMARY KEY AUTO_INCREMENT,
    ID_PEDIDO INT NOT NULL,
    ID_FUNCIONARIO INT NOT NULL,
    STATUS VARCHAR(50) NOT NULL
);

CREATE TABLE relatorio_downloads (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NULL,
    tipo_relatorio VARCHAR(100) NOT NULL,
    data_download TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_relatorio_downloads_usuario (usuario_id),
    INDEX idx_relatorio_downloads_data (data_download)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE historico_relatorios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    tipo_relatorio VARCHAR(100) NOT NULL,
    periodo_inicio DATE NOT NULL,
    periodo_fim DATE NOT NULL,
    usuario_id INT UNSIGNED NULL,
    data_geracao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    json_data JSON NULL,
    html_content LONGTEXT NULL,
    INDEX idx_historico_relatorios_usuario (usuario_id),
    INDEX idx_historico_relatorios_data (data_geracao)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS mensagens_suporte (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    gmail VARCHAR(190) NOT NULL,
    assunto VARCHAR(200) NOT NULL,
    mensagem TEXT NOT NULL,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_mensagens_suporte_criado_em (criado_em)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS suporte_solicitacoes (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    gmail VARCHAR(190) NOT NULL,
    assunto VARCHAR(200) NOT NULL,
    mensagem TEXT NOT NULL,
    status ENUM('Pendente', 'Respondido') NOT NULL DEFAULT 'Pendente',
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_suporte_solicitacoes_status_data (status, criado_em)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS suporte_respostas (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    solicitacao_id BIGINT UNSIGNED NOT NULL,
    resposta TEXT NOT NULL,
    atendente_id INT NOT NULL,
    respondido_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_suporte_respostas_solicitacao (solicitacao_id),
    CONSTRAINT fk_suporte_respostas_solicitacao
        FOREIGN KEY (solicitacao_id) REFERENCES suporte_solicitacoes(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE FUNCIONARIOS MODIFY CARGO VARCHAR(50) NOT NULL;

INSERT IGNORE INTO suporte_solicitacoes (id, nome, gmail, assunto, mensagem, criado_em)
SELECT id, nome, gmail, assunto, mensagem, criado_em
FROM mensagens_suporte;


-- INSERT INTO FUNCIONARIOS
INSERT INTO FUNCIONARIOS 
(NOME_FUNCIONARIO, TELEFONE_FUNCIONARIO, EMAIL_FUNCIONARIO, SENHA_FUNCIONARIO, CPF_FUNCIONARIO, CARGO, HEC, STATUS)
VALUES
('Eduardo Fraga', '(48) 99999-1111', 'eduardo@gmail.com', '1', '123.456.789-00', 'gerente', '• Liderança de equipes • Gestão operacional de cafeteria • Controle financeiro • Treinamento de funcionários • Atendimento ao cliente • Resolução de conflitos • Organização de escalas • Supervisão de operações internas • Estratégias de vendas • Melhoria contínua do ambiente de trabalho', 'aprovado'),
('Ana Souza', '(48) 98888-2222', 'ana@primecoffee.com', '123456', '987.654.321-00', 'barista', '• Preparo de cafés especiais • Latte art • Operação de máquinas de espresso • Controle de qualidade • Moagem de grãos • Criação de bebidas personalizadas • Higiene alimentar • Relacionamento com clientes', 'pendente'),
('Pedro Lima', '(48) 97777-3333', 'pedro@primecoffee.com', '123456', '456.789.123-00', 'caixa', '• Abertura e fechamento de caixa • Conferência de pagamentos • Emissão de notas fiscais • Organização financeira • Suporte administrativo • Matemática básica • Atendimento rápido ao público', 'pendente'),
('Juliana Costa', '(48) 96666-4444', 'juliana@primecoffee.com', '123456', '741.852.963-00', 'atendente', '• Atendimento ao cliente • Recepção • Organização de pedidos • Resolução de dúvidas • Suporte operacional • Comunicação interpessoal • Agilidade • Trabalho em equipe', 'pendente'),
('Marcos Oliveira', '(48) 95555-5555', 'marcos@primecoffee.com', '123456', '159.357.258-00', 'estoque', '• Controle de estoque • Recebimento de mercadorias • Organização de armazenamento • Reposição de produtos • Conferência de validade • Inventário • Logística básica', 'pendente'),
('Fernanda Rocha', '(48) 94444-6666', 'fernanda@primecoffee.com', '123456', '321.654.987-11', 'barista', '• Cafés gourmet • Preparo de bebidas quentes e geladas • Atendimento personalizado • Técnicas de extração • Limpeza de equipamentos • Controle de qualidade', 'pendente'),
('Lucas Martins', '(48) 93333-7777', 'lucas@primecoffee.com', '123456', '789.123.456-22', 'atendente', '• Atendimento rápido • Suporte ao cliente • Organização do ambiente • Controle de filas • Trabalho sob pressão • Comunicação eficiente', 'pendente'),
('Patricia Gomes', '(48) 92222-8888', 'patricia@primecoffee.com', '123456', '258.147.369-33', 'caixa', '• Experiência financeira • Controle de pagamentos • Emissão de comprovantes • Atendimento ao público • Organização administrativa • Responsabilidade operacional', 'pendente'),
('Rafael Almeida', '(48) 91111-9999', 'rafael@primecoffee.com', '123456', '963.852.741-44', 'gerente', '• Gestão de equipes • Liderança estratégica • Supervisão operacional • Controle de estoque • Administração financeira • Treinamento de funcionários • Tomada de decisões rápidas', 'pendente'),
('Camila Ferreira', '(48) 90000-0001', 'camila@primecoffee.com', '123456', '147.258.369-55', 'barista', '• Preparo de bebidas especiais • Organização da estação de trabalho • Atendimento premium • Controle de qualidade • Técnicas de latte art', 'pendente'),
('Bruno Santos', '(48) 90000-0002', 'bruno@primecoffee.com', '123456', '753.951.456-66', 'estoque', '• Logística interna • Organização de estoque • Conferência de produtos • Controle de entrada e saída • Inventário', 'pendente'),
('Larissa Mendes', '(48) 90000-0003', 'larissa@primecoffee.com', '123456', '852.741.963-77', 'atendente', '• Relacionamento com clientes • Organização de pedidos • Suporte em cafeteria • Comunicação clara • Resolução de problemas • Agilidade operacional', 'pendente'),
('Gabriel Pereira', '(48) 90000-0004', 'gabriel@primecoffee.com', '123456', '951.357.852-88', 'caixa', '• Controle de pagamentos • Abertura e fechamento de caixa • Conferência financeira • Suporte administrativo • Atendimento ao público', 'pendente'),
('Beatriz Carvalho', '(48) 90000-0005', 'beatriz@primecoffee.com', '123456', '654.789.321-99', 'barista', '• Cafés gourmet • Preparo de bebidas artesanais • Atendimento diferenciado • Operação de equipamentos profissionais • Higiene alimentar', 'pendente'),
('Thiago Ribeiro', '(48) 90000-0006', 'thiago@primecoffee.com', '123456', '111.222.333-00', 'gerente', '• Planejamento operacional • Liderança de equipe • Controle financeiro • Treinamento de colaboradores • Supervisão geral • Melhoria de desempenho', 'pendente'),
('Amanda Lopes', '(48) 90000-0007', 'amanda@primecoffee.com', '123456', '222.333.444-11', 'atendente', '• Comunicação • Atendimento humanizado • Organização de ambiente • Suporte ao cliente • Resolução de conflitos • Trabalho em equipe', 'pendente'),
('Felipe Castro', '(48) 90000-0008', 'felipe@primecoffee.com', '123456', '333.444.555-22', 'estoque', '• Reposição de produtos • Controle de estoque • Organização logística • Conferência de mercadorias • Inventário • Armazenamento correto', 'pendente'),
('Vanessa Teixeira', '(48) 90000-0009', 'vanessa@primecoffee.com', '123456', '444.555.666-33', 'barista', '• Cappuccino • Preparo de cafés especiais • Técnicas de vaporização de leite • Atendimento premium • Controle de qualidade', 'pendente'),
('Eduardo Nunes', '(48) 90000-0010', 'eduardo@primecoffee.com', '123456', '555.666.777-44', 'caixa', '• Atendimento financeiro • Conferência de pagamentos • Suporte administrativo • Emissão de comprovantes • Organização operacional', 'pendente'),
('Mariana Araujo', '(48) 90000-0011', 'mariana@primecoffee.com', '123456', '666.777.888-55', 'atendente', '• Experiência em cafeterias • Atendimento ao cliente • Suporte operacional • Organização de pedidos • Boa comunicação • Agilidade', 'pendente');

INSERT INTO clientes (nome, gmail, senha, telefone, cpf, endereco) VALUES
('Edu Fraga', 'eduardo@gmail.com', '1', '(48) 98888-1001', '111.222.333-01', 'Rua das Flores, 120, Tubarão - SC'),
('Bruno Lima', 'bruno.lima@gmail.com', '$2y$10$M8o/0RiwcVCyf/J.j4xYMOKP2Pn//IZEofWw04VRSQ4vxxn7C9wgO', '(48) 98888-1002', '222.333.444-02', 'Av. Brasil, 450, Laguna - SC'),
('Carla Mendes', 'carla.mendes@gmail.com', '$2y$10$fU.IBV1PIG7gfKPSqXEJZORT9Ln4aECjIJ8FCde7GZNrV/IRCZuy2', '(48) 98888-1003', '333.444.555-03', 'Rua XV, 78, Criciúma - SC'),
('Daniel Rocha', 'daniel.rocha@gmail.com', '$2y$10$M6kgOJpALseWsIO29gleGenxeoOWakt7m8iIyw.RjciP2Y8pyGqdu', '(48) 98888-1004', '444.555.666-04', 'Alameda Central, 12, Florianópolis - SC'),
('Eduarda Costa', 'eduarda.costa@gmail.com', '$2y$10$UHd4Ad/7c3wPjljUUR11EOJQLV8Pe7MKAF5ahjuuPYk835pJAbOCW', '(48) 98888-1005', '555.666.777-05', 'Rua da Praia, 300, Palhoça - SC'),
('Felipe Nunes', 'felipe.nunes@gmail.com', '$2y$10$zy3IH/G.Y/Aws4l3rA44aeFiodDE.ug.K36YasuyR0rJ1YE/sRg/G', '(48) 98888-1006', '666.777.888-06', 'Av. Atlântica, 98, Torres - RS'),
('Giovanna Reis', 'giovanna.reis@gmail.com', '$2y$10$WD0fYpKyB3D8q3tkAs2DjObQtnoR7BY8CoCLgXRE379Ku5Ro4Eixa', '(48) 98888-1007', '777.888.999-07', 'Rua do Porto, 22, Porto Alegre - RS'),
('Henrique Araujo', 'henrique.araujo@gmail.com', '$2y$10$/HhMumOG3ErYUcBWq5eq5.YihPz4nflG9ui2iYsvIrAHUhXLQnAp.', '(48) 98888-1008', '888.999.000-08', 'Travessa da Feira, 51, Joinville - SC'),
('Isabela Torres', 'isabela.torres@gmail.com', '$2y$10$bgiOa3OC5wnRgQnteZigCeC/WiPuDXmBSiXidWhqgHR3nBsOwK6la', '(48) 98888-1009', '999.000.111-09', 'Rua do Sol, 305, Blumenau - SC'),
('João Pereira', 'joao.pereira@gmail.com', '$2y$10$kcFGHbtODN5WY/zC3kOLxuopeieM6AeEqMowCnOHKwjmKKuIKmYOa', '(48) 98888-1010', '101.202.303-10', 'Avenida da Montanha, 77, São Bento do Sul - SC');

INSERT INTO produtos (nome, marca, modelo, cor, capacidade, estoque, preco_normal, preco_promocional, status_promocao, imagem_url, descricao) VALUES
('Cafeteira Expresso Prime', 'Prime Coffee', 'EC-200', 'Preto', '1.5L', 8, 899.90, 749.90, 1, 'https://images.unsplash.com/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=900&q=80', 'Cafeteira profissional com pressão de 15 bar, reservatório de 1,5L e sistema de extração suave.'),
('Grinder Manual', 'Prime Coffee', 'GM-50', 'Cobre', '250g', 15, 299.90, 249.90, 1, 'https://images.unsplash.com/photo-1497636577773-f1231844b336?auto=format&fit=crop&w=900&q=80', 'Moedor de café com ajuste fino para moagem precisa e sabor intenso.'),
('Caneca Termo 500ml', 'Prime Coffee', 'CT-500', 'Branco', '500ml', 24, 79.90, 59.90, 1, 'https://images.unsplash.com/photo-1521017432531-fbd92d768814?auto=format&fit=crop&w=900&q=80', 'Caneca térmica com isolamento de temperatura para café, chá e bebidas geladas.'),
('Kit de Acessórios Barista', 'Prime Coffee', 'BK-100', 'Preto', 'Completo', 10, 199.90, 159.90, 1, 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=900&q=80', 'Kit com colher, tamper, filtro e acessórios essenciais para preparo premium.'),
('Máquina de Café Compacta', 'Prime Coffee', 'MC-350', 'Cinza', '750ml', 6, 649.90, 599.90, 1, 'https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&w=900&q=80', 'Modelo compacto para cozinha e bancada com alta performance e estética moderna.'),
('Cappuccino Premium', 'Prime Coffee', 'CP-240', 'Marrom', '240ml', 40, 24.90, 19.90, 1, 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=900&q=80', 'Bebida artesanal com espresso, leite vaporizado e espuma cremosa.'),
('Latte Gelado', 'Prime Coffee', 'LG-400', 'Bege', '400ml', 35, 26.90, 22.90, 1, 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=900&q=80', 'Latte com leite cremoso, gelo e aroma equilibrado para os dias quentes.'),
('Cold Brew', 'Prime Coffee', 'CB-300', 'Preto', '300ml', 30, 22.90, 18.90, 1, 'https://images.unsplash.com/photo-1470337458703-46ad1756a187?auto=format&fit=crop&w=900&q=80', 'Bebida intensa e suave, preparada em baixa temperatura por mais de 12 horas.'),
('Croissant de Queijo', 'Prime Coffee', 'CQ-80', 'Dourado', '80g', 28, 14.90, 12.90, 1, 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=900&q=80', 'Croissant folhado com queijo derretido e textura crocante.'),
('Pão de Banana', 'Prime Coffee', 'PB-120', 'Castanho', '120g', 22, 16.90, 14.90, 1, 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=900&q=80', 'Pão caseiro com banana, massa macia e sabor doce equilibrado.'),
('Torta de Chocolate', 'Prime Coffee', 'TC-200', 'Marrom', '200g', 18, 18.90, 16.90, 1, 'https://images.unsplash.com/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=900&q=80', 'Torta cremosa de chocolate com cobertura suave e sabor intenso.'),
('Chá de Hibisco', 'Prime Coffee', 'CH-250', 'Roxo', '250ml', 32, 13.90, 11.90, 1, 'https://images.unsplash.com/photo-1515823064-d6e0c04616a7?auto=format&fit=crop&w=900&q=80', 'Infusão cítrica e refrescante com notas florais e aroma delicado.');

-- INSERT INTO PEDIDOS
INSERT INTO pedidos (cliente_nome, telefone, endereco, forma_pagamento, total_pedido, items, data_pedido, status) VALUES
('Ana Souza', '(48) 98888-1001', 'Rua das Flores, 120, Tubarão - SC', 'Cartão', 52.70, '2x Cappuccino Premium; 1x Croissant de Queijo', '2026-08-01 09:15:00', 'entregue'),
('Bruno Lima', '(48) 98888-1002', 'Av. Brasil, 450, Laguna - SC', 'PIX', 759.80, '1x Máquina de Café Compacta; 1x Kit de Acessórios Barista', '2026-08-02 10:40:00', 'em_preparo'),
('Carla Mendes', '(48) 98888-1003', 'Rua XV, 78, Criciúma - SC', 'Dinheiro', 45.70, '1x Cold Brew; 1x Pão de Banana; 1x Chá de Hibisco', '2026-08-04 14:55:00', 'em_entrega'),
('Eduarda Costa', '(48) 98888-1005', 'Rua da Praia, 300, Palhoça - SC', 'Cartão', 62.70, '2x Latte Gelado; 1x Torta de Chocolate', '2026-08-05 08:25:00', 'pendente'),
('Giovanna Reis', '(48) 98888-1007', 'Rua do Porto, 22, Porto Alegre - RS', 'PIX', 1059.70, '1x Cafeteira Expresso Prime; 1x Grinder Manual; 1x Caneca Termo 500ml', '2026-08-08 18:10:00', 'entregue'),
('Isabela Torres', '(48) 98888-1009', 'Rua do Sol, 305, Blumenau - SC', 'Cartão', 74.10, '2x Cold Brew; 1x Pão de Banana; 1x Torta de Chocolate', '2026-08-10 13:05:00', 'em_preparo');

INSERT INTO ITEM_PEDIDO (SUBTOTAL, DATA_PEDIDO, QUANTIDADE, ID_PRODUTO, ID_PEDIDO) VALUES
(39.80, '2026-08-01 09:15:00', 2, 6, 1),
(12.90, '2026-08-01 09:15:00', 1, 9, 1),
(599.90, '2026-08-02 10:40:00', 1, 5, 2),
(159.90, '2026-08-02 10:40:00', 1, 4, 2),
(18.90, '2026-08-04 14:55:00', 1, 8, 3),
(14.90, '2026-08-04 14:55:00', 1, 10, 3),
(11.90, '2026-08-04 14:55:00', 1, 12, 3),
(45.80, '2026-08-05 08:25:00', 2, 7, 4),
(16.90, '2026-08-05 08:25:00', 1, 11, 4),
(749.90, '2026-08-08 18:10:00', 1, 1, 5),
(249.90, '2026-08-08 18:10:00', 1, 2, 5),
(59.90, '2026-08-08 18:10:00', 1, 3, 5),
(37.80, '2026-08-10 13:05:00', 2, 8, 6),
(14.90, '2026-08-10 13:05:00', 1, 10, 6),
(16.90, '2026-08-10 13:05:00', 1, 11, 6);
