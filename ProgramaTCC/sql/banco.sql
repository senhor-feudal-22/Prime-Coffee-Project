-- Script para recriar o banco de dados cafeteria.
-- Este arquivo apaga o banco existente; exporte os dados antes de executá-lo.
-- Execute no phpMyAdmin ou MySQL Workbench.

DROP DATABASE IF EXISTS cafeteria;
CREATE DATABASE cafeteria
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;
USE cafeteria;

-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 01/12/2026 às 01:54
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `cafeteria`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `categorias`
--

CREATE TABLE `categorias` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(100) NOT NULL,
  `ordem` int(11) NOT NULL DEFAULT 0,
  `formato_exibicao` enum('grid_3','grid_4','lista_horizontal','destaque') NOT NULL DEFAULT 'grid_3',
  `ativo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `categorias`
--

INSERT INTO `categorias` (`id`, `nome`, `ordem`, `formato_exibicao`, `ativo`) VALUES
(1, 'Produtos Fictício', 4, 'grid_3', 1),
(2, 'Cafés', 1, 'grid_3', 1),
(3, 'Salgadinhos', 3, 'grid_3', 1),
(4, 'Bebidas', 2, 'grid_3', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `clientes`
--

CREATE TABLE `clientes` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `gmail` varchar(100) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `telefone` varchar(20) NOT NULL,
  `cpf` varchar(14) NOT NULL,
  `data_cadastro` timestamp NOT NULL DEFAULT current_timestamp(),
  `endereco` varchar(90) NOT NULL,
  `foto_perfil` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `clientes`
--

INSERT INTO `clientes` (`id`, `nome`, `gmail`, `senha`, `telefone`, `cpf`, `data_cadastro`, `endereco`, `foto_perfil`) VALUES
(1, 'Edu Fraga', 'eduardo@gmail.com', '1', '(48) 98888-1001', '111.222.333-01', '2026-11-30 16:38:41', 'Rua das Flores, 120, Tubarão - SC', NULL),
(2, 'Ana Lia', 'analia@gmail.com', '$2y$10$M8o/0RiwcVCyf/J.j4xYMOKP2Pn//IZEofWw04VRSQ4vxxn7C9wgO', '(48) 98888-1002', '222.333.444-02', '2026-11-30 16:38:41', 'Av. Brasil, 450, Laguna - SC', NULL),
(3, 'Dener Mendes', 'dener.mendes@gmail.com', '$2y$10$fU.IBV1PIG7gfKPSqXEJZORT9Ln4aECjIJ8FCde7GZNrV/IRCZuy2', '(48) 98888-1003', '333.444.555-03', '2026-11-30 16:38:41', 'Rua XV, 78, Criciúma - SC', NULL),
(4, 'Daniel Rocha', 'daniel.rocha@gmail.com', '$2y$10$M6kgOJpALseWsIO29gleGenxeoOWakt7m8iIyw.RjciP2Y8pyGqdu', '(48) 98888-1004', '444.555.666-04', '2026-11-30 16:38:41', 'Alameda Central, 12, Florianópolis - SC', NULL),
(5, 'Eduarda Costa', 'eduarda.costa@gmail.com', '$2y$10$UHd4Ad/7c3wPjljUUR11EOJQLV8Pe7MKAF5ahjuuPYk835pJAbOCW', '(48) 98888-1005', '555.666.777-05', '2026-11-30 16:38:41', 'Rua da Praia, 300, Palhoça - SC', NULL),
(6, 'Felipe Nunes', 'felipe.nunes@gmail.com', '$2y$10$zy3IH/G.Y/Aws4l3rA44aeFiodDE.ug.K36YasuyR0rJ1YE/sRg/G', '(48) 98888-1006', '666.777.888-06', '2026-11-30 16:38:41', 'Av. Atlântica, 98, Torres - RS', NULL),
(7, 'Giovanna Reis', 'giovanna.reis@gmail.com', '$2y$10$WD0fYpKyB3D8q3tkAs2DjObQtnoR7BY8CoCLgXRE379Ku5Ro4Eixa', '(48) 98888-1007', '777.888.999-07', '2026-11-30 16:38:41', 'Rua do Porto, 22, Porto Alegre - RS', NULL),
(8, 'Henrique Araujo', 'henrique.araujo@gmail.com', '$2y$10$/HhMumOG3ErYUcBWq5eq5.YihPz4nflG9ui2iYsvIrAHUhXLQnAp.', '(48) 98888-1008', '888.999.000-08', '2026-11-30 16:38:41', 'Travessa da Feira, 51, Joinville - SC', NULL),
(9, 'Isabela Torres', 'isabela.torres@gmail.com', '$2y$10$bgiOa3OC5wnRgQnteZigCeC/WiPuDXmBSiXidWhqgHR3nBsOwK6la', '(48) 98888-1009', '999.000.111-09', '2026-11-30 16:38:41', 'Rua do Sol, 305, Blumenau - SC', NULL),
(10, 'João Pereira', 'joao.pereira@gmail.com', '$2y$10$kcFGHbtODN5WY/zC3kOLxuopeieM6AeEqMowCnOHKwjmKKuIKmYOa', '(48) 98888-1010', '101.202.303-10', '2026-11-30 16:38:41', 'Avenida da Montanha, 77, São Bento do Sul - SC', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `entrega`
--

CREATE TABLE `entrega` (
  `ID_ENTREGA` int(11) NOT NULL,
  `ID_PEDIDO` int(11) NOT NULL,
  `ID_FUNCIONARIO` int(11) NOT NULL,
  `STATUS` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `funcionarios`
--

CREATE TABLE `funcionarios` (
  `ID_FUNCIONARIO` int(11) NOT NULL,
  `NOME_FUNCIONARIO` varchar(100) NOT NULL,
  `TELEFONE_FUNCIONARIO` varchar(20) NOT NULL,
  `GMAIL_FUNCIONARIO` varchar(100) NOT NULL,
  `SENHA_FUNCIONARIO` varchar(255) NOT NULL,
  `CPF_FUNCIONARIO` varchar(14) NOT NULL,
  `data_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `CARGO` varchar(50) NOT NULL,
  `HEC` varchar(1000) NOT NULL,
  `STATUS` varchar(20) NOT NULL DEFAULT 'aprovado'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `funcionarios`
--

INSERT INTO `funcionarios` (`ID_FUNCIONARIO`, `NOME_FUNCIONARIO`, `TELEFONE_FUNCIONARIO`, `GMAIL_FUNCIONARIO`, `SENHA_FUNCIONARIO`, `CPF_FUNCIONARIO`, `data_registro`, `CARGO`, `HEC`, `STATUS`) VALUES
(1, 'Eduardo Fraga', '(48) 99999-1111', 'eduardo@gmail.com', '1', '123.456.789-00', '2026-11-30 16:38:41', 'gerente', '• Liderança de equipes • Gestão operacional de cafeteria • Controle financeiro • Treinamento de funcionários • Atendimento ao cliente • Resolução de conflitos • Organização de escalas • Supervisão de operações internas • Estratégias de vendas • Melhoria contínua do ambiente de trabalho', 'aprovado'),
(2, 'Ana Lia', '(48) 98888-2222', 'analia@gmail.com', '123456', '987.654.321-00', '2026-11-30 16:38:41', 'barista', '• Preparo de cafés especiais • Latte art • Operação de máquinas de espresso • Controle de qualidade • Moagem de grãos • Criação de bebidas personalizadas • Higiene alimentar • Relacionamento com clientes', 'pendente'),
(3, 'denner Lima', '(48) 97777-3333', 'denner@gmail.com', '123456', '456.789.123-00', '2026-11-30 16:38:41', 'caixa', '• Abertura e fechamento de caixa • Conferência de pagamentos • Emissão de notas fiscais • Organização financeira • Suporte administrativo • Matemática básica • Atendimento rápido ao público', 'pendente'),
(4, 'Ismael Costa', '(48) 96666-4444', 'Ismael@gmail.com', '123456', '741.852.963-00', '2026-11-30 16:38:41', 'atendente', '• Atendimento ao cliente • Recepção • Organização de pedidos • Resolução de dúvidas • Suporte operacional • Comunicação interpessoal • Agilidade • Trabalho em equipe', 'pendente'),
(5, 'Marcos Oliveira', '(48) 95555-5555', 'marcos@gmail.com', '123456', '159.357.258-00', '2026-11-30 16:38:41', 'estoque', '• Controle de estoque • Recebimento de mercadorias • Organização de armazenamento • Reposição de produtos • Conferência de validade • Inventário • Logística básica', 'pendente'),
(6, 'Fernanda Rocha', '(48) 94444-6666', 'fernanda@gmail.com', '123456', '321.654.987-11', '2026-11-30 16:38:41', 'barista', '• Cafés gourmet • Preparo de bebidas quentes e geladas • Atendimento personalizado • Técnicas de extração • Limpeza de equipamentos • Controle de qualidade', 'pendente'),
(7, 'Lucas Martins', '(48) 93333-7777', 'lucas@gmail.com', '123456', '789.123.456-22', '2026-11-30 16:38:41', 'atendente', '• Atendimento rápido • Suporte ao cliente • Organização do ambiente • Controle de filas • Trabalho sob pressão • Comunicação eficiente', 'pendente'),
(8, 'Patricia Gomes', '(48) 92222-8888', 'patricia@gmail.com', '123456', '258.147.369-33', '2026-11-30 16:38:41', 'caixa', '• Experiência financeira • Controle de pagamentos • Emissão de comprovantes • Atendimento ao público • Organização administrativa • Responsabilidade operacional', 'pendente'),
(9, 'Rafael Almeida', '(48) 91111-9999', 'rafael@gmail.com', '123456', '963.852.741-44', '2026-11-30 16:38:41', 'gerente', '• Gestão de equipes • Liderança estratégica • Supervisão operacional • Controle de estoque • Administração financeira • Treinamento de funcionários • Tomada de decisões rápidas', 'pendente'),
(10, 'Camila Ferreira', '(48) 90000-0001', 'camila@gmail.com', '123456', '147.258.369-55', '2026-11-30 16:38:41', 'barista', '• Preparo de bebidas especiais • Organização da estação de trabalho • Atendimento premium • Controle de qualidade • Técnicas de latte art', 'pendente'),
(11, 'Bruno Santos', '(48) 90000-0002', 'bruno@gmail.com', '123456', '753.951.456-66', '2026-11-30 16:38:41', 'estoque', '• Logística interna • Organização de estoque • Conferência de produtos • Controle de entrada e saída • Inventário', 'pendente'),
(12, 'Larissa Mendes', '(48) 90000-0003', 'larissa@gmail.com', '123456', '852.741.963-77', '2026-11-30 16:38:41', 'atendente', '• Relacionamento com clientes • Organização de pedidos • Suporte em cafeteria • Comunicação clara • Resolução de problemas • Agilidade operacional', 'pendente'),
(13, 'Gabriel Pereira', '(48) 90000-0004', 'gabriel@gmail.com', '123456', '951.357.852-88', '2026-11-30 16:38:41', 'caixa', '• Controle de pagamentos • Abertura e fechamento de caixa • Conferência financeira • Suporte administrativo • Atendimento ao público', 'pendente'),
(14, 'Beatriz Carvalho', '(48) 90000-0005', 'beatriz@gmail.com', '123456', '654.789.321-99', '2026-11-30 16:38:41', 'barista', '• Cafés gourmet • Preparo de bebidas artesanais • Atendimento diferenciado • Operação de equipamentos profissionais • Higiene alimentar', 'pendente'),
(15, 'Thiago Ribeiro', '(48) 90000-0006', 'thiago@gmail.com', '123456', '111.222.333-00', '2026-11-30 16:38:41', 'gerente', '• Planejamento operacional • Liderança de equipe • Controle financeiro • Treinamento de colaboradores • Supervisão geral • Melhoria de desempenho', 'pendente'),
(16, 'Amanda Lopes', '(48) 90000-0007', 'amanda@gmail.com', '123456', '222.333.444-11', '2026-11-30 16:38:41', 'atendente', '• Comunicação • Atendimento humanizado • Organização de ambiente • Suporte ao cliente • Resolução de conflitos • Trabalho em equipe', 'pendente'),
(17, 'Felipe Castro', '(48) 90000-0008', 'felipe@gmail.com', '123456', '333.444.555-22', '2026-11-30 16:38:41', 'estoque', '• Reposição de produtos • Controle de estoque • Organização logística • Conferência de mercadorias • Inventário • Armazenamento correto', 'pendente'),
(18, 'Vanessa Teixeira', '(48) 90000-0009', 'vanessa@gmail.com', '123456', '444.555.666-33', '2026-11-30 16:38:41', 'barista', '• Cappuccino • Preparo de cafés especiais • Técnicas de vaporização de leite • Atendimento premium • Controle de qualidade', 'pendente'),
(19, 'Eduardo Nunes', '(48) 90000-0010', 'eduardo@gmail.com', '123456', '555.666.777-44', '2026-11-30 16:38:41', 'caixa', '• Atendimento financeiro • Conferência de pagamentos • Suporte administrativo • Emissão de comprovantes • Organização operacional', 'pendente'),
(20, 'Mariana Araujo', '(48) 90000-0011', 'mariana@gmail.com', '123456', '666.777.888-55', '2026-11-30 16:38:41', 'atendente', '• Experiência em cafeterias • Atendimento ao cliente • Suporte operacional • Organização de pedidos • Boa comunicação • Agilidade', 'pendente');

-- --------------------------------------------------------

--
-- Estrutura para tabela `historico_relatorios`
--

CREATE TABLE `historico_relatorios` (
  `id` int(10) UNSIGNED NOT NULL,
  `titulo` varchar(200) NOT NULL,
  `tipo_relatorio` varchar(100) NOT NULL,
  `periodo_inicio` date NOT NULL,
  `periodo_fim` date NOT NULL,
  `usuario_id` int(10) UNSIGNED DEFAULT NULL,
  `nome_usuario` varchar(150) DEFAULT NULL,
  `data_geracao` timestamp NOT NULL DEFAULT current_timestamp(),
  `json_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`json_data`)),
  `html_content` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `historico_relatorios`
--

INSERT INTO `historico_relatorios` (`id`, `titulo`, `tipo_relatorio`, `periodo_inicio`, `periodo_fim`, `usuario_id`, `nome_usuario`, `data_geracao`, `json_data`, `html_content`) VALUES
(1, 'Relatório financeiro - 2026-11-01 até 2026-11-30', 'financeiro', '2026-11-01', '2026-11-30', 1, NULL, '2026-11-30 16:41:56', '{\"tipo_relatorio\":\"financeiro\",\"periodo\":{\"inicio\":\"2026-11-01\",\"fim\":\"2026-11-30\"},\"dados\":{\"metrics\":{\"pedidos\":\"0\",\"faturamento\":\"0.00\",\"ticket_medio\":\"0.000000\",\"entregues\":\"0\",\"cancelados\":\"0\"},\"stock\":{\"produtos\":\"12\",\"unidades\":\"268\",\"esgotados\":\"0\",\"estoque_baixo\":\"0\"},\"history\":[],\"products\":[],\"statusData\":[],\"range\":{\"start\":\"2026-11-01\",\"end\":\"2026-11-30\"}}}', '\r\n        <div style=\"font-family: Arial, sans-serif; color: #3a230d; background: #f7efe7; padding: 24px; border-radius: 20px;\">\r\n            <div style=\"background: linear-gradient(135deg, #3a230d 0%, #5d3512 100%); color: #fff; padding: 28px 30px; border-radius: 18px; margin-bottom: 18px;\">\r\n               <div style=\"font-size: 26px; font-weight: 700; letter-spacing: 0.04em;\">Prime Coffee</div>\r\n               <div style=\"font-size: 12px; opacity: 0.8; margin-top: 8px;\">Financeiro · período: 2026-11-01 até 2026-11-30</div>\r\n            </div>\r\n\r\n            <div style=\"display:flex; gap:12px; flex-wrap:wrap; margin-bottom:18px;\">\r\n               <div style=\"flex:1; min-width:180px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:16px;\">\r\n                   <small style=\"display:block; color:#7c624f; text-transform:uppercase; font-size:11px; font-weight:700; margin-bottom:8px;\">Faturamento</small>\r\n                   <strong style=\"font-size:22px; color:#2d1b0d;\">R$ 0,00</strong>\r\n               </div>\r\n               <div style=\"flex:1; min-width:180px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:16px;\">\r\n                   <small style=\"display:block; color:#7c624f; text-transform:uppercase; font-size:11px; font-weight:700; margin-bottom:8px;\">Pedidos</small>\r\n                   <strong style=\"font-size:22px; color:#2d1b0d;\">0</strong>\r\n               </div>\r\n               <div style=\"flex:1; min-width:180px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:16px;\">\r\n                   <small style=\"display:block; color:#7c624f; text-transform:uppercase; font-size:11px; font-weight:700; margin-bottom:8px;\">Ticket Médio</small>\r\n                   <strong style=\"font-size:22px; color:#2d1b0d;\">R$ 0,00</strong>\r\n               </div>\r\n               <div style=\"flex:1; min-width:180px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:16px;\">\r\n                   <small style=\"display:block; color:#7c624f; text-transform:uppercase; font-size:11px; font-weight:700; margin-bottom:8px;\">Entregues</small>\r\n                   <strong style=\"font-size:22px; color:#2d1b0d;\">0</strong>\r\n               </div>\r\n            </div>\r\n\r\n            <div style=\"display:flex; gap:18px; margin-bottom:18px; flex-wrap:wrap;\">\r\n               <div style=\"flex:1; min-width:260px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:18px;\">\r\n                   <div style=\"font-size:12px; font-weight:700; color:#7c624f; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:14px;\">Indicadores de Estoque</div>\r\n                   <p style=\"margin:0 0 8px;\">Produtos cadastrados: <strong>12</strong></p>\r\n                   <p style=\"margin:0 0 8px;\">Unidades disponíveis: <strong>268</strong></p>\r\n                   <p style=\"margin:0 0 8px;\">Estoque baixo: <strong>0</strong></p>\r\n                   <p style=\"margin:0 0 8px;\">Esgotados: <strong>0</strong></p>\r\n                   <p style=\"margin:0;\">Cancelados no período: <strong>0</strong></p>\r\n               </div>\r\n               <div style=\"flex:1; min-width:260px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:18px;\">\r\n                   <div style=\"font-size:12px; font-weight:700; color:#7c624f; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:14px;\">Status dos pedidos</div>\r\n                   <div style=\"display:flex; justify-content:center;\"><svg width=\"360\" height=\"220\" viewBox=\"0 0 360 220\" xmlns=\"http://www.w3.org/2000/svg\" role=\"img\" aria-label=\"Gráfico em pizza sem dados\">\r\n               <circle cx=\"120\" cy=\"110\" r=\"76\" fill=\"#f7f2ed\" stroke=\"#d9c8b7\" stroke-width=\"1\"/>\r\n               <text x=\"120\" y=\"112\" text-anchor=\"middle\" font-size=\"14\" font-family=\"Arial, sans-serif\" fill=\"#6d4a2c\">Sem dados</text>\r\n            </svg></div>\r\n               </div>\r\n            </div>\r\n\r\n            <div style=\"background:#fff; border:1px solid #e8dece; border-radius:12px; padding:18px; margin-bottom:18px;\">\r\n                   <div style=\"font-size:12px; font-weight:700; color:#7c624f; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:14px;\">Produtos entregues por item</div>\r\n               <table style=\"width:100%; border-collapse:collapse; font-size:12px;\">\r\n                   <thead>\r\n                       <tr>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Produto</th>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Unidades entregues</th>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Faturamento líquido</th>\r\n                       </tr>\r\n                   </thead>                   <tbody><tr><td colspan=\"3\" class=\"text-muted\">Nenhum registro encontrado.</td></tr></tbody>\r\n               </table>\r\n            </div>\r\n\r\n            <div style=\"background:#fff; border:1px solid #e8dece; border-radius:12px; padding:18px; margin-bottom:18px;\">\r\n               <div style=\"font-size:12px; font-weight:700; color:#7c624f; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:14px;\">Histórico de vendas</div>\r\n               <table style=\"width:100%; border-collapse:collapse; font-size:12px;\">\r\n                   <thead>\r\n                       <tr>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Data</th>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Pedidos</th>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Faturamento</th>\r\n                       </tr>\r\n                   </thead>\r\n                   <tbody><tr><td colspan=\"3\" class=\"text-muted\">Nenhum registro encontrado para este período.</td></tr></tbody>\r\n               </table>\r\n            </div>\r\n\r\n            <div style=\"margin-top:16px; font-size:11px; color:#7c624f; text-align:right;\">Gerado em 30/11/2026 17:41:56</div>\r\n        </div>'),
(2, 'Relatório financeiro - 2026-11-01 até 2026-11-30', 'financeiro', '2026-11-01', '2026-11-30', 1, NULL, '2026-11-30 16:41:56', '{\"tipo_relatorio\":\"financeiro\",\"periodo\":{\"inicio\":\"2026-11-01\",\"fim\":\"2026-11-30\"},\"dados\":{\"metrics\":{\"pedidos\":\"0\",\"faturamento\":\"0.00\",\"ticket_medio\":\"0.000000\",\"entregues\":\"0\",\"cancelados\":\"0\"},\"stock\":{\"produtos\":\"12\",\"unidades\":\"268\",\"esgotados\":\"0\",\"estoque_baixo\":\"0\"},\"history\":[],\"products\":[],\"statusData\":[],\"range\":{\"start\":\"2026-11-01\",\"end\":\"2026-11-30\"}}}', '\r\n        <div style=\"font-family: Arial, sans-serif; color: #3a230d; background: #f7efe7; padding: 24px; border-radius: 20px;\">\r\n            <div style=\"background: linear-gradient(135deg, #3a230d 0%, #5d3512 100%); color: #fff; padding: 28px 30px; border-radius: 18px; margin-bottom: 18px;\">\r\n               <div style=\"font-size: 26px; font-weight: 700; letter-spacing: 0.04em;\">Prime Coffee</div>\r\n               <div style=\"font-size: 12px; opacity: 0.8; margin-top: 8px;\">Financeiro · período: 2026-11-01 até 2026-11-30</div>\r\n            </div>\r\n\r\n            <div style=\"display:flex; gap:12px; flex-wrap:wrap; margin-bottom:18px;\">\r\n               <div style=\"flex:1; min-width:180px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:16px;\">\r\n                   <small style=\"display:block; color:#7c624f; text-transform:uppercase; font-size:11px; font-weight:700; margin-bottom:8px;\">Faturamento</small>\r\n                   <strong style=\"font-size:22px; color:#2d1b0d;\">R$ 0,00</strong>\r\n               </div>\r\n               <div style=\"flex:1; min-width:180px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:16px;\">\r\n                   <small style=\"display:block; color:#7c624f; text-transform:uppercase; font-size:11px; font-weight:700; margin-bottom:8px;\">Pedidos</small>\r\n                   <strong style=\"font-size:22px; color:#2d1b0d;\">0</strong>\r\n               </div>\r\n               <div style=\"flex:1; min-width:180px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:16px;\">\r\n                   <small style=\"display:block; color:#7c624f; text-transform:uppercase; font-size:11px; font-weight:700; margin-bottom:8px;\">Ticket Médio</small>\r\n                   <strong style=\"font-size:22px; color:#2d1b0d;\">R$ 0,00</strong>\r\n               </div>\r\n               <div style=\"flex:1; min-width:180px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:16px;\">\r\n                   <small style=\"display:block; color:#7c624f; text-transform:uppercase; font-size:11px; font-weight:700; margin-bottom:8px;\">Entregues</small>\r\n                   <strong style=\"font-size:22px; color:#2d1b0d;\">0</strong>\r\n               </div>\r\n            </div>\r\n\r\n            <div style=\"display:flex; gap:18px; margin-bottom:18px; flex-wrap:wrap;\">\r\n               <div style=\"flex:1; min-width:260px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:18px;\">\r\n                   <div style=\"font-size:12px; font-weight:700; color:#7c624f; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:14px;\">Indicadores de Estoque</div>\r\n                   <p style=\"margin:0 0 8px;\">Produtos cadastrados: <strong>12</strong></p>\r\n                   <p style=\"margin:0 0 8px;\">Unidades disponíveis: <strong>268</strong></p>\r\n                   <p style=\"margin:0 0 8px;\">Estoque baixo: <strong>0</strong></p>\r\n                   <p style=\"margin:0 0 8px;\">Esgotados: <strong>0</strong></p>\r\n                   <p style=\"margin:0;\">Cancelados no período: <strong>0</strong></p>\r\n               </div>\r\n               <div style=\"flex:1; min-width:260px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:18px;\">\r\n                   <div style=\"font-size:12px; font-weight:700; color:#7c624f; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:14px;\">Status dos pedidos</div>\r\n                   <div style=\"display:flex; justify-content:center;\"><svg width=\"360\" height=\"220\" viewBox=\"0 0 360 220\" xmlns=\"http://www.w3.org/2000/svg\" role=\"img\" aria-label=\"Gráfico em pizza sem dados\">\r\n               <circle cx=\"120\" cy=\"110\" r=\"76\" fill=\"#f7f2ed\" stroke=\"#d9c8b7\" stroke-width=\"1\"/>\r\n               <text x=\"120\" y=\"112\" text-anchor=\"middle\" font-size=\"14\" font-family=\"Arial, sans-serif\" fill=\"#6d4a2c\">Sem dados</text>\r\n            </svg></div>\r\n               </div>\r\n            </div>\r\n\r\n            <div style=\"background:#fff; border:1px solid #e8dece; border-radius:12px; padding:18px; margin-bottom:18px;\">\r\n                   <div style=\"font-size:12px; font-weight:700; color:#7c624f; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:14px;\">Produtos entregues por item</div>\r\n               <table style=\"width:100%; border-collapse:collapse; font-size:12px;\">\r\n                   <thead>\r\n                       <tr>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Produto</th>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Unidades entregues</th>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Faturamento líquido</th>\r\n                       </tr>\r\n                   </thead>                   <tbody><tr><td colspan=\"3\" class=\"text-muted\">Nenhum registro encontrado.</td></tr></tbody>\r\n               </table>\r\n            </div>\r\n\r\n            <div style=\"background:#fff; border:1px solid #e8dece; border-radius:12px; padding:18px; margin-bottom:18px;\">\r\n               <div style=\"font-size:12px; font-weight:700; color:#7c624f; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:14px;\">Histórico de vendas</div>\r\n               <table style=\"width:100%; border-collapse:collapse; font-size:12px;\">\r\n                   <thead>\r\n                       <tr>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Data</th>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Pedidos</th>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Faturamento</th>\r\n                       </tr>\r\n                   </thead>\r\n                   <tbody><tr><td colspan=\"3\" class=\"text-muted\">Nenhum registro encontrado para este período.</td></tr></tbody>\r\n               </table>\r\n            </div>\r\n\r\n            <div style=\"margin-top:16px; font-size:11px; color:#7c624f; text-align:right;\">Gerado em 30/11/2026 17:41:56</div>\r\n        </div>'),
(3, 'Relatório financeiro - 2026-11-01 até 2026-11-30', 'financeiro', '2026-11-01', '2026-11-30', 1, 'Eduardo Fraga', '2026-11-30 17:10:54', '{\"tipo_relatorio\":\"financeiro\",\"periodo\":{\"inicio\":\"2026-11-01\",\"fim\":\"2026-11-30\"},\"dados\":{\"metrics\":{\"pedidos\":\"1\",\"faturamento\":\"28.80\",\"ticket_medio\":\"28.800000\",\"entregues\":\"1\",\"cancelados\":\"0\"},\"stock\":{\"produtos\":\"12\",\"unidades\":\"266\",\"esgotados\":\"0\",\"estoque_baixo\":\"0\"},\"history\":[{\"dia\":\"2026-11-30\",\"pedidos\":\"1\",\"faturamento\":\"28.80\"}],\"products\":[{\"id\":\"12\",\"nome\":\"Chá de Hibisco\",\"marca\":\"Prime Coffee\",\"modelo\":\"CH-250\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1515823064-d6e0c04616a7?auto=format&fit=crop&w=900&q=80\",\"unidades\":\"1\",\"faturamento\":\"11.90\",\"preco_unitario\":\"11.900000\"},{\"id\":\"11\",\"nome\":\"Torta de Chocolate\",\"marca\":\"Prime Coffee\",\"modelo\":\"TC-200\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=900&q=80\",\"unidades\":\"1\",\"faturamento\":\"16.90\",\"preco_unitario\":\"16.900000\"}],\"range\":{\"start\":\"2026-11-01\",\"end\":\"2026-11-30\"}}}', '\r\n        <div style=\"font-family: Arial, sans-serif; color: #3a230d; background: #f7efe7; padding: 24px; border-radius: 20px;\">\r\n            <div style=\"background: linear-gradient(135deg, #3a230d 0%, #5d3512 100%); color: #fff; padding: 28px 30px; border-radius: 18px; margin-bottom: 18px;\">\r\n               <div style=\"font-size: 26px; font-weight: 700; letter-spacing: 0.04em;\">Prime Coffee</div>\r\n               <div style=\"font-size: 12px; opacity: 0.8; margin-top: 8px;\">Financeiro · período: 2026-11-01 até 2026-11-30</div>\r\n            </div>\r\n\r\n            <div style=\"display:flex; gap:12px; flex-wrap:wrap; margin-bottom:18px;\">\r\n               <div style=\"flex:1; min-width:180px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:16px;\">\r\n                   <small style=\"display:block; color:#7c624f; text-transform:uppercase; font-size:11px; font-weight:700; margin-bottom:8px;\">Faturamento</small>\r\n                   <strong style=\"font-size:22px; color:#2d1b0d;\">R$ 28,80</strong>\r\n               </div>\r\n               <div style=\"flex:1; min-width:180px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:16px;\">\r\n                   <small style=\"display:block; color:#7c624f; text-transform:uppercase; font-size:11px; font-weight:700; margin-bottom:8px;\">Pedidos</small>\r\n                   <strong style=\"font-size:22px; color:#2d1b0d;\">1</strong>\r\n               </div>\r\n               <div style=\"flex:1; min-width:180px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:16px;\">\r\n                   <small style=\"display:block; color:#7c624f; text-transform:uppercase; font-size:11px; font-weight:700; margin-bottom:8px;\">Ticket Médio</small>\r\n                   <strong style=\"font-size:22px; color:#2d1b0d;\">R$ 28,80</strong>\r\n               </div>\r\n               <div style=\"flex:1; min-width:180px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:16px;\">\r\n                   <small style=\"display:block; color:#7c624f; text-transform:uppercase; font-size:11px; font-weight:700; margin-bottom:8px;\">Entregues</small>\r\n                   <strong style=\"font-size:22px; color:#2d1b0d;\">1</strong>\r\n               </div>\r\n            </div>\r\n\r\n            <div style=\"display:flex; gap:18px; margin-bottom:18px; flex-wrap:wrap;\">\r\n               <div style=\"flex:1; min-width:260px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:18px;\">\r\n                   <div style=\"font-size:12px; font-weight:700; color:#7c624f; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:14px;\">Indicadores de Estoque</div>\r\n                   <p style=\"margin:0 0 8px;\">Produtos cadastrados: <strong>12</strong></p>\r\n                   <p style=\"margin:0 0 8px;\">Unidades disponíveis: <strong>266</strong></p>\r\n                   <p style=\"margin:0 0 8px;\">Estoque baixo: <strong>0</strong></p>\r\n                   <p style=\"margin:0 0 8px;\">Esgotados: <strong>0</strong></p>\r\n                   <p style=\"margin:0;\">Cancelados no período: <strong>0</strong></p>\r\n               </div>\r\n               <div style=\"flex:1; min-width:260px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:18px;\">\r\n                   <div style=\"font-size:12px; font-weight:700; color:#7c624f; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:14px;\">Produtos vendidos por quantidade</div>\r\n                   <div style=\"display:flex; justify-content:center;\"><svg width=\"360\" height=\"220\" viewBox=\"0 0 360 220\" xmlns=\"http://www.w3.org/2000/svg\" role=\"img\" aria-label=\"Gráfico de pizza dos produtos vendidos\">\r\n            <g>\r\n               <path d=\"M 120 110\r\n            L 120 34\r\n            A 76 76 0 0 1 120 186\r\n            Z\" fill=\"#8F5D20\" stroke=\"#fff\" stroke-width=\"2\"><title>Chá de Hibisco: 1 (50,0%)</title></path>\n<path d=\"M 120 110\r\n            L 120 186\r\n            A 76 76 0 0 1 120 34\r\n            Z\" fill=\"#F2AB3B\" stroke=\"#fff\" stroke-width=\"2\"><title>Torta de Chocolate: 1 (50,0%)</title></path>\r\n               <circle cx=\"120\" cy=\"110\" r=\"40\" fill=\"#ffffff\" />\r\n               <text x=\"120\" y=\"114\" text-anchor=\"middle\" font-size=\"20\" font-family=\"Arial, sans-serif\" font-weight=\"700\" fill=\"#3a230d\">2</text>\r\n            </g>\r\n        </svg></div>\r\n               </div>\r\n            </div>\r\n\r\n            <div style=\"background:#fff; border:1px solid #e8dece; border-radius:12px; padding:18px; margin-bottom:18px;\">\r\n                   <div style=\"font-size:12px; font-weight:700; color:#7c624f; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:14px;\">Produtos entregues por item</div>\r\n               <table style=\"width:100%; border-collapse:collapse; font-size:12px;\">\r\n                   <thead>\r\n                       <tr>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Imagem</th>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Produto / linha</th>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Quantidade</th>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Participação</th>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Preço unitário médio</th>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Total vendido</th>\r\n                       </tr>\r\n                   </thead>                   <tbody><tr><td><img src=\"https://images.unsplash.com/photo-1515823064-d6e0c04616a7?auto=format&amp;fit=crop&amp;w=900&amp;q=80\" alt=\"Chá de Hibisco\" style=\"width:48px;height:48px;object-fit:cover;border-radius:8px;\"></td><td><strong>Chá de Hibisco</strong><br><small>Prime Coffee · CH-250</small></td><td>1</td><td>50,0%</td><td>R$ 11,90</td><td>R$ 11,90</td></tr><tr><td><img src=\"https://images.unsplash.com/photo-1551024601-bec78aea704b?auto=format&amp;fit=crop&amp;w=900&amp;q=80\" alt=\"Torta de Chocolate\" style=\"width:48px;height:48px;object-fit:cover;border-radius:8px;\"></td><td><strong>Torta de Chocolate</strong><br><small>Prime Coffee · TC-200</small></td><td>1</td><td>50,0%</td><td>R$ 16,90</td><td>R$ 16,90</td></tr></tbody>\r\n               </table>\r\n            </div>\r\n\r\n            <div style=\"background:#fff; border:1px solid #e8dece; border-radius:12px; padding:18px; margin-bottom:18px;\">\r\n               <div style=\"font-size:12px; font-weight:700; color:#7c624f; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:14px;\">Histórico de vendas</div>\r\n               <table style=\"width:100%; border-collapse:collapse; font-size:12px;\">\r\n                   <thead>\r\n                       <tr>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Data</th>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Pedidos</th>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Faturamento</th>\r\n                       </tr>\r\n                   </thead>\r\n                   <tbody><tr><td>30/11/2026</td><td>1</td><td>R$ 28,80</td></tr></tbody>\r\n               </table>\r\n            </div>\r\n\r\n            <div style=\"margin-top:16px; font-size:11px; color:#7c624f; text-align:right;\">Gerado em 30/11/2026 18:10:54</div>\r\n        </div>'),
(4, 'Relatório financeiro - 2026-11-01 até 2026-11-30', 'financeiro', '2026-11-01', '2026-11-30', 1, 'Eduardo Fraga', '2026-11-30 18:14:21', '{\"tipo_relatorio\":\"financeiro\",\"periodo\":{\"inicio\":\"2026-11-01\",\"fim\":\"2026-11-30\"},\"dados\":{\"metrics\":{\"pedidos\":\"4\",\"faturamento\":\"10925.40\",\"ticket_medio\":\"2731.350000\",\"entregues\":\"4\",\"cancelados\":\"0\"},\"stock\":{\"produtos\":\"12\",\"unidades\":\"195\",\"esgotados\":\"1\",\"estoque_baixo\":\"3\"},\"history\":[{\"dia\":\"2026-11-30\",\"pedidos\":\"4\",\"faturamento\":\"10925.40\"}],\"products\":[{\"id\":\"1\",\"nome\":\"Cafeteira Expresso Prime\",\"marca\":\"Prime Coffee\",\"modelo\":\"EC-200\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=900&q=80\",\"unidades\":\"8\",\"faturamento\":\"5999.20\",\"preco_unitario\":\"749.900000\"},{\"id\":\"9\",\"nome\":\"Croissant de Queijo\",\"marca\":\"Prime Coffee\",\"modelo\":\"CQ-80\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=900&q=80\",\"unidades\":\"6\",\"faturamento\":\"77.40\",\"preco_unitario\":\"12.900000\"},{\"id\":\"2\",\"nome\":\"Grinder Manual\",\"marca\":\"Prime Coffee\",\"modelo\":\"GM-50\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1497636577773-f1231844b336?auto=format&fit=crop&w=900&q=80\",\"unidades\":\"5\",\"faturamento\":\"1249.50\",\"preco_unitario\":\"249.900000\"},{\"id\":\"4\",\"nome\":\"Kit de Acessórios Barista\",\"marca\":\"Prime Coffee\",\"modelo\":\"BK-100\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=900&q=80\",\"unidades\":\"5\",\"faturamento\":\"799.50\",\"preco_unitario\":\"159.900000\"},{\"id\":\"5\",\"nome\":\"Máquina de Café Compacta\",\"marca\":\"Prime Coffee\",\"modelo\":\"MC-350\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1442512595331-e89e73853f31?auto=format&fit=crop&w=900&q=80\",\"unidades\":\"4\",\"faturamento\":\"2399.60\",\"preco_unitario\":\"599.900000\"},{\"id\":\"11\",\"nome\":\"Torta de Chocolate\",\"marca\":\"Prime Coffee\",\"modelo\":\"TC-200\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=900&q=80\",\"unidades\":\"4\",\"faturamento\":\"67.60\",\"preco_unitario\":\"16.900000\"},{\"id\":\"6\",\"nome\":\"Cappuccino Premium\",\"marca\":\"Prime Coffee\",\"modelo\":\"CP-240\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=900&q=80\",\"unidades\":\"3\",\"faturamento\":\"59.70\",\"preco_unitario\":\"19.900000\"},{\"id\":\"12\",\"nome\":\"Chá de Hibisco\",\"marca\":\"Prime Coffee\",\"modelo\":\"CH-250\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1515823064-d6e0c04616a7?auto=format&fit=crop&w=900&q=80\",\"unidades\":\"3\",\"faturamento\":\"35.70\",\"preco_unitario\":\"11.900000\"},{\"id\":\"8\",\"nome\":\"Cold Brew\",\"marca\":\"Prime Coffee\",\"modelo\":\"CB-300\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1470337458703-46ad1756a187?auto=format&fit=crop&w=900&q=80\",\"unidades\":\"3\",\"faturamento\":\"56.70\",\"preco_unitario\":\"18.900000\"},{\"id\":\"3\",\"nome\":\"Caneca Termo 500ml\",\"marca\":\"Prime Coffee\",\"modelo\":\"CT-500\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1521017432531-fbd92d768814?auto=format&fit=crop&w=900&q=80\",\"unidades\":\"2\",\"faturamento\":\"119.80\",\"preco_unitario\":\"59.900000\"},{\"id\":\"7\",\"nome\":\"Latte Gelado\",\"marca\":\"Prime Coffee\",\"modelo\":\"LG-400\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=900&q=80\",\"unidades\":\"2\",\"faturamento\":\"45.80\",\"preco_unitario\":\"22.900000\"},{\"id\":\"10\",\"nome\":\"Pão de Banana\",\"marca\":\"Prime Coffee\",\"modelo\":\"PB-120\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=900&q=80\",\"unidades\":\"1\",\"faturamento\":\"14.90\",\"preco_unitario\":\"14.900000\"}],\"range\":{\"start\":\"2026-11-01\",\"end\":\"2026-11-30\"}}}', '\r\n        <div style=\"font-family: Arial, sans-serif; color: #3a230d; background: #f7efe7; padding: 24px; border-radius: 20px;\">\r\n            <div style=\"background: linear-gradient(135deg, #3a230d 0%, #5d3512 100%); color: #fff; padding: 28px 30px; border-radius: 18px; margin-bottom: 18px;\">\r\n               <div style=\"font-size: 26px; font-weight: 700; letter-spacing: 0.04em;\">Prime Coffee</div>\r\n               <div style=\"font-size: 12px; opacity: 0.8; margin-top: 8px;\">Financeiro · período: 2026-11-01 até 2026-11-30</div>\r\n            </div>\r\n\r\n            <div style=\"display:flex; gap:12px; flex-wrap:wrap; margin-bottom:18px;\">\r\n               <div style=\"flex:1; min-width:180px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:16px;\">\r\n                   <small style=\"display:block; color:#7c624f; text-transform:uppercase; font-size:11px; font-weight:700; margin-bottom:8px;\">Faturamento</small>\r\n                   <strong style=\"font-size:22px; color:#2d1b0d;\">R$ 10.925,40</strong>\r\n               </div>\r\n               <div style=\"flex:1; min-width:180px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:16px;\">\r\n                   <small style=\"display:block; color:#7c624f; text-transform:uppercase; font-size:11px; font-weight:700; margin-bottom:8px;\">Pedidos</small>\r\n                   <strong style=\"font-size:22px; color:#2d1b0d;\">4</strong>\r\n               </div>\r\n               <div style=\"flex:1; min-width:180px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:16px;\">\r\n                   <small style=\"display:block; color:#7c624f; text-transform:uppercase; font-size:11px; font-weight:700; margin-bottom:8px;\">Ticket Médio</small>\r\n                   <strong style=\"font-size:22px; color:#2d1b0d;\">R$ 2.731,35</strong>\r\n               </div>\r\n               <div style=\"flex:1; min-width:180px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:16px;\">\r\n                   <small style=\"display:block; color:#7c624f; text-transform:uppercase; font-size:11px; font-weight:700; margin-bottom:8px;\">Entregues</small>\r\n                   <strong style=\"font-size:22px; color:#2d1b0d;\">4</strong>\r\n               </div>\r\n            </div>\r\n\r\n            <div style=\"display:flex; gap:18px; margin-bottom:18px; flex-wrap:wrap;\">\r\n               <div style=\"flex:1; min-width:260px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:18px;\">\r\n                   <div style=\"font-size:12px; font-weight:700; color:#7c624f; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:14px;\">Indicadores de Estoque</div>\r\n                   <p style=\"margin:0 0 8px;\">Produtos cadastrados: <strong>12</strong></p>\r\n                   <p style=\"margin:0 0 8px;\">Unidades disponíveis: <strong>195</strong></p>\r\n                   <p style=\"margin:0 0 8px;\">Estoque baixo: <strong>3</strong></p>\r\n                   <p style=\"margin:0 0 8px;\">Esgotados: <strong>1</strong></p>\r\n                   <p style=\"margin:0;\">Cancelados no período: <strong>0</strong></p>\r\n               </div>\r\n               <div style=\"flex:1; min-width:260px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:18px;\">\r\n                   <div style=\"font-size:12px; font-weight:700; color:#7c624f; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:14px;\">Produtos vendidos por quantidade</div>\r\n                   <div style=\"display:flex; justify-content:center;\"><svg width=\"360\" height=\"220\" viewBox=\"0 0 360 220\" xmlns=\"http://www.w3.org/2000/svg\" role=\"img\" aria-label=\"Gráfico de pizza dos produtos vendidos\">\r\n            <g>\r\n               <path d=\"M 120 110\r\n            L 120 34\r\n            A 76 76 0 0 1 187.47927659858 75.035057132432\r\n            Z\" fill=\"#8F5D20\" stroke=\"#fff\" stroke-width=\"2\"><title>Cafeteira Expresso Prime: 8 (17,4%)</title></path>\n<path d=\"M 120 110\r\n            L 187.47927659858 75.035057132432\r\n            A 76 76 0 0 1 191.61183008103 135.45085052499\r\n            Z\" fill=\"#F2AB3B\" stroke=\"#fff\" stroke-width=\"2\"><title>Croissant de Queijo: 6 (13,0%)</title></path>\n<path d=\"M 120 110\r\n            L 191.61183008103 135.45085052499\r\n            A 76 76 0 0 1 159.48838020269 174.93587474553\r\n            Z\" fill=\"#C98A48\" stroke=\"#fff\" stroke-width=\"2\"><title>Grinder Manual: 5 (10,9%)</title></path>\n<path d=\"M 120 110\r\n            L 159.48838020269 174.93587474553\r\n            A 76 76 0 0 1 109.65133466869 185.29213189876\r\n            Z\" fill=\"#4A260C\" stroke=\"#fff\" stroke-width=\"2\"><title>Kit de Acessórios Barista: 5 (10,9%)</title></path>\n<path d=\"M 120 110\r\n            L 109.65133466869 185.29213189876\r\n            A 76 76 0 0 1 72.03731623122 168.95405809354\r\n            Z\" fill=\"#D9B07C\" stroke=\"#fff\" stroke-width=\"2\"><title>Máquina de Café Compacta: 4 (8,7%)</title></path>\n<path d=\"M 120 110\r\n            L 72.03731623122 168.95405809354\r\n            A 76 76 0 0 1 48.38816991897 135.45085052499\r\n            Z\" fill=\"#6B4A2F\" stroke=\"#fff\" stroke-width=\"2\"><title>Torta de Chocolate: 4 (8,7%)</title></path>\n<path d=\"M 120 110\r\n            L 48.38816991897 135.45085052499\r\n            A 76 76 0 0 1 44.177173541519 104.81357658429\r\n            Z\" fill=\"#8F5D20\" stroke=\"#fff\" stroke-width=\"2\"><title>Cappuccino Premium: 3 (6,5%)</title></path>\n<path d=\"M 120 110\r\n            L 44.177173541519 104.81357658429\r\n            A 76 76 0 0 1 52.520723401419 75.035057132433\r\n            Z\" fill=\"#F2AB3B\" stroke=\"#fff\" stroke-width=\"2\"><title>Chá de Hibisco: 3 (6,5%)</title></path>\n<path d=\"M 120 110\r\n            L 52.520723401419 75.035057132433\r\n            A 76 76 0 0 1 72.03731623122 51.045941906464\r\n            Z\" fill=\"#C98A48\" stroke=\"#fff\" stroke-width=\"2\"><title>Cold Brew: 3 (6,5%)</title></path>\n<path d=\"M 120 110\r\n            L 72.03731623122 51.045941906464\r\n            A 76 76 0 0 1 89.721517171686 40.291941085586\r\n            Z\" fill=\"#4A260C\" stroke=\"#fff\" stroke-width=\"2\"><title>Caneca Termo 500ml: 2 (4,3%)</title></path>\n<path d=\"M 120 110\r\n            L 89.721517171686 40.291941085586\r\n            A 76 76 0 0 1 109.65133466869 34.707868101239\r\n            Z\" fill=\"#D9B07C\" stroke=\"#fff\" stroke-width=\"2\"><title>Latte Gelado: 2 (4,3%)</title></path>\n<path d=\"M 120 110\r\n            L 109.65133466869 34.707868101239\r\n            A 76 76 0 0 1 120 34\r\n            Z\" fill=\"#6B4A2F\" stroke=\"#fff\" stroke-width=\"2\"><title>Pão de Banana: 1 (2,2%)</title></path>\r\n               <circle cx=\"120\" cy=\"110\" r=\"40\" fill=\"#ffffff\" />\r\n               <text x=\"120\" y=\"114\" text-anchor=\"middle\" font-size=\"20\" font-family=\"Arial, sans-serif\" font-weight=\"700\" fill=\"#3a230d\">46</text>\r\n            </g>\r\n        </svg></div>\r\n               </div>\r\n            </div>\r\n\r\n            <div style=\"background:#fff; border:1px solid #e8dece; border-radius:12px; padding:18px; margin-bottom:18px;\">\r\n                   <div style=\"font-size:12px; font-weight:700; color:#7c624f; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:14px;\">Produtos entregues por item</div>\r\n               <table style=\"width:100%; border-collapse:collapse; font-size:12px;\">\r\n                   <thead>\r\n                       <tr>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Imagem</th>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Produto / linha</th>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Quantidade</th>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Participação</th>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Preço unitário médio</th>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Total vendido</th>\r\n                       </tr>\r\n                   </thead>                   <tbody><tr><td><img src=\"https://images.unsplash.com/photo-1517701604599-bb29b565090c?auto=format&amp;fit=crop&amp;w=900&amp;q=80\" alt=\"Cafeteira Expresso Prime\" style=\"width:48px;height:48px;object-fit:cover;border-radius:8px;\"></td><td><strong>Cafeteira Expresso Prime</strong><br><small>Prime Coffee · EC-200</small></td><td>8</td><td>17,4%</td><td>R$ 749,90</td><td>R$ 5.999,20</td></tr><tr><td><img src=\"https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&amp;fit=crop&amp;w=900&amp;q=80\" alt=\"Croissant de Queijo\" style=\"width:48px;height:48px;object-fit:cover;border-radius:8px;\"></td><td><strong>Croissant de Queijo</strong><br><small>Prime Coffee · CQ-80</small></td><td>6</td><td>13,0%</td><td>R$ 12,90</td><td>R$ 77,40</td></tr><tr><td><img src=\"https://images.unsplash.com/photo-1497636577773-f1231844b336?auto=format&amp;fit=crop&amp;w=900&amp;q=80\" alt=\"Grinder Manual\" style=\"width:48px;height:48px;object-fit:cover;border-radius:8px;\"></td><td><strong>Grinder Manual</strong><br><small>Prime Coffee · GM-50</small></td><td>5</td><td>10,9%</td><td>R$ 249,90</td><td>R$ 1.249,50</td></tr><tr><td><img src=\"https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&amp;fit=crop&amp;w=900&amp;q=80\" alt=\"Kit de Acessórios Barista\" style=\"width:48px;height:48px;object-fit:cover;border-radius:8px;\"></td><td><strong>Kit de Acessórios Barista</strong><br><small>Prime Coffee · BK-100</small></td><td>5</td><td>10,9%</td><td>R$ 159,90</td><td>R$ 799,50</td></tr><tr><td><img src=\"https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&amp;fit=crop&amp;w=900&amp;q=80\" alt=\"Máquina de Café Compacta\" style=\"width:48px;height:48px;object-fit:cover;border-radius:8px;\"></td><td><strong>Máquina de Café Compacta</strong><br><small>Prime Coffee · MC-350</small></td><td>4</td><td>8,7%</td><td>R$ 599,90</td><td>R$ 2.399,60</td></tr><tr><td><img src=\"https://images.unsplash.com/photo-1551024601-bec78aea704b?auto=format&amp;fit=crop&amp;w=900&amp;q=80\" alt=\"Torta de Chocolate\" style=\"width:48px;height:48px;object-fit:cover;border-radius:8px;\"></td><td><strong>Torta de Chocolate</strong><br><small>Prime Coffee · TC-200</small></td><td>4</td><td>8,7%</td><td>R$ 16,90</td><td>R$ 67,60</td></tr><tr><td><img src=\"https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&amp;fit=crop&amp;w=900&amp;q=80\" alt=\"Cappuccino Premium\" style=\"width:48px;height:48px;object-fit:cover;border-radius:8px;\"></td><td><strong>Cappuccino Premium</strong><br><small>Prime Coffee · CP-240</small></td><td>3</td><td>6,5%</td><td>R$ 19,90</td><td>R$ 59,70</td></tr><tr><td><img src=\"https://images.unsplash.com/photo-1515823064-d6e0c04616a7?auto=format&amp;fit=crop&amp;w=900&amp;q=80\" alt=\"Chá de Hibisco\" style=\"width:48px;height:48px;object-fit:cover;border-radius:8px;\"></td><td><strong>Chá de Hibisco</strong><br><small>Prime Coffee · CH-250</small></td><td>3</td><td>6,5%</td><td>R$ 11,90</td><td>R$ 35,70</td></tr><tr><td><img src=\"https://images.unsplash.com/photo-1470337458703-46ad1756a187?auto=format&amp;fit=crop&amp;w=900&amp;q=80\" alt=\"Cold Brew\" style=\"width:48px;height:48px;object-fit:cover;border-radius:8px;\"></td><td><strong>Cold Brew</strong><br><small>Prime Coffee · CB-300</small></td><td>3</td><td>6,5%</td><td>R$ 18,90</td><td>R$ 56,70</td></tr><tr><td><img src=\"https://images.unsplash.com/photo-1521017432531-fbd92d768814?auto=format&amp;fit=crop&amp;w=900&amp;q=80\" alt=\"Caneca Termo 500ml\" style=\"width:48px;height:48px;object-fit:cover;border-radius:8px;\"></td><td><strong>Caneca Termo 500ml</strong><br><small>Prime Coffee · CT-500</small></td><td>2</td><td>4,3%</td><td>R$ 59,90</td><td>R$ 119,80</td></tr><tr><td><img src=\"https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&amp;fit=crop&amp;w=900&amp;q=80\" alt=\"Latte Gelado\" style=\"width:48px;height:48px;object-fit:cover;border-radius:8px;\"></td><td><strong>Latte Gelado</strong><br><small>Prime Coffee · LG-400</small></td><td>2</td><td>4,3%</td><td>R$ 22,90</td><td>R$ 45,80</td></tr><tr><td><img src=\"https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&amp;fit=crop&amp;w=900&amp;q=80\" alt=\"Pão de Banana\" style=\"width:48px;height:48px;object-fit:cover;border-radius:8px;\"></td><td><strong>Pão de Banana</strong><br><small>Prime Coffee · PB-120</small></td><td>1</td><td>2,2%</td><td>R$ 14,90</td><td>R$ 14,90</td></tr></tbody>\r\n               </table>\r\n            </div>\r\n\r\n            <div style=\"background:#fff; border:1px solid #e8dece; border-radius:12px; padding:18px; margin-bottom:18px;\">\r\n               <div style=\"font-size:12px; font-weight:700; color:#7c624f; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:14px;\">Histórico de vendas</div>\r\n               <table style=\"width:100%; border-collapse:collapse; font-size:12px;\">\r\n                   <thead>\r\n                       <tr>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Data</th>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Pedidos</th>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Faturamento</th>\r\n                       </tr>\r\n                   </thead>\r\n                   <tbody><tr><td>30/11/2026</td><td>4</td><td>R$ 10.925,40</td></tr></tbody>\r\n               </table>\r\n            </div>\r\n\r\n            <div style=\"margin-top:16px; font-size:11px; color:#7c624f; text-align:right;\">Gerado em 30/11/2026 19:14:21</div>\r\n        </div>');
INSERT INTO `historico_relatorios` (`id`, `titulo`, `tipo_relatorio`, `periodo_inicio`, `periodo_fim`, `usuario_id`, `nome_usuario`, `data_geracao`, `json_data`, `html_content`) VALUES
(5, 'Relatório financeiro - 2026-11-01 até 2026-11-30', 'financeiro', '2026-11-01', '2026-11-30', 1, 'Eduardo Fraga', '2026-11-30 18:24:58', '{\"tipo_relatorio\":\"financeiro\",\"periodo\":{\"inicio\":\"2026-11-01\",\"fim\":\"2026-11-30\"},\"dados\":{\"metrics\":{\"pedidos\":\"4\",\"faturamento\":\"10925.40\",\"ticket_medio\":\"2731.350000\",\"entregues\":\"4\",\"cancelados\":\"0\"},\"stock\":{\"produtos\":\"12\",\"unidades\":\"195\",\"esgotados\":\"1\",\"estoque_baixo\":\"3\"},\"history\":[{\"dia\":\"2026-11-30\",\"pedidos\":\"4\",\"faturamento\":\"10925.40\"}],\"products\":[{\"id\":\"1\",\"nome\":\"Cafeteira Expresso Prime\",\"marca\":\"Prime Coffee\",\"modelo\":\"EC-200\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=900&q=80\",\"unidades\":\"8\",\"faturamento\":\"5999.20\",\"preco_unitario\":\"749.900000\"},{\"id\":\"9\",\"nome\":\"Croissant de Queijo\",\"marca\":\"Prime Coffee\",\"modelo\":\"CQ-80\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=900&q=80\",\"unidades\":\"6\",\"faturamento\":\"77.40\",\"preco_unitario\":\"12.900000\"},{\"id\":\"2\",\"nome\":\"Grinder Manual\",\"marca\":\"Prime Coffee\",\"modelo\":\"GM-50\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1497636577773-f1231844b336?auto=format&fit=crop&w=900&q=80\",\"unidades\":\"5\",\"faturamento\":\"1249.50\",\"preco_unitario\":\"249.900000\"},{\"id\":\"4\",\"nome\":\"Kit de Acessórios Barista\",\"marca\":\"Prime Coffee\",\"modelo\":\"BK-100\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=900&q=80\",\"unidades\":\"5\",\"faturamento\":\"799.50\",\"preco_unitario\":\"159.900000\"},{\"id\":\"5\",\"nome\":\"Máquina de Café Compacta\",\"marca\":\"Prime Coffee\",\"modelo\":\"MC-350\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1442512595331-e89e73853f31?auto=format&fit=crop&w=900&q=80\",\"unidades\":\"4\",\"faturamento\":\"2399.60\",\"preco_unitario\":\"599.900000\"},{\"id\":\"11\",\"nome\":\"Torta de Chocolate\",\"marca\":\"Prime Coffee\",\"modelo\":\"TC-200\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=900&q=80\",\"unidades\":\"4\",\"faturamento\":\"67.60\",\"preco_unitario\":\"16.900000\"},{\"id\":\"6\",\"nome\":\"Cappuccino Premium\",\"marca\":\"Prime Coffee\",\"modelo\":\"CP-240\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=900&q=80\",\"unidades\":\"3\",\"faturamento\":\"59.70\",\"preco_unitario\":\"19.900000\"},{\"id\":\"12\",\"nome\":\"Chá de Hibisco\",\"marca\":\"Prime Coffee\",\"modelo\":\"CH-250\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1515823064-d6e0c04616a7?auto=format&fit=crop&w=900&q=80\",\"unidades\":\"3\",\"faturamento\":\"35.70\",\"preco_unitario\":\"11.900000\"},{\"id\":\"8\",\"nome\":\"Cold Brew\",\"marca\":\"Prime Coffee\",\"modelo\":\"CB-300\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1470337458703-46ad1756a187?auto=format&fit=crop&w=900&q=80\",\"unidades\":\"3\",\"faturamento\":\"56.70\",\"preco_unitario\":\"18.900000\"},{\"id\":\"3\",\"nome\":\"Caneca Termo 500ml\",\"marca\":\"Prime Coffee\",\"modelo\":\"CT-500\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1521017432531-fbd92d768814?auto=format&fit=crop&w=900&q=80\",\"unidades\":\"2\",\"faturamento\":\"119.80\",\"preco_unitario\":\"59.900000\"},{\"id\":\"7\",\"nome\":\"Latte Gelado\",\"marca\":\"Prime Coffee\",\"modelo\":\"LG-400\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=900&q=80\",\"unidades\":\"2\",\"faturamento\":\"45.80\",\"preco_unitario\":\"22.900000\"},{\"id\":\"10\",\"nome\":\"Pão de Banana\",\"marca\":\"Prime Coffee\",\"modelo\":\"PB-120\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=900&q=80\",\"unidades\":\"1\",\"faturamento\":\"14.90\",\"preco_unitario\":\"14.900000\"}],\"range\":{\"start\":\"2026-11-01\",\"end\":\"2026-11-30\"}}}', '\r\n        <div style=\"font-family: Arial, sans-serif; color: #3a230d; background: #f7efe7; padding: 24px; border-radius: 20px;\">\r\n            <div style=\"background: linear-gradient(135deg, #3a230d 0%, #5d3512 100%); color: #fff; padding: 28px 30px; border-radius: 18px; margin-bottom: 18px;\">\r\n               <div style=\"font-size: 26px; font-weight: 700; letter-spacing: 0.04em;\">Prime Coffee</div>\r\n               <div style=\"font-size: 12px; opacity: 0.8; margin-top: 8px;\">Financeiro · período: 2026-11-01 até 2026-11-30</div>\r\n            </div>\r\n\r\n            <div style=\"display:flex; gap:12px; flex-wrap:wrap; margin-bottom:18px;\">\r\n               <div style=\"flex:1; min-width:180px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:16px;\">\r\n                   <small style=\"display:block; color:#7c624f; text-transform:uppercase; font-size:11px; font-weight:700; margin-bottom:8px;\">Faturamento</small>\r\n                   <strong style=\"font-size:22px; color:#2d1b0d;\">R$ 10.925,40</strong>\r\n               </div>\r\n               <div style=\"flex:1; min-width:180px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:16px;\">\r\n                   <small style=\"display:block; color:#7c624f; text-transform:uppercase; font-size:11px; font-weight:700; margin-bottom:8px;\">Pedidos</small>\r\n                   <strong style=\"font-size:22px; color:#2d1b0d;\">4</strong>\r\n               </div>\r\n               <div style=\"flex:1; min-width:180px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:16px;\">\r\n                   <small style=\"display:block; color:#7c624f; text-transform:uppercase; font-size:11px; font-weight:700; margin-bottom:8px;\">Ticket Médio</small>\r\n                   <strong style=\"font-size:22px; color:#2d1b0d;\">R$ 2.731,35</strong>\r\n               </div>\r\n               <div style=\"flex:1; min-width:180px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:16px;\">\r\n                   <small style=\"display:block; color:#7c624f; text-transform:uppercase; font-size:11px; font-weight:700; margin-bottom:8px;\">Entregues</small>\r\n                   <strong style=\"font-size:22px; color:#2d1b0d;\">4</strong>\r\n               </div>\r\n            </div>\r\n\r\n            <div style=\"display:flex; gap:18px; margin-bottom:18px; flex-wrap:wrap;\">\r\n               <div style=\"flex:1; min-width:260px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:18px;\">\r\n                   <div style=\"font-size:12px; font-weight:700; color:#7c624f; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:14px;\">Indicadores de Estoque</div>\r\n                   <p style=\"margin:0 0 8px;\">Produtos cadastrados: <strong>12</strong></p>\r\n                   <p style=\"margin:0 0 8px;\">Unidades disponíveis: <strong>195</strong></p>\r\n                   <p style=\"margin:0 0 8px;\">Estoque baixo: <strong>3</strong></p>\r\n                   <p style=\"margin:0 0 8px;\">Esgotados: <strong>1</strong></p>\r\n                   <p style=\"margin:0;\">Cancelados no período: <strong>0</strong></p>\r\n               </div>\r\n               <div style=\"flex:1; min-width:260px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:18px;\">\r\n                   <div style=\"font-size:12px; font-weight:700; color:#7c624f; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:14px;\">Produtos vendidos por quantidade</div>\r\n                   <div style=\"display:flex; justify-content:center;\"><svg width=\"360\" height=\"220\" viewBox=\"0 0 360 220\" xmlns=\"http://www.w3.org/2000/svg\" role=\"img\" aria-label=\"Gráfico de pizza dos produtos vendidos\">\r\n            <g>\r\n               <path d=\"M 120 110\r\n            L 120 34\r\n            A 76 76 0 0 1 187.47927659858 75.035057132432\r\n            Z\" fill=\"#8F5D20\" stroke=\"#fff\" stroke-width=\"2\"><title>Cafeteira Expresso Prime: 8 (17,4%)</title></path>\n<path d=\"M 120 110\r\n            L 187.47927659858 75.035057132432\r\n            A 76 76 0 0 1 191.61183008103 135.45085052499\r\n            Z\" fill=\"#F2AB3B\" stroke=\"#fff\" stroke-width=\"2\"><title>Croissant de Queijo: 6 (13,0%)</title></path>\n<path d=\"M 120 110\r\n            L 191.61183008103 135.45085052499\r\n            A 76 76 0 0 1 159.48838020269 174.93587474553\r\n            Z\" fill=\"#C98A48\" stroke=\"#fff\" stroke-width=\"2\"><title>Grinder Manual: 5 (10,9%)</title></path>\n<path d=\"M 120 110\r\n            L 159.48838020269 174.93587474553\r\n            A 76 76 0 0 1 109.65133466869 185.29213189876\r\n            Z\" fill=\"#4A260C\" stroke=\"#fff\" stroke-width=\"2\"><title>Kit de Acessórios Barista: 5 (10,9%)</title></path>\n<path d=\"M 120 110\r\n            L 109.65133466869 185.29213189876\r\n            A 76 76 0 0 1 72.03731623122 168.95405809354\r\n            Z\" fill=\"#D9B07C\" stroke=\"#fff\" stroke-width=\"2\"><title>Máquina de Café Compacta: 4 (8,7%)</title></path>\n<path d=\"M 120 110\r\n            L 72.03731623122 168.95405809354\r\n            A 76 76 0 0 1 48.38816991897 135.45085052499\r\n            Z\" fill=\"#6B4A2F\" stroke=\"#fff\" stroke-width=\"2\"><title>Torta de Chocolate: 4 (8,7%)</title></path>\n<path d=\"M 120 110\r\n            L 48.38816991897 135.45085052499\r\n            A 76 76 0 0 1 44.177173541519 104.81357658429\r\n            Z\" fill=\"#8F5D20\" stroke=\"#fff\" stroke-width=\"2\"><title>Cappuccino Premium: 3 (6,5%)</title></path>\n<path d=\"M 120 110\r\n            L 44.177173541519 104.81357658429\r\n            A 76 76 0 0 1 52.520723401419 75.035057132433\r\n            Z\" fill=\"#F2AB3B\" stroke=\"#fff\" stroke-width=\"2\"><title>Chá de Hibisco: 3 (6,5%)</title></path>\n<path d=\"M 120 110\r\n            L 52.520723401419 75.035057132433\r\n            A 76 76 0 0 1 72.03731623122 51.045941906464\r\n            Z\" fill=\"#C98A48\" stroke=\"#fff\" stroke-width=\"2\"><title>Cold Brew: 3 (6,5%)</title></path>\n<path d=\"M 120 110\r\n            L 72.03731623122 51.045941906464\r\n            A 76 76 0 0 1 89.721517171686 40.291941085586\r\n            Z\" fill=\"#4A260C\" stroke=\"#fff\" stroke-width=\"2\"><title>Caneca Termo 500ml: 2 (4,3%)</title></path>\n<path d=\"M 120 110\r\n            L 89.721517171686 40.291941085586\r\n            A 76 76 0 0 1 109.65133466869 34.707868101239\r\n            Z\" fill=\"#D9B07C\" stroke=\"#fff\" stroke-width=\"2\"><title>Latte Gelado: 2 (4,3%)</title></path>\n<path d=\"M 120 110\r\n            L 109.65133466869 34.707868101239\r\n            A 76 76 0 0 1 120 34\r\n            Z\" fill=\"#6B4A2F\" stroke=\"#fff\" stroke-width=\"2\"><title>Pão de Banana: 1 (2,2%)</title></path>\r\n               <circle cx=\"120\" cy=\"110\" r=\"40\" fill=\"#ffffff\" />\r\n               <text x=\"120\" y=\"114\" text-anchor=\"middle\" font-size=\"20\" font-family=\"Arial, sans-serif\" font-weight=\"700\" fill=\"#3a230d\">46</text>\r\n            </g>\r\n        </svg></div>\r\n               </div>\r\n            </div>\r\n\r\n            <div style=\"background:#fff; border:1px solid #e8dece; border-radius:12px; padding:18px; margin-bottom:18px;\">\r\n                   <div style=\"font-size:12px; font-weight:700; color:#7c624f; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:14px;\">Produtos entregues por item</div>\r\n               <table style=\"width:100%; border-collapse:collapse; font-size:12px;\">\r\n                   <thead>\r\n                       <tr>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Imagem</th>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Produto / linha</th>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Quantidade</th>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Participação</th>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Preço unitário médio</th>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Total vendido</th>\r\n                       </tr>\r\n                   </thead>                   <tbody><tr><td><img src=\"https://images.unsplash.com/photo-1517701604599-bb29b565090c?auto=format&amp;fit=crop&amp;w=900&amp;q=80\" alt=\"Cafeteira Expresso Prime\" style=\"width:48px;height:48px;object-fit:cover;border-radius:8px;\"></td><td><strong>Cafeteira Expresso Prime</strong><br><small>Prime Coffee · EC-200</small></td><td>8</td><td>17,4%</td><td>R$ 749,90</td><td>R$ 5.999,20</td></tr><tr><td><img src=\"https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&amp;fit=crop&amp;w=900&amp;q=80\" alt=\"Croissant de Queijo\" style=\"width:48px;height:48px;object-fit:cover;border-radius:8px;\"></td><td><strong>Croissant de Queijo</strong><br><small>Prime Coffee · CQ-80</small></td><td>6</td><td>13,0%</td><td>R$ 12,90</td><td>R$ 77,40</td></tr><tr><td><img src=\"https://images.unsplash.com/photo-1497636577773-f1231844b336?auto=format&amp;fit=crop&amp;w=900&amp;q=80\" alt=\"Grinder Manual\" style=\"width:48px;height:48px;object-fit:cover;border-radius:8px;\"></td><td><strong>Grinder Manual</strong><br><small>Prime Coffee · GM-50</small></td><td>5</td><td>10,9%</td><td>R$ 249,90</td><td>R$ 1.249,50</td></tr><tr><td><img src=\"https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&amp;fit=crop&amp;w=900&amp;q=80\" alt=\"Kit de Acessórios Barista\" style=\"width:48px;height:48px;object-fit:cover;border-radius:8px;\"></td><td><strong>Kit de Acessórios Barista</strong><br><small>Prime Coffee · BK-100</small></td><td>5</td><td>10,9%</td><td>R$ 159,90</td><td>R$ 799,50</td></tr><tr><td><img src=\"https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&amp;fit=crop&amp;w=900&amp;q=80\" alt=\"Máquina de Café Compacta\" style=\"width:48px;height:48px;object-fit:cover;border-radius:8px;\"></td><td><strong>Máquina de Café Compacta</strong><br><small>Prime Coffee · MC-350</small></td><td>4</td><td>8,7%</td><td>R$ 599,90</td><td>R$ 2.399,60</td></tr><tr><td><img src=\"https://images.unsplash.com/photo-1551024601-bec78aea704b?auto=format&amp;fit=crop&amp;w=900&amp;q=80\" alt=\"Torta de Chocolate\" style=\"width:48px;height:48px;object-fit:cover;border-radius:8px;\"></td><td><strong>Torta de Chocolate</strong><br><small>Prime Coffee · TC-200</small></td><td>4</td><td>8,7%</td><td>R$ 16,90</td><td>R$ 67,60</td></tr><tr><td><img src=\"https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&amp;fit=crop&amp;w=900&amp;q=80\" alt=\"Cappuccino Premium\" style=\"width:48px;height:48px;object-fit:cover;border-radius:8px;\"></td><td><strong>Cappuccino Premium</strong><br><small>Prime Coffee · CP-240</small></td><td>3</td><td>6,5%</td><td>R$ 19,90</td><td>R$ 59,70</td></tr><tr><td><img src=\"https://images.unsplash.com/photo-1515823064-d6e0c04616a7?auto=format&amp;fit=crop&amp;w=900&amp;q=80\" alt=\"Chá de Hibisco\" style=\"width:48px;height:48px;object-fit:cover;border-radius:8px;\"></td><td><strong>Chá de Hibisco</strong><br><small>Prime Coffee · CH-250</small></td><td>3</td><td>6,5%</td><td>R$ 11,90</td><td>R$ 35,70</td></tr><tr><td><img src=\"https://images.unsplash.com/photo-1470337458703-46ad1756a187?auto=format&amp;fit=crop&amp;w=900&amp;q=80\" alt=\"Cold Brew\" style=\"width:48px;height:48px;object-fit:cover;border-radius:8px;\"></td><td><strong>Cold Brew</strong><br><small>Prime Coffee · CB-300</small></td><td>3</td><td>6,5%</td><td>R$ 18,90</td><td>R$ 56,70</td></tr><tr><td><img src=\"https://images.unsplash.com/photo-1521017432531-fbd92d768814?auto=format&amp;fit=crop&amp;w=900&amp;q=80\" alt=\"Caneca Termo 500ml\" style=\"width:48px;height:48px;object-fit:cover;border-radius:8px;\"></td><td><strong>Caneca Termo 500ml</strong><br><small>Prime Coffee · CT-500</small></td><td>2</td><td>4,3%</td><td>R$ 59,90</td><td>R$ 119,80</td></tr><tr><td><img src=\"https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&amp;fit=crop&amp;w=900&amp;q=80\" alt=\"Latte Gelado\" style=\"width:48px;height:48px;object-fit:cover;border-radius:8px;\"></td><td><strong>Latte Gelado</strong><br><small>Prime Coffee · LG-400</small></td><td>2</td><td>4,3%</td><td>R$ 22,90</td><td>R$ 45,80</td></tr><tr><td><img src=\"https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&amp;fit=crop&amp;w=900&amp;q=80\" alt=\"Pão de Banana\" style=\"width:48px;height:48px;object-fit:cover;border-radius:8px;\"></td><td><strong>Pão de Banana</strong><br><small>Prime Coffee · PB-120</small></td><td>1</td><td>2,2%</td><td>R$ 14,90</td><td>R$ 14,90</td></tr></tbody>\r\n               </table>\r\n            </div>\r\n\r\n            <div style=\"background:#fff; border:1px solid #e8dece; border-radius:12px; padding:18px; margin-bottom:18px;\">\r\n               <div style=\"font-size:12px; font-weight:700; color:#7c624f; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:14px;\">Histórico de vendas</div>\r\n               <table style=\"width:100%; border-collapse:collapse; font-size:12px;\">\r\n                   <thead>\r\n                       <tr>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Data</th>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Pedidos</th>\r\n                           <th style=\"border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;\">Faturamento</th>\r\n                       </tr>\r\n                   </thead>\r\n                   <tbody><tr><td>30/11/2026</td><td>4</td><td>R$ 10.925,40</td></tr></tbody>\r\n               </table>\r\n            </div>\r\n\r\n            <div style=\"margin-top:16px; font-size:11px; color:#7c624f; text-align:right;\">Gerado em 30/11/2026 19:24:58</div>\r\n        </div>');

-- --------------------------------------------------------

--
-- Estrutura para tabela `item_pedido`
--

CREATE TABLE `item_pedido` (
  `ID_ITEM_PEDIDO` int(11) NOT NULL,
  `SUBTOTAL` decimal(18,2) NOT NULL,
  `DATA_PEDIDO` datetime NOT NULL,
  `QUANTIDADE` bigint(20) UNSIGNED NOT NULL,
  `ID_PRODUTO` int(11) NOT NULL,
  `ID_PEDIDO` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `item_pedido`
--

INSERT INTO `item_pedido` (`ID_ITEM_PEDIDO`, `SUBTOTAL`, `DATA_PEDIDO`, `QUANTIDADE`, `ID_PRODUTO`, `ID_PEDIDO`) VALUES
(1, 39.80, '2026-08-01 09:15:00', 2, 6, 1),
(2, 12.90, '2026-08-01 09:15:00', 1, 9, 1),
(3, 599.90, '2026-08-02 10:40:00', 1, 5, 2),
(4, 159.90, '2026-08-02 10:40:00', 1, 4, 2),
(5, 18.90, '2026-08-04 14:55:00', 1, 8, 3),
(6, 14.90, '2026-08-04 14:55:00', 1, 10, 3),
(7, 11.90, '2026-08-04 14:55:00', 1, 12, 3),
(8, 45.80, '2026-08-05 08:25:00', 2, 7, 4),
(9, 16.90, '2026-08-05 08:25:00', 1, 11, 4),
(10, 749.90, '2026-08-08 18:10:00', 1, 1, 5),
(11, 249.90, '2026-08-08 18:10:00', 1, 2, 5),
(12, 59.90, '2026-08-08 18:10:00', 1, 3, 5),
(13, 37.80, '2026-08-10 13:05:00', 2, 8, 6),
(14, 14.90, '2026-08-10 13:05:00', 1, 10, 6),
(15, 16.90, '2026-08-10 13:05:00', 1, 11, 6),
(16, 11.90, '2026-11-30 13:49:54', 1, 12, 7),
(17, 16.90, '2026-11-30 13:49:54', 1, 11, 7),
(18, 11.90, '2026-11-30 14:14:45', 1, 12, 8),
(19, 16.90, '2026-11-30 14:14:45', 1, 11, 8),
(20, 11.90, '2026-11-30 14:32:28', 1, 12, 9),
(21, 33.80, '2026-11-30 14:32:28', 2, 11, 9),
(22, 14.90, '2026-11-30 15:13:26', 1, 10, 10),
(23, 45.80, '2026-11-30 15:13:26', 2, 7, 10),
(24, 56.70, '2026-11-30 15:13:26', 3, 8, 10),
(25, 77.40, '2026-11-30 15:13:26', 6, 9, 10),
(26, 59.70, '2026-11-30 15:13:26', 3, 6, 10),
(27, 2399.60, '2026-11-30 15:13:26', 4, 5, 10),
(28, 799.50, '2026-11-30 15:13:26', 5, 4, 10),
(29, 119.80, '2026-11-30 15:13:26', 2, 3, 10),
(30, 1249.50, '2026-11-30 15:13:26', 5, 2, 10),
(31, 5999.20, '2026-11-30 15:13:26', 8, 1, 10),
(32, 7.99, '2026-11-30 17:42:27', 1, 15, 11),
(33, 144.00, '2026-11-30 17:42:27', 1, 16, 11),
(34, 3.00, '2026-11-30 20:41:30', 1, 15, 12);

-- --------------------------------------------------------

--
-- Estrutura para tabela `mensagens_suporte`
--

CREATE TABLE `mensagens_suporte` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nome` varchar(150) NOT NULL,
  `gmail` varchar(190) NOT NULL,
  `assunto` varchar(200) NOT NULL,
  `mensagem` text NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `pedidos`
--

CREATE TABLE `pedidos` (
  `id` int(10) UNSIGNED NOT NULL,
  `cliente_id` int(11) DEFAULT NULL,
  `cliente_nome` varchar(200) NOT NULL,
  `telefone` varchar(50) NOT NULL,
  `endereco` text NOT NULL,
  `forma_pagamento` enum('PIX','Cartão','Dinheiro','Online','PIX Manual') NOT NULL,
  `total_pedido` decimal(18,2) NOT NULL,
  `items` text NOT NULL,
  `data_pedido` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(50) NOT NULL DEFAULT 'pendente',
  `motivo_cancelamento` text DEFAULT NULL,
  `status_pagamento` varchar(30) NOT NULL DEFAULT 'na_entrega',
  `hyperswitch_payment_id` varchar(128) DEFAULT NULL,
  `codigo_rastreio` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `pedidos`
--

INSERT INTO `pedidos` (`id`, `cliente_id`, `cliente_nome`, `telefone`, `endereco`, `forma_pagamento`, `total_pedido`, `items`, `data_pedido`, `status`, `motivo_cancelamento`, `status_pagamento`, `hyperswitch_payment_id`, `codigo_rastreio`) VALUES
(1, NULL, 'Ana Souza', '(48) 98888-1001', 'Rua das Flores, 120, Tubarão - SC', 'Cartão', 52.70, '2x Cappuccino Premium; 1x Croissant de Queijo', '2026-08-01 12:15:00', 'entregue', NULL, 'pendente', NULL, NULL),
(2, NULL, 'Bruno Lima', '(48) 98888-1002', 'Av. Brasil, 450, Laguna - SC', 'PIX', 759.80, '1x Máquina de Café Compacta; 1x Kit de Acessórios Barista', '2026-08-02 13:40:00', 'em_preparo', NULL, 'pendente', NULL, NULL),
(3, NULL, 'Carla Mendes', '(48) 98888-1003', 'Rua XV, 78, Criciúma - SC', 'Dinheiro', 45.70, '1x Cold Brew; 1x Pão de Banana; 1x Chá de Hibisco', '2026-08-04 17:55:00', 'em_entrega', NULL, 'na_entrega', NULL, NULL),
(4, NULL, 'Eduarda Costa', '(48) 98888-1005', 'Rua da Praia, 300, Palhoça - SC', 'Cartão', 62.70, '2x Latte Gelado; 1x Torta de Chocolate', '2026-08-05 11:25:00', 'pendente', NULL, 'pendente', NULL, NULL),
(5, NULL, 'Giovanna Reis', '(48) 98888-1007', 'Rua do Porto, 22, Porto Alegre - RS', 'PIX', 1059.70, '1x Cafeteira Expresso Prime; 1x Grinder Manual; 1x Caneca Termo 500ml', '2026-08-08 21:10:00', 'entregue', NULL, 'pendente', NULL, NULL),
(6, NULL, 'Isabela Torres', '(48) 98888-1009', 'Rua do Sol, 305, Blumenau - SC', 'Cartão', 74.10, '2x Cold Brew; 1x Pão de Banana; 1x Torta de Chocolate', '2026-08-10 16:05:00', 'em_preparo', NULL, 'pendente', NULL, NULL),
(7, 1, 'Edu Fraga', '(48) 98888-1001', 'Rua das Flores, 120, Tubarão - SC', 'PIX Manual', 28.80, '1x Chá de Hibisco; 1x Torta de Chocolate', '2026-11-30 16:49:54', 'Entregue', NULL, 'pago', NULL, 'eyJvcmRlcl9pZCI6NywiaXNzdWVkX2F0IjoxNzk2MDU3Mzk0LCJub25jZSI6ImU2YmU5MzI2MzYyZTU4NGVhMWE0MjJmYSJ9.xnKzsnk2TxhvDAmfaYm1U_B3et5RDyxLEaDuPzgtJfc'),
(8, 1, 'Edu Fraga', '(48) 98888-1001', 'Rua das Flores, 120, Tubarão - SC', 'PIX Manual', 28.80, '1x Chá de Hibisco; 1x Torta de Chocolate', '2026-11-30 17:14:45', 'Entregue', NULL, 'pago', NULL, 'eyJvcmRlcl9pZCI6OCwiaXNzdWVkX2F0IjoxNzk2MDU4ODg1LCJub25jZSI6ImIyN2Y5OTNiYjFmYzI1OTQ5MWQ1NDkyNCJ9.-yTb-oM0vQBTu_uGgNdCQm2updy1IU4h6pyExc9ifaE'),
(9, 1, 'Edu Fraga', '(48) 98888-1001', 'Rua das Flores, 120, Tubarão - SC', 'PIX Manual', 45.70, '1x Chá de Hibisco; 2x Torta de Chocolate', '2026-11-30 17:32:28', 'Entregue', NULL, 'pago', NULL, 'eyJvcmRlcl9pZCI6OSwiaXNzdWVkX2F0IjoxNzk2MDU5OTQ4LCJub25jZSI6IjVhY2U3YmZjNTM0ZjM4NTVlYjdmNTU2NCJ9.UV5cLf_-PtrUHziCBiJQ87pB_ALzyfPUtFq62ZE6aag'),
(10, 1, 'Edu Fraga', '(48) 98888-1001', 'Rua das Flores, 120, Tubarão - SC', 'PIX Manual', 10822.10, '1x Pão de Banana; 2x Latte Gelado; 3x Cold Brew; 6x Croissant de Queijo; 3x Cappuccino Premium; 4x Máquina de Café Compacta; 5x Kit de Acessórios Barista; 2x Caneca Termo 500ml; 5x Grinder Manual; 8x Cafeteira Expresso Prime', '2026-11-30 18:13:26', 'Entregue', NULL, 'pago', NULL, 'eyJvcmRlcl9pZCI6MTAsImlzc3VlZF9hdCI6MTc5NjA2MjQwNiwibm9uY2UiOiI1ZGQwNjMzNjNmNDhjYTA2YTM2NmVmMTQifQ.GfP_IHSMvxp4QacfMB5-0ZJPBo8IWOn2dZHoj4-ivkk'),
(11, 1, 'Edu Fraga', '(48) 98888-1001', 'Rua das Flores, 120, Tubarão - SC', 'PIX Manual', 151.99, '1x Café expresso; 1x Chocolate quente', '2026-11-30 20:42:27', 'Aguardando Aprovação', NULL, 'pendente', NULL, 'eyJvcmRlcl9pZCI6MTEsImlzc3VlZF9hdCI6MTc5NjA3MTM0Nywibm9uY2UiOiI0ZmM5MDNkMTVmMTBhNjRjOTFjNDViOTkifQ.QJdFp7YLo4TXyQnBC_tn5D72EJPfZNW5-OJ-RLzn4_I'),
(12, 1, 'Edu Fraga', '(48) 98888-1001', 'Rua das Flores, 120, Tubarão - SC', 'PIX Manual', 3.00, '1x Refri Pepsi Cola Black Mini', '2026-11-30 23:41:30', 'Entregue', NULL, 'pago', NULL, 'eyJvcmRlcl9pZCI6MTIsImlzc3VlZF9hdCI6MTc5NjA4MjA5MCwibm9uY2UiOiJiOGY5ZTMwMTZmY2I5ZGRhNTY1MjI4NmIifQ.IlYs-XJP6_u9ZJVKDjLHOqBtTrPAvBlXixpJcP-DfzQ');

-- --------------------------------------------------------

--
-- Estrutura para tabela `pedido_cancelamentos`
--

CREATE TABLE `pedido_cancelamentos` (
  `id` int(10) UNSIGNED NOT NULL,
  `pedido_id` int(10) UNSIGNED NOT NULL,
  `cliente_nome` varchar(255) NOT NULL,
  `entregador_nome` varchar(255) DEFAULT NULL,
  `motivo` text NOT NULL,
  `tipo` enum('direto','solicitado') NOT NULL DEFAULT 'solicitado',
  `status` enum('pendente','aprovado','rejeitado') NOT NULL DEFAULT 'pendente',
  `status_anterior` varchar(50) DEFAULT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `pedido_refundos`
--

CREATE TABLE `pedido_refundos` (
  `refund_id` varchar(128) NOT NULL,
  `pedido_id` int(10) UNSIGNED NOT NULL,
  `payment_id` varchar(128) NOT NULL,
  `amount` bigint(20) UNSIGNED NOT NULL,
  `currency` char(3) NOT NULL,
  `status` varchar(20) NOT NULL,
  `atualizado_em` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `primecoffee_secrets`
--

CREATE TABLE `primecoffee_secrets` (
  `secret_name` varchar(80) NOT NULL,
  `secret_value` varchar(128) NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `primecoffee_secrets`
--

INSERT INTO `primecoffee_secrets` (`secret_name`, `secret_value`, `criado_em`) VALUES
('order_tracking', 'zsOOmjENmoMmQ4nu7c6lMgrOnpvXznIPkjaPStaw1ahbzQ9DqW2_MDE90gNuOGSK', '2026-11-30 16:49:54');

-- --------------------------------------------------------

--
-- Estrutura para tabela `produtos`
--

CREATE TABLE `produtos` (
  `id` int(10) UNSIGNED NOT NULL,
  `categoria_id` int(10) UNSIGNED DEFAULT NULL,
  `nome` varchar(191) NOT NULL,
  `marca` varchar(100) NOT NULL,
  `modelo` varchar(100) NOT NULL,
  `cor` varchar(50) NOT NULL,
  `capacidade` varchar(50) NOT NULL,
  `estoque` bigint(20) UNSIGNED DEFAULT 100000,
  `quantidade` bigint(20) UNSIGNED GENERATED ALWAYS AS (`estoque`) VIRTUAL,
  `qnt_bolso` int(11) DEFAULT NULL,
  `preco_normal` decimal(18,2) NOT NULL DEFAULT 0.00,
  `preco_promocional` decimal(18,2) DEFAULT NULL,
  `status_promocao` tinyint(1) NOT NULL DEFAULT 0,
  `imagem_url` varchar(255) NOT NULL,
  `descricao` text NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `produtos`
--

INSERT INTO `produtos` (`id`, `categoria_id`, `nome`, `marca`, `modelo`, `cor`, `capacidade`, `estoque`, `qnt_bolso`, `preco_normal`, `preco_promocional`, `status_promocao`, `imagem_url`, `descricao`, `criado_em`) VALUES
(1, 1, 'Cafeteira Expresso Prime', 'Prime Coffee', 'EC-200', 'Preto', '1.5L', 32, NULL, 899.90, 749.90, 1, 'https://images.unsplash.com/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=900&q=80', 'Cafeteira profissional com pressão de 15 bar, reservatório de 1,5L e sistema de extração suave.', '2026-11-30 16:38:41'),
(2, 1, 'Grinder Manual', 'Prime Coffee', 'GM-50', 'Cobre', '250g', 10, NULL, 299.90, 249.90, 1, 'https://images.unsplash.com/photo-1497636577773-f1231844b336?auto=format&fit=crop&w=900&q=80', 'Moedor de café com ajuste fino para moagem precisa e sabor intenso.', '2026-11-30 16:38:41'),
(3, 1, 'Caneca Termo 500ml', 'Prime Coffee', 'CT-500', 'Branco', '500ml', 22, NULL, 79.90, 59.90, 1, 'https://images.unsplash.com/photo-1521017432531-fbd92d768814?auto=format&fit=crop&w=900&q=80', 'Caneca térmica com isolamento de temperatura para café, chá e bebidas geladas.', '2026-11-30 16:38:41'),
(4, 1, 'Kit de Acessórios Barista', 'Prime Coffee', 'BK-100', 'Preto', 'Completo', 5, NULL, 199.90, 159.90, 1, 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=900&q=80', 'Kit com colher, tamper, filtro e acessórios essenciais para preparo premium.', '2026-11-30 16:38:41'),
(5, 1, 'Máquina de Café Compacta', 'Prime Coffee', 'MC-350', 'Cinza', '750ml', 2, NULL, 649.90, 599.90, 1, 'https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&w=900&q=80', 'Modelo compacto para cozinha e bancada com alta performance e estética moderna.', '2026-11-30 16:38:41'),
(6, 1, 'Cappuccino Premium', 'Prime Coffee', 'CP-240', 'Marrom', '240ml', 37, NULL, 24.90, 19.90, 1, 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=900&q=80', 'Bebida artesanal com espresso, leite vaporizado e espuma cremosa.', '2026-11-30 16:38:41'),
(7, 1, 'Latte Gelado', 'Prime Coffee', 'LG-400', 'Bege', '400ml', 33, NULL, 26.90, 22.90, 1, 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=900&q=80', 'Latte com leite cremoso, gelo e aroma equilibrado para os dias quentes.', '2026-11-30 16:38:41'),
(8, 1, 'Cold Brew', 'Prime Coffee', 'CB-300', 'Preto', '300ml', 27, NULL, 22.90, 18.90, 1, 'https://images.unsplash.com/photo-1470337458703-46ad1756a187?auto=format&fit=crop&w=900&q=80', 'Bebida intensa e suave, preparada em baixa temperatura por mais de 12 horas.', '2026-11-30 16:38:41'),
(9, 1, 'Croissant de Queijo', 'Prime Coffee', 'CQ-80', 'Dourado', '80g', 22, NULL, 14.90, 12.90, 1, 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=900&q=80', 'Croissant folhado com queijo derretido e textura crocante.', '2026-11-30 16:38:41'),
(10, 3, 'Churros de Doce de Leite', 'Coxitta''s', 'Casual', 'Castanho', '5 UNIDADES', 4, NULL, 11.00, NULL, 0, 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=900&q=80', 'Recheio cremoso de doce de leite, trazendo aquele sabor doce e delicioso a cada mordida.', '2026-11-30 16:38:41'),
(11, 3, 'Enroladinho de Salsicha', 'Coxitas', 'Casual', 'Dourado', '5 UNIDADES', 4, NULL, 11.00, NULL, 0, 'uploads/p_6b0e158c6fa99.png', 'Massa douradinha envolvendo uma salsicha saborosa, perfeita para qualquer momento do dia.', '2026-11-30 16:38:41'),
(12, 3, 'Bolinho de Queijo', 'Coxitta''s', 'Casual', 'Dourado', '5 UNIDADES', 4, NULL, 11.00, NULL, 0, 'uploads/p_6b0e14e3a5952.jpeg', 'Uma casquinha crocante por fora e um recheio de queijo derretido que conquista a cada mordida.', '2026-11-30 16:38:41'),
(13, 3, 'Coxinha de Frango', 'Coxitta''s', 'Coxinha', 'Dourado', '5 UNIDADES', 4, NULL, 11.00, NULL, 0, 'uploads/p_6b0e131076b4e.png', 'A coxinha de frango que conquista pelo recheio saboroso e pela massa dourada e crocante.', '2026-11-30 19:53:19'),
(14, 2, 'Café Preto', 'Prime Coffee', 'Três Corações', 'Marrom Escuro', '180ml', NULL, NULL, 3.50, NULL, 0, 'uploads/menu-cafe-preto.png', 'Café preto, sabor intenso e puro em cada gole.', '2026-11-30 19:53:19'),
(15, 4, 'Refri Pepsi Cola Black Mini', 'Pepsi', 'Pepsi Black Mini', 'Preta', '300ml a unidade', 12, NULL, 3.00, NULL, 0, 'uploads/p_6b0e0397c33bb.jpg', 'A Pepsi Black perfeita para quem busca sabor intenso sem açúcar.', '2026-11-30 19:53:19'),
(16, 2, 'Mochaccino canela', 'nescafé', 'Café em capsula', 'Marrom', '100ml', 10, 2, 15.00, 7.00, 1, 'uploads/p_6b0e01466bd9d.png', 'O toque da canela nunca foi tão importante na mistura com o café, o leite e o chocolate. A verdadeira mistura que deu certo.', '2026-11-30 19:53:19'),
(17, 2, 'Café Expresso', 'Prime Coffee', 'Express', 'Marrom', '180ml', 10, NULL, 6.00, NULL, 0, 'uploads/menu-cafe-expresso.png', 'A mistura perfeita entre a intensidade do café e a cremosidade do leite, dando origem a um sabor único e irresistível.', '2026-12-02 03:30:00'),
(18, 4, 'Copo de Água', '', 'H2O', 'Transparente', '200ml', 22, NULL, 2.00, NULL, 0, 'uploads/menu-copo-agua.png', 'Água.', '2026-12-02 03:30:00'),
(19, 3, 'Croquete de Calabresa e Queijo', 'Coxitta''s', 'Casual', 'Dourado', '5 UNIDADES', 4, NULL, 11.00, NULL, 0, 'uploads/menu-croquete-calabresa-queijo.png', 'Um croquete irresistível, crocante por fora e delicioso por dentro.', '2026-12-02 03:30:00'),
(20, 3, 'Bolinho', 'Bauduco', 'Casual', 'Marrom', '40g', 31, NULL, 6.00, 5.00, 1, 'uploads/menu-bolinho.png', 'O bolinho de chocolate que traz aquele sabor doce e irresistível.', '2026-12-02 03:30:00');

-- --------------------------------------------------------

--
-- Estrutura para tabela `produto_logs`
--

CREATE TABLE `produto_logs` (
  `id` int(10) UNSIGNED NOT NULL,
  `produto_id` int(10) UNSIGNED NOT NULL,
  `acao` varchar(20) NOT NULL,
  `dados_anteriores` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`dados_anteriores`)),
  `dados_novos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`dados_novos`)),
  `usuario_id` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `produto_logs`
--

INSERT INTO `produto_logs` (`id`, `produto_id`, `acao`, `dados_anteriores`, `dados_novos`, `usuario_id`, `created_at`) VALUES
(1, 12, 'EDICAO', '{\"id\":\"12\",\"nome\":\"Chá de Hibisco\",\"marca\":\"Prime Coffee\",\"modelo\":\"CH-250\",\"cor\":\"Roxo\",\"capacidade\":\"250ml\",\"estoque\":\"29\",\"preco_normal\":\"13.90\",\"preco_promocional\":\"11.90\",\"status_promocao\":\"1\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1515823064-d6e0c04616a7?auto=format&fit=crop&w=900&q=80\",\"descricao\":\"Infusão cítrica e refrescante com notas florais e aroma delicado.\",\"criado_em\":\"2026-11-30 13:38:41\"}', '{\"id\":\"12\",\"nome\":\"Chá de Hibisco\",\"marca\":\"Prime Coffee\",\"modelo\":\"CH-250\",\"cor\":\"Roxo\",\"capacidade\":\"250ml\",\"estoque\":\"2\",\"preco_normal\":\"13.90\",\"preco_promocional\":\"11.90\",\"status_promocao\":\"1\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1515823064-d6e0c04616a7?auto=format&fit=crop&w=900&q=80\",\"descricao\":\"Infusão cítrica e refrescante com notas florais e aroma delicado.\",\"criado_em\":\"2026-11-30 13:38:41\"}', 1, '2026-11-30 17:33:53'),
(2, 16, 'EDICAO', '{\"id\":\"16\",\"categoria_id\":\"2\",\"nome\":\"Chocolate quente\",\"marca\":\"Prime Coffee\",\"modelo\":\"\",\"cor\":\"\",\"capacidade\":\"\",\"estoque\":null,\"quantidade\":null,\"qnt_bolso\":null,\"preco_normal\":\"8.99\",\"preco_promocional\":null,\"status_promocao\":\"0\",\"imagem_url\":\"\",\"descricao\":\"Chocolate quente preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', '{\"id\":\"16\",\"categoria_id\":\"2\",\"nome\":\"Chocolate quente\",\"marca\":\"Prime Coffee\",\"modelo\":\"\",\"cor\":\"\",\"capacidade\":\"\",\"estoque\":null,\"quantidade\":null,\"qnt_bolso\":null,\"preco_normal\":\"8.99\",\"preco_promocional\":null,\"status_promocao\":\"0\",\"imagem_url\":\"\",\"descricao\":\"Chocolate quente preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', 1, '2026-11-30 20:09:02'),
(3, 16, 'EDICAO', '{\"id\":\"16\",\"categoria_id\":\"2\",\"nome\":\"Chocolate quente\",\"marca\":\"Prime Coffee\",\"modelo\":\"\",\"cor\":\"\",\"capacidade\":\"\",\"estoque\":null,\"quantidade\":null,\"qnt_bolso\":null,\"preco_normal\":\"8.99\",\"preco_promocional\":null,\"status_promocao\":\"0\",\"imagem_url\":\"\",\"descricao\":\"Chocolate quente preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', '{\"id\":\"16\",\"categoria_id\":\"2\",\"nome\":\"Chocolate quente\",\"marca\":\"Prime Coffee\",\"modelo\":\"Café amargo\",\"cor\":\"Marrom\",\"capacidade\":\"250ml\",\"estoque\":null,\"quantidade\":null,\"qnt_bolso\":\"2\",\"preco_normal\":\"8.99\",\"preco_promocional\":\"144.00\",\"status_promocao\":\"0\",\"imagem_url\":\"\",\"descricao\":\"Chocolate quente preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', 1, '2026-11-30 20:11:14'),
(4, 16, 'EDICAO', '{\"id\":\"16\",\"categoria_id\":\"2\",\"nome\":\"Chocolate quente\",\"marca\":\"Prime Coffee\",\"modelo\":\"Café amargo\",\"cor\":\"Marrom\",\"capacidade\":\"250ml\",\"estoque\":null,\"quantidade\":null,\"qnt_bolso\":\"2\",\"preco_normal\":\"8.99\",\"preco_promocional\":\"144.00\",\"status_promocao\":\"0\",\"imagem_url\":\"\",\"descricao\":\"Chocolate quente preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', '{\"id\":\"16\",\"categoria_id\":\"2\",\"nome\":\"Chocolate quente\",\"marca\":\"Prime Coffee\",\"modelo\":\"Café amargo\",\"cor\":\"Marrom\",\"capacidade\":\"250ml\",\"estoque\":null,\"quantidade\":null,\"qnt_bolso\":\"2\",\"preco_normal\":\"8.99\",\"preco_promocional\":\"144.00\",\"status_promocao\":\"0\",\"imagem_url\":\"\",\"descricao\":\"Chocolate quente preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', 1, '2026-11-30 20:12:35'),
(5, 16, 'EDICAO', '{\"id\":\"16\",\"categoria_id\":\"2\",\"nome\":\"Chocolate quente\",\"marca\":\"Prime Coffee\",\"modelo\":\"Café amargo\",\"cor\":\"Marrom\",\"capacidade\":\"250ml\",\"estoque\":null,\"quantidade\":null,\"qnt_bolso\":\"2\",\"preco_normal\":\"8.99\",\"preco_promocional\":\"144.00\",\"status_promocao\":\"0\",\"imagem_url\":\"\",\"descricao\":\"Chocolate quente preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', '{\"id\":\"16\",\"categoria_id\":\"2\",\"nome\":\"Chocolate quente\",\"marca\":\"Prime Coffee\",\"modelo\":\"Café amargo\",\"cor\":\"Marrom\",\"capacidade\":\"250ml\",\"estoque\":null,\"quantidade\":null,\"qnt_bolso\":\"2\",\"preco_normal\":\"8.99\",\"preco_promocional\":\"144.00\",\"status_promocao\":\"0\",\"imagem_url\":\"\",\"descricao\":\"Chocolate quente preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', 1, '2026-11-30 20:12:40'),
(6, 16, 'EDICAO', '{\"id\":\"16\",\"categoria_id\":\"2\",\"nome\":\"Chocolate quente\",\"marca\":\"Prime Coffee\",\"modelo\":\"Café amargo\",\"cor\":\"Marrom\",\"capacidade\":\"250ml\",\"estoque\":null,\"quantidade\":null,\"qnt_bolso\":\"2\",\"preco_normal\":\"8.99\",\"preco_promocional\":\"144.00\",\"status_promocao\":\"0\",\"imagem_url\":\"\",\"descricao\":\"Chocolate quente preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', '{\"id\":\"16\",\"categoria_id\":\"2\",\"nome\":\"Chocolate quente\",\"marca\":\"Prime Coffee\",\"modelo\":\"Café amargo\",\"cor\":\"Marrom\",\"capacidade\":\"250ml\",\"estoque\":null,\"quantidade\":null,\"qnt_bolso\":\"2\",\"preco_normal\":\"8.99\",\"preco_promocional\":\"144.00\",\"status_promocao\":\"0\",\"imagem_url\":\"uploads\\/p_6b0dd9408fbbe.jpg\",\"descricao\":\"Chocolate quente preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', 1, '2026-11-30 20:14:56'),
(7, 16, 'EDICAO', '{\"id\":\"16\",\"categoria_id\":\"2\",\"nome\":\"Chocolate quente\",\"marca\":\"Prime Coffee\",\"modelo\":\"Café amargo\",\"cor\":\"Marrom\",\"capacidade\":\"250ml\",\"estoque\":null,\"quantidade\":null,\"qnt_bolso\":\"2\",\"preco_normal\":\"8.99\",\"preco_promocional\":\"144.00\",\"status_promocao\":\"0\",\"imagem_url\":\"uploads\\/p_6b0dd9408fbbe.jpg\",\"descricao\":\"Chocolate quente preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', '{\"id\":\"16\",\"categoria_id\":\"2\",\"nome\":\"Chocolate quente\",\"marca\":\"Prime Coffee\",\"modelo\":\"Café amargo\",\"cor\":\"Marrom\",\"capacidade\":\"250ml\",\"estoque\":null,\"quantidade\":null,\"qnt_bolso\":\"2\",\"preco_normal\":\"8.99\",\"preco_promocional\":\"144.00\",\"status_promocao\":\"1\",\"imagem_url\":\"uploads\\/p_6b0dd9408fbbe.jpg\",\"descricao\":\"Chocolate quente preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', 1, '2026-11-30 20:24:04'),
(8, 1, 'EDICAO', '{\"id\":\"1\",\"categoria_id\":\"1\",\"nome\":\"Cafeteira Expresso Prime\",\"marca\":\"Prime Coffee\",\"modelo\":\"EC-200\",\"cor\":\"Preto\",\"capacidade\":\"1.5L\",\"estoque\":\"0\",\"quantidade\":\"0\",\"qnt_bolso\":null,\"preco_normal\":\"899.90\",\"preco_promocional\":\"749.90\",\"status_promocao\":\"1\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=900&q=80\",\"descricao\":\"Cafeteira profissional com pressão de 15 bar, reservatório de 1,5L e sistema de extração suave.\",\"criado_em\":\"2026-11-30 13:38:41\"}', '{\"id\":\"1\",\"categoria_id\":\"1\",\"nome\":\"Cafeteira Expresso Prime\",\"marca\":\"Prime Coffee\",\"modelo\":\"EC-200\",\"cor\":\"Preto\",\"capacidade\":\"1.5L\",\"estoque\":\"32\",\"quantidade\":\"32\",\"qnt_bolso\":null,\"preco_normal\":\"899.90\",\"preco_promocional\":\"749.90\",\"status_promocao\":\"1\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=900&q=80\",\"descricao\":\"Cafeteira profissional com pressão de 15 bar, reservatório de 1,5L e sistema de extração suave.\",\"criado_em\":\"2026-11-30 13:38:41\"}', NULL, '2026-11-30 20:29:04'),
(9, 16, 'EDICAO', '{\"id\":\"16\",\"categoria_id\":\"2\",\"nome\":\"Chocolate quente\",\"marca\":\"Prime Coffee\",\"modelo\":\"Café amargo\",\"cor\":\"Marrom\",\"capacidade\":\"250ml\",\"estoque\":null,\"quantidade\":null,\"qnt_bolso\":\"2\",\"preco_normal\":\"8.99\",\"preco_promocional\":\"144.00\",\"status_promocao\":\"1\",\"imagem_url\":\"uploads\\/p_6b0dd9408fbbe.jpg\",\"descricao\":\"Chocolate quente preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', '{\"id\":\"16\",\"categoria_id\":\"2\",\"nome\":\"Mochaccino canela\",\"marca\":\"nescafé\",\"modelo\":\"Café em capsula\",\"cor\":\"Marrom\",\"capacidade\":\"100ml\",\"estoque\":null,\"quantidade\":null,\"qnt_bolso\":\"2\",\"preco_normal\":\"8.99\",\"preco_promocional\":\"144.00\",\"status_promocao\":\"1\",\"imagem_url\":\"uploads\\/p_6b0dd9408fbbe.jpg\",\"descricao\":\"Chocolate quente preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', 1, '2026-11-30 22:57:38'),
(10, 16, 'EDICAO', '{\"id\":\"16\",\"categoria_id\":\"2\",\"nome\":\"Mochaccino canela\",\"marca\":\"nescafé\",\"modelo\":\"Café em capsula\",\"cor\":\"Marrom\",\"capacidade\":\"100ml\",\"estoque\":null,\"quantidade\":null,\"qnt_bolso\":\"2\",\"preco_normal\":\"8.99\",\"preco_promocional\":\"144.00\",\"status_promocao\":\"1\",\"imagem_url\":\"uploads\\/p_6b0dd9408fbbe.jpg\",\"descricao\":\"Chocolate quente preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', '{\"id\":\"16\",\"categoria_id\":\"2\",\"nome\":\"Mochaccino canela\",\"marca\":\"nescafé\",\"modelo\":\"Café em capsula\",\"cor\":\"Marrom\",\"capacidade\":\"100ml\",\"estoque\":\"10\",\"quantidade\":\"10\",\"qnt_bolso\":\"2\",\"preco_normal\":\"8.99\",\"preco_promocional\":\"144.00\",\"status_promocao\":\"1\",\"imagem_url\":\"uploads\\/p_6b0dd9408fbbe.jpg\",\"descricao\":\"Chocolate quente preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', 1, '2026-11-30 22:57:58'),
(11, 16, 'EDICAO', '{\"id\":\"16\",\"categoria_id\":\"2\",\"nome\":\"Mochaccino canela\",\"marca\":\"nescafé\",\"modelo\":\"Café em capsula\",\"cor\":\"Marrom\",\"capacidade\":\"100ml\",\"estoque\":\"10\",\"quantidade\":\"10\",\"qnt_bolso\":\"2\",\"preco_normal\":\"8.99\",\"preco_promocional\":\"144.00\",\"status_promocao\":\"1\",\"imagem_url\":\"uploads\\/p_6b0dd9408fbbe.jpg\",\"descricao\":\"Chocolate quente preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', '{\"id\":\"16\",\"categoria_id\":\"2\",\"nome\":\"Mochaccino canela\",\"marca\":\"nescafé\",\"modelo\":\"Café em capsula\",\"cor\":\"Marrom\",\"capacidade\":\"100ml\",\"estoque\":\"10\",\"quantidade\":\"10\",\"qnt_bolso\":\"2\",\"preco_normal\":\"15.00\",\"preco_promocional\":\"7.00\",\"status_promocao\":\"1\",\"imagem_url\":\"uploads\\/p_6b0dd9408fbbe.jpg\",\"descricao\":\"Chocolate quente preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', 1, '2026-11-30 22:59:22'),
(12, 16, 'EDICAO', '{\"id\":\"16\",\"categoria_id\":\"2\",\"nome\":\"Mochaccino canela\",\"marca\":\"nescafé\",\"modelo\":\"Café em capsula\",\"cor\":\"Marrom\",\"capacidade\":\"100ml\",\"estoque\":\"10\",\"quantidade\":\"10\",\"qnt_bolso\":\"2\",\"preco_normal\":\"15.00\",\"preco_promocional\":\"7.00\",\"status_promocao\":\"1\",\"imagem_url\":\"uploads\\/p_6b0dd9408fbbe.jpg\",\"descricao\":\"Chocolate quente preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', '{\"id\":\"16\",\"categoria_id\":\"2\",\"nome\":\"Mochaccino canela\",\"marca\":\"nescafé\",\"modelo\":\"Café em capsula\",\"cor\":\"Marrom\",\"capacidade\":\"100ml\",\"estoque\":\"10\",\"quantidade\":\"10\",\"qnt_bolso\":\"2\",\"preco_normal\":\"15.00\",\"preco_promocional\":\"7.00\",\"status_promocao\":\"1\",\"imagem_url\":\"uploads\\/p_6b0e00a6f2a61.png\",\"descricao\":\"O toque da canela nunca foi tão importante na mistura com o café, o leite e o chocolate. A verdadeira mistura que deu certo.\",\"criado_em\":\"2026-11-30 16:53:19\"}', 1, '2026-11-30 23:03:03'),
(13, 16, 'EDICAO', '{\"id\":\"16\",\"categoria_id\":\"2\",\"nome\":\"Mochaccino canela\",\"marca\":\"nescafé\",\"modelo\":\"Café em capsula\",\"cor\":\"Marrom\",\"capacidade\":\"100ml\",\"estoque\":\"10\",\"quantidade\":\"10\",\"qnt_bolso\":\"2\",\"preco_normal\":\"15.00\",\"preco_promocional\":\"7.00\",\"status_promocao\":\"1\",\"imagem_url\":\"uploads\\/p_6b0e00a6f2a61.png\",\"descricao\":\"O toque da canela nunca foi tão importante na mistura com o café, o leite e o chocolate. A verdadeira mistura que deu certo.\",\"criado_em\":\"2026-11-30 16:53:19\"}', '{\"id\":\"16\",\"categoria_id\":\"2\",\"nome\":\"Mochaccino canela\",\"marca\":\"nescafé\",\"modelo\":\"Café em capsula\",\"cor\":\"Marrom\",\"capacidade\":\"100ml\",\"estoque\":\"10\",\"quantidade\":\"10\",\"qnt_bolso\":\"2\",\"preco_normal\":\"15.00\",\"preco_promocional\":\"7.00\",\"status_promocao\":\"1\",\"imagem_url\":\"uploads\\/p_6b0e01466bd9d.png\",\"descricao\":\"O toque da canela nunca foi tão importante na mistura com o café, o leite e o chocolate. A verdadeira mistura que deu certo.\",\"criado_em\":\"2026-11-30 16:53:19\"}', 1, '2026-11-30 23:05:42'),
(14, 16, 'EDICAO', '{\"id\":\"16\",\"categoria_id\":\"2\",\"nome\":\"Mochaccino canela\",\"marca\":\"nescafé\",\"modelo\":\"Café em capsula\",\"cor\":\"Marrom\",\"capacidade\":\"100ml\",\"estoque\":\"10\",\"quantidade\":\"10\",\"qnt_bolso\":\"2\",\"preco_normal\":\"15.00\",\"preco_promocional\":\"7.00\",\"status_promocao\":\"1\",\"imagem_url\":\"uploads\\/p_6b0e01466bd9d.png\",\"descricao\":\"O toque da canela nunca foi tão importante na mistura com o café, o leite e o chocolate. A verdadeira mistura que deu certo.\",\"criado_em\":\"2026-11-30 16:53:19\"}', '{\"id\":\"16\",\"categoria_id\":\"2\",\"nome\":\"Mochaccino canela\",\"marca\":\"nescafé\",\"modelo\":\"Café em capsula\",\"cor\":\"Marrom\",\"capacidade\":\"100ml\",\"estoque\":\"10\",\"quantidade\":\"10\",\"qnt_bolso\":\"2\",\"preco_normal\":\"15.00\",\"preco_promocional\":\"7.00\",\"status_promocao\":\"1\",\"imagem_url\":\"uploads\\/p_6b0e01466bd9d.png\",\"descricao\":\"O toque da canela nunca foi tão importante na mistura com o café, o leite e o chocolate. A verdadeira mistura que deu certo.\",\"criado_em\":\"2026-11-30 16:53:19\"}', 1, '2026-11-30 23:06:06'),
(15, 15, 'EDICAO', '{\"id\":\"15\",\"categoria_id\":\"2\",\"nome\":\"Café expresso\",\"marca\":\"Prime Coffee\",\"modelo\":\"\",\"cor\":\"\",\"capacidade\":\"\",\"estoque\":null,\"quantidade\":null,\"qnt_bolso\":null,\"preco_normal\":\"7.99\",\"preco_promocional\":null,\"status_promocao\":\"0\",\"imagem_url\":\"\",\"descricao\":\"Café expresso preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', '{\"id\":\"15\",\"categoria_id\":\"2\",\"nome\":\"Refri Pepsi Cola Black Mini\",\"marca\":\"Pepsi\",\"modelo\":\"Pepsi Black Mini\",\"cor\":\"Preta\",\"capacidade\":\"600ml\",\"estoque\":\"12\",\"quantidade\":\"12\",\"qnt_bolso\":null,\"preco_normal\":\"7.99\",\"preco_promocional\":null,\"status_promocao\":\"0\",\"imagem_url\":\"uploads\\/p_6b0e0397c33bb.jpg\",\"descricao\":\"Café expresso preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', 1, '2026-11-30 23:15:35'),
(16, 15, 'EDICAO', '{\"id\":\"15\",\"categoria_id\":\"2\",\"nome\":\"Refri Pepsi Cola Black Mini\",\"marca\":\"Pepsi\",\"modelo\":\"Pepsi Black Mini\",\"cor\":\"Preta\",\"capacidade\":\"600ml\",\"estoque\":\"12\",\"quantidade\":\"12\",\"qnt_bolso\":null,\"preco_normal\":\"7.99\",\"preco_promocional\":null,\"status_promocao\":\"0\",\"imagem_url\":\"uploads\\/p_6b0e0397c33bb.jpg\",\"descricao\":\"Café expresso preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', '{\"id\":\"15\",\"categoria_id\":\"2\",\"nome\":\"Refri Pepsi Cola Black Mini\",\"marca\":\"Pepsi\",\"modelo\":\"Pepsi Black Mini\",\"cor\":\"Preta\",\"capacidade\":\"200ml\",\"estoque\":\"12\",\"quantidade\":\"12\",\"qnt_bolso\":null,\"preco_normal\":\"3.00\",\"preco_promocional\":null,\"status_promocao\":\"0\",\"imagem_url\":\"uploads\\/p_6b0e0397c33bb.jpg\",\"descricao\":\"Café expresso preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', 1, '2026-11-30 23:20:18'),
(17, 15, 'EDICAO', '{\"id\":\"15\",\"categoria_id\":\"2\",\"nome\":\"Refri Pepsi Cola Black Mini\",\"marca\":\"Pepsi\",\"modelo\":\"Pepsi Black Mini\",\"cor\":\"Preta\",\"capacidade\":\"200ml\",\"estoque\":\"12\",\"quantidade\":\"12\",\"qnt_bolso\":null,\"preco_normal\":\"3.00\",\"preco_promocional\":null,\"status_promocao\":\"0\",\"imagem_url\":\"uploads\\/p_6b0e0397c33bb.jpg\",\"descricao\":\"Café expresso preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', '{\"id\":\"15\",\"categoria_id\":\"2\",\"nome\":\"Refri Pepsi Cola Black Mini\",\"marca\":\"Pepsi\",\"modelo\":\"Pepsi Black Mini\",\"cor\":\"Preta\",\"capacidade\":\"50ml\",\"estoque\":\"12\",\"quantidade\":\"12\",\"qnt_bolso\":null,\"preco_normal\":\"3.00\",\"preco_promocional\":null,\"status_promocao\":\"0\",\"imagem_url\":\"uploads\\/p_6b0e0397c33bb.jpg\",\"descricao\":\"Café expresso preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', 1, '2026-11-30 23:22:30'),
(18, 15, 'EDICAO', '{\"id\":\"15\",\"categoria_id\":\"2\",\"nome\":\"Refri Pepsi Cola Black Mini\",\"marca\":\"Pepsi\",\"modelo\":\"Pepsi Black Mini\",\"cor\":\"Preta\",\"capacidade\":\"50ml\",\"estoque\":\"12\",\"quantidade\":\"12\",\"qnt_bolso\":null,\"preco_normal\":\"3.00\",\"preco_promocional\":null,\"status_promocao\":\"0\",\"imagem_url\":\"uploads\\/p_6b0e0397c33bb.jpg\",\"descricao\":\"Café expresso preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', '{\"id\":\"15\",\"categoria_id\":\"2\",\"nome\":\"Refri Pepsi Cola Black Mini\",\"marca\":\"Pepsi\",\"modelo\":\"Pepsi Black Mini\",\"cor\":\"Preta\",\"capacidade\":\"50ml a unidade\",\"estoque\":\"12\",\"quantidade\":\"12\",\"qnt_bolso\":null,\"preco_normal\":\"3.00\",\"preco_promocional\":null,\"status_promocao\":\"0\",\"imagem_url\":\"uploads\\/p_6b0e0397c33bb.jpg\",\"descricao\":\"Café expresso preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', 1, '2026-11-30 23:22:39'),
(19, 15, 'EDICAO', '{\"id\":\"15\",\"categoria_id\":\"2\",\"nome\":\"Refri Pepsi Cola Black Mini\",\"marca\":\"Pepsi\",\"modelo\":\"Pepsi Black Mini\",\"cor\":\"Preta\",\"capacidade\":\"50ml a unidade\",\"estoque\":\"12\",\"quantidade\":\"12\",\"qnt_bolso\":null,\"preco_normal\":\"3.00\",\"preco_promocional\":null,\"status_promocao\":\"0\",\"imagem_url\":\"uploads\\/p_6b0e0397c33bb.jpg\",\"descricao\":\"Café expresso preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', '{\"id\":\"15\",\"categoria_id\":\"2\",\"nome\":\"Refri Pepsi Cola Black Mini\",\"marca\":\"Pepsi\",\"modelo\":\"Pepsi Black Mini\",\"cor\":\"Preta\",\"capacidade\":\"300ml a unidade\",\"estoque\":\"12\",\"quantidade\":\"12\",\"qnt_bolso\":null,\"preco_normal\":\"3.00\",\"preco_promocional\":null,\"status_promocao\":\"0\",\"imagem_url\":\"uploads\\/p_6b0e0397c33bb.jpg\",\"descricao\":\"Café expresso preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', 1, '2026-11-30 23:23:07'),
(20, 15, 'EDICAO', '{\"id\":\"15\",\"categoria_id\":\"2\",\"nome\":\"Refri Pepsi Cola Black Mini\",\"marca\":\"Pepsi\",\"modelo\":\"Pepsi Black Mini\",\"cor\":\"Preta\",\"capacidade\":\"300ml a unidade\",\"estoque\":\"12\",\"quantidade\":\"12\",\"qnt_bolso\":null,\"preco_normal\":\"3.00\",\"preco_promocional\":null,\"status_promocao\":\"0\",\"imagem_url\":\"uploads\\/p_6b0e0397c33bb.jpg\",\"descricao\":\"Café expresso preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', '{\"id\":\"15\",\"categoria_id\":\"2\",\"nome\":\"Refri Pepsi Cola Black Mini\",\"marca\":\"Pepsi\",\"modelo\":\"Pepsi Black Mini\",\"cor\":\"Preta\",\"capacidade\":\"300ml a unidade\",\"estoque\":\"12\",\"quantidade\":\"12\",\"qnt_bolso\":null,\"preco_normal\":\"3.00\",\"preco_promocional\":null,\"status_promocao\":\"0\",\"imagem_url\":\"uploads\\/p_6b0e0397c33bb.jpg\",\"descricao\":\"A Pepsi Black perfeita para quem busca sabor intenso sem açúcar.\",\"criado_em\":\"2026-11-30 16:53:19\"}', 1, '2026-11-30 23:24:22'),
(21, 14, 'EDICAO', '{\"id\":\"14\",\"categoria_id\":\"2\",\"nome\":\"Café com leite\",\"marca\":\"Prime Coffee\",\"modelo\":\"\",\"cor\":\"\",\"capacidade\":\"\",\"estoque\":null,\"quantidade\":null,\"qnt_bolso\":null,\"preco_normal\":\"4.99\",\"preco_promocional\":null,\"status_promocao\":\"0\",\"imagem_url\":\"\",\"descricao\":\"Café com leite preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', '{\"id\":\"14\",\"categoria_id\":\"2\",\"nome\":\"Café 3 Corações Extraforte\",\"marca\":\"Prime Coffee\",\"modelo\":\"Três Corações\",\"cor\":\"\",\"capacidade\":\"250g\",\"estoque\":\"2\",\"quantidade\":\"2\",\"qnt_bolso\":null,\"preco_normal\":\"4.99\",\"preco_promocional\":null,\"status_promocao\":\"0\",\"imagem_url\":\"uploads\\/p_6b0e0773101d9.jpg\",\"descricao\":\"Café com leite preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', 1, '2026-11-30 23:32:03'),
(22, 14, 'EDICAO', '{\"id\":\"14\",\"categoria_id\":\"2\",\"nome\":\"Café 3 Corações Extraforte\",\"marca\":\"Prime Coffee\",\"modelo\":\"Três Corações\",\"cor\":\"\",\"capacidade\":\"250g\",\"estoque\":\"2\",\"quantidade\":\"2\",\"qnt_bolso\":null,\"preco_normal\":\"4.99\",\"preco_promocional\":null,\"status_promocao\":\"0\",\"imagem_url\":\"uploads\\/p_6b0e0773101d9.jpg\",\"descricao\":\"Café com leite preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', '{\"id\":\"14\",\"categoria_id\":\"2\",\"nome\":\"Café 3 Corações Extraforte\",\"marca\":\"Prime Coffee\",\"modelo\":\"Três Corações\",\"cor\":\"\",\"capacidade\":\"180ml\",\"estoque\":null,\"quantidade\":null,\"qnt_bolso\":null,\"preco_normal\":\"4.99\",\"preco_promocional\":null,\"status_promocao\":\"0\",\"imagem_url\":\"uploads\\/p_6b0e0773101d9.jpg\",\"descricao\":\"Café com leite preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', 1, '2026-11-30 23:38:29'),
(23, 14, 'EDICAO', '{\"id\":\"14\",\"categoria_id\":\"2\",\"nome\":\"Café 3 Corações Extraforte\",\"marca\":\"Prime Coffee\",\"modelo\":\"Três Corações\",\"cor\":\"\",\"capacidade\":\"180ml\",\"estoque\":null,\"quantidade\":null,\"qnt_bolso\":null,\"preco_normal\":\"4.99\",\"preco_promocional\":null,\"status_promocao\":\"0\",\"imagem_url\":\"uploads\\/p_6b0e0773101d9.jpg\",\"descricao\":\"Café com leite preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', '{\"id\":\"14\",\"categoria_id\":\"2\",\"nome\":\"Café 3 Corações Extraforte\",\"marca\":\"Prime Coffee\",\"modelo\":\"Três Corações\",\"cor\":\"\",\"capacidade\":\"180ml\",\"estoque\":null,\"quantidade\":null,\"qnt_bolso\":null,\"preco_normal\":\"4.99\",\"preco_promocional\":null,\"status_promocao\":\"0\",\"imagem_url\":\"uploads\\/p_6b0e0773101d9.jpg\",\"descricao\":\"Amargo\",\"criado_em\":\"2026-11-30 16:53:19\"}', 1, '2026-11-30 23:39:15'),
(24, 13, 'EDICAO', '{\"id\":\"13\",\"categoria_id\":\"2\",\"nome\":\"Café preto\",\"marca\":\"Prime Coffee\",\"modelo\":\"\",\"cor\":\"\",\"capacidade\":\"\",\"estoque\":null,\"quantidade\":null,\"qnt_bolso\":null,\"preco_normal\":\"3.99\",\"preco_promocional\":null,\"status_promocao\":\"0\",\"imagem_url\":\"\",\"descricao\":\"Café preto preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', '{\"id\":\"13\",\"categoria_id\":\"2\",\"nome\":\"Coxinha de Frango\",\"marca\":\"Prime Coffee\",\"modelo\":\"\",\"cor\":\"\",\"capacidade\":\"\",\"estoque\":null,\"quantidade\":null,\"qnt_bolso\":null,\"preco_normal\":\"3.99\",\"preco_promocional\":null,\"status_promocao\":\"0\",\"imagem_url\":\"uploads\\/p_6b0e131076b4e.png\",\"descricao\":\"Café preto preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', 1, '2026-12-01 00:21:36'),
(25, 13, 'EDICAO', '{\"id\":\"13\",\"categoria_id\":\"2\",\"nome\":\"Coxinha de Frango\",\"marca\":\"Prime Coffee\",\"modelo\":\"\",\"cor\":\"\",\"capacidade\":\"\",\"estoque\":null,\"quantidade\":null,\"qnt_bolso\":null,\"preco_normal\":\"3.99\",\"preco_promocional\":null,\"status_promocao\":\"0\",\"imagem_url\":\"uploads\\/p_6b0e131076b4e.png\",\"descricao\":\"Café preto preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', '{\"id\":\"13\",\"categoria_id\":\"2\",\"nome\":\"Coxinha de Frango\",\"marca\":\"Coxitas\",\"modelo\":\"Coxinha\",\"cor\":\"dourado\",\"capacidade\":\"4 A UNIDADE\",\"estoque\":\"20\",\"quantidade\":\"20\",\"qnt_bolso\":null,\"preco_normal\":\"8.00\",\"preco_promocional\":\"10.00\",\"status_promocao\":\"0\",\"imagem_url\":\"uploads\\/p_6b0e131076b4e.png\",\"descricao\":\"Café preto preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', 1, '2026-12-01 00:25:23'),
(26, 13, 'EDICAO', '{\"id\":\"13\",\"categoria_id\":\"2\",\"nome\":\"Coxinha de Frango\",\"marca\":\"Coxitas\",\"modelo\":\"Coxinha\",\"cor\":\"dourado\",\"capacidade\":\"4 A UNIDADE\",\"estoque\":\"20\",\"quantidade\":\"20\",\"qnt_bolso\":null,\"preco_normal\":\"8.00\",\"preco_promocional\":\"10.00\",\"status_promocao\":\"0\",\"imagem_url\":\"uploads\\/p_6b0e131076b4e.png\",\"descricao\":\"Café preto preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', '{\"id\":\"13\",\"categoria_id\":\"3\",\"nome\":\"Coxinha de Frango\",\"marca\":\"Coxitas\",\"modelo\":\"Coxinha\",\"cor\":\"dourado\",\"capacidade\":\"4 A UNIDADE\",\"estoque\":\"20\",\"quantidade\":\"20\",\"qnt_bolso\":null,\"preco_normal\":\"8.00\",\"preco_promocional\":\"10.00\",\"status_promocao\":\"0\",\"imagem_url\":\"uploads\\/p_6b0e131076b4e.png\",\"descricao\":\"Café preto preparado na hora.\",\"criado_em\":\"2026-11-30 16:53:19\"}', 1, '2026-12-01 00:26:14'),
(27, 12, 'EDICAO', '{\"id\":\"12\",\"categoria_id\":\"1\",\"nome\":\"Chá de Hibisco\",\"marca\":\"Prime Coffee\",\"modelo\":\"CH-250\",\"cor\":\"Roxo\",\"capacidade\":\"250ml\",\"estoque\":\"2\",\"quantidade\":\"2\",\"qnt_bolso\":null,\"preco_normal\":\"13.90\",\"preco_promocional\":\"11.90\",\"status_promocao\":\"1\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1515823064-d6e0c04616a7?auto=format&fit=crop&w=900&q=80\",\"descricao\":\"Infusão cítrica e refrescante com notas florais e aroma delicado.\",\"criado_em\":\"2026-11-30 13:38:41\"}', '{\"id\":\"12\",\"categoria_id\":\"1\",\"nome\":\"Bolinhas de queijo\",\"marca\":\"Coxitas\",\"modelo\":\"Bolinhas de queijo\",\"cor\":\"Roxo\",\"capacidade\":\"4 A UNIDADE\",\"estoque\":\"20\",\"quantidade\":\"20\",\"qnt_bolso\":null,\"preco_normal\":\"8.00\",\"preco_promocional\":\"11.99\",\"status_promocao\":\"1\",\"imagem_url\":\"uploads\\/p_6b0e14e3a5952.jpeg\",\"descricao\":\"Bolinhas de queijo.\",\"criado_em\":\"2026-11-30 13:38:41\"}', 1, '2026-12-01 00:29:23'),
(28, 12, 'EDICAO', '{\"id\":\"12\",\"categoria_id\":\"1\",\"nome\":\"Bolinhas de queijo\",\"marca\":\"Coxitas\",\"modelo\":\"Bolinhas de queijo\",\"cor\":\"Roxo\",\"capacidade\":\"4 A UNIDADE\",\"estoque\":\"20\",\"quantidade\":\"20\",\"qnt_bolso\":null,\"preco_normal\":\"8.00\",\"preco_promocional\":\"11.99\",\"status_promocao\":\"1\",\"imagem_url\":\"uploads\\/p_6b0e14e3a5952.jpeg\",\"descricao\":\"Bolinhas de queijo.\",\"criado_em\":\"2026-11-30 13:38:41\"}', '{\"id\":\"12\",\"categoria_id\":\"3\",\"nome\":\"Bolinhas de queijo\",\"marca\":\"Coxitas\",\"modelo\":\"Bolinhas de queijo\",\"cor\":\"Roxo\",\"capacidade\":\"4 A UNIDADE\",\"estoque\":\"20\",\"quantidade\":\"20\",\"qnt_bolso\":null,\"preco_normal\":\"8.00\",\"preco_promocional\":\"11.99\",\"status_promocao\":\"1\",\"imagem_url\":\"uploads\\/p_6b0e14e3a5952.jpeg\",\"descricao\":\"Bolinhas de queijo.\",\"criado_em\":\"2026-11-30 13:38:41\"}', 1, '2026-12-01 00:29:34'),
(29, 11, 'EDICAO', '{\"id\":\"11\",\"categoria_id\":\"1\",\"nome\":\"Torta de Chocolate\",\"marca\":\"Prime Coffee\",\"modelo\":\"TC-200\",\"cor\":\"Marrom\",\"capacidade\":\"200g\",\"estoque\":\"14\",\"quantidade\":\"14\",\"qnt_bolso\":null,\"preco_normal\":\"18.90\",\"preco_promocional\":\"16.90\",\"status_promocao\":\"1\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=900&q=80\",\"descricao\":\"Torta cremosa de chocolate com cobertura suave e sabor intenso.\",\"criado_em\":\"2026-11-30 13:38:41\"}', '{\"id\":\"11\",\"categoria_id\":\"1\",\"nome\":\"Salsichonas\",\"marca\":\"Coxitas\",\"modelo\":\"Salsichonas\",\"cor\":\"Dourado\",\"capacidade\":\"4 A UNIDADE\",\"estoque\":\"20\",\"quantidade\":\"20\",\"qnt_bolso\":null,\"preco_normal\":\"8.00\",\"preco_promocional\":\"9.99\",\"status_promocao\":\"1\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=900&q=80\",\"descricao\":\"Salsichonas\",\"criado_em\":\"2026-11-30 13:38:41\"}', 1, '2026-12-01 00:31:13'),
(30, 11, 'EDICAO', '{\"id\":\"11\",\"categoria_id\":\"1\",\"nome\":\"Salsichonas\",\"marca\":\"Coxitas\",\"modelo\":\"Salsichonas\",\"cor\":\"Dourado\",\"capacidade\":\"4 A UNIDADE\",\"estoque\":\"20\",\"quantidade\":\"20\",\"qnt_bolso\":null,\"preco_normal\":\"8.00\",\"preco_promocional\":\"9.99\",\"status_promocao\":\"1\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=900&q=80\",\"descricao\":\"Salsichonas\",\"criado_em\":\"2026-11-30 13:38:41\"}', '{\"id\":\"11\",\"categoria_id\":\"1\",\"nome\":\"Salsichonas\",\"marca\":\"Coxitas\",\"modelo\":\"Salsichonas\",\"cor\":\"Dourado\",\"capacidade\":\"4 A UNIDADE\",\"estoque\":\"20\",\"quantidade\":\"20\",\"qnt_bolso\":null,\"preco_normal\":\"8.00\",\"preco_promocional\":\"9.99\",\"status_promocao\":\"0\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=900&q=80\",\"descricao\":\"Salsichonas\",\"criado_em\":\"2026-11-30 13:38:41\"}', 1, '2026-12-01 00:31:26'),
(31, 11, 'EDICAO', '{\"id\":\"11\",\"categoria_id\":\"1\",\"nome\":\"Salsichonas\",\"marca\":\"Coxitas\",\"modelo\":\"Salsichonas\",\"cor\":\"Dourado\",\"capacidade\":\"4 A UNIDADE\",\"estoque\":\"20\",\"quantidade\":\"20\",\"qnt_bolso\":null,\"preco_normal\":\"8.00\",\"preco_promocional\":\"9.99\",\"status_promocao\":\"0\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=900&q=80\",\"descricao\":\"Salsichonas\",\"criado_em\":\"2026-11-30 13:38:41\"}', '{\"id\":\"11\",\"categoria_id\":\"3\",\"nome\":\"Salsichonas\",\"marca\":\"Coxitas\",\"modelo\":\"Salsichonas\",\"cor\":\"Dourado\",\"capacidade\":\"4 A UNIDADE\",\"estoque\":\"20\",\"quantidade\":\"20\",\"qnt_bolso\":null,\"preco_normal\":\"8.00\",\"preco_promocional\":\"9.99\",\"status_promocao\":\"0\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=900&q=80\",\"descricao\":\"Salsichonas\",\"criado_em\":\"2026-11-30 13:38:41\"}', 1, '2026-12-01 00:31:37'),
(32, 11, 'EDICAO', '{\"id\":\"11\",\"categoria_id\":\"3\",\"nome\":\"Salsichonas\",\"marca\":\"Coxitas\",\"modelo\":\"Salsichonas\",\"cor\":\"Dourado\",\"capacidade\":\"4 A UNIDADE\",\"estoque\":\"20\",\"quantidade\":\"20\",\"qnt_bolso\":null,\"preco_normal\":\"8.00\",\"preco_promocional\":\"9.99\",\"status_promocao\":\"0\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=900&q=80\",\"descricao\":\"Salsichonas\",\"criado_em\":\"2026-11-30 13:38:41\"}', '{\"id\":\"11\",\"categoria_id\":\"3\",\"nome\":\"Salsichonas\",\"marca\":\"Coxitas\",\"modelo\":\"Salsichonas\",\"cor\":\"Dourado\",\"capacidade\":\"4 A UNIDADE\",\"estoque\":\"20\",\"quantidade\":\"20\",\"qnt_bolso\":null,\"preco_normal\":\"8.00\",\"preco_promocional\":\"9.99\",\"status_promocao\":\"0\",\"imagem_url\":\"uploads\\/p_6b0e158c6fa99.png\",\"descricao\":\"Salsichonas\",\"criado_em\":\"2026-11-30 13:38:41\"}', 1, '2026-12-01 00:32:12'),
(33, 10, 'EDICAO', '{\"id\":\"10\",\"categoria_id\":\"1\",\"nome\":\"Pão de Banana\",\"marca\":\"Prime Coffee\",\"modelo\":\"PB-120\",\"cor\":\"Castanho\",\"capacidade\":\"120g\",\"estoque\":\"21\",\"quantidade\":\"21\",\"qnt_bolso\":null,\"preco_normal\":\"16.90\",\"preco_promocional\":\"14.90\",\"status_promocao\":\"1\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=900&q=80\",\"descricao\":\"Pão caseiro com banana, massa macia e sabor doce equilibrado.\",\"criado_em\":\"2026-11-30 13:38:41\"}', '{\"id\":\"10\",\"categoria_id\":\"1\",\"nome\":\"Churros de Doce de Leite\",\"marca\":\"Coxitas\",\"modelo\":\"Churros de Doce de Leite\",\"cor\":\"Castanho\",\"capacidade\":\"4 A UNIDADE\",\"estoque\":\"21\",\"quantidade\":\"21\",\"qnt_bolso\":null,\"preco_normal\":\"8.00\",\"preco_promocional\":\"14.90\",\"status_promocao\":\"1\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=900&q=80\",\"descricao\":\"Pão caseiro com banana, massa macia e sabor doce equilibrado.\",\"criado_em\":\"2026-11-30 13:38:41\"}', 1, '2026-12-01 00:34:28'),
(34, 10, 'EDICAO', '{\"id\":\"10\",\"categoria_id\":\"1\",\"nome\":\"Churros de Doce de Leite\",\"marca\":\"Coxitas\",\"modelo\":\"Churros de Doce de Leite\",\"cor\":\"Castanho\",\"capacidade\":\"4 A UNIDADE\",\"estoque\":\"21\",\"quantidade\":\"21\",\"qnt_bolso\":null,\"preco_normal\":\"8.00\",\"preco_promocional\":\"14.90\",\"status_promocao\":\"1\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=900&q=80\",\"descricao\":\"Pão caseiro com banana, massa macia e sabor doce equilibrado.\",\"criado_em\":\"2026-11-30 13:38:41\"}', '{\"id\":\"10\",\"categoria_id\":\"1\",\"nome\":\"Churros de Doce de Leite\",\"marca\":\"Coxitas\",\"modelo\":\"Churros de Doce de Leite\",\"cor\":\"Castanho\",\"capacidade\":\"4 A UNIDADE\",\"estoque\":\"21\",\"quantidade\":\"21\",\"qnt_bolso\":null,\"preco_normal\":\"8.00\",\"preco_promocional\":\"14.90\",\"status_promocao\":\"1\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=900&q=80\",\"descricao\":\"Churros de Doce de Leite.\",\"criado_em\":\"2026-11-30 13:38:41\"}', 1, '2026-12-01 00:34:58'),
(35, 10, 'EDICAO', '{\"id\":\"10\",\"categoria_id\":\"1\",\"nome\":\"Churros de Doce de Leite\",\"marca\":\"Coxitas\",\"modelo\":\"Churros de Doce de Leite\",\"cor\":\"Castanho\",\"capacidade\":\"4 A UNIDADE\",\"estoque\":\"21\",\"quantidade\":\"21\",\"qnt_bolso\":null,\"preco_normal\":\"8.00\",\"preco_promocional\":\"14.90\",\"status_promocao\":\"1\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=900&q=80\",\"descricao\":\"Churros de Doce de Leite.\",\"criado_em\":\"2026-11-30 13:38:41\"}', '{\"id\":\"10\",\"categoria_id\":\"3\",\"nome\":\"Churros de Doce de Leite\",\"marca\":\"Coxitas\",\"modelo\":\"Churros de Doce de Leite\",\"cor\":\"Castanho\",\"capacidade\":\"4 A UNIDADE\",\"estoque\":\"21\",\"quantidade\":\"21\",\"qnt_bolso\":null,\"preco_normal\":\"8.00\",\"preco_promocional\":\"14.90\",\"status_promocao\":\"1\",\"imagem_url\":\"https:\\/\\/images.unsplash.com\\/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=900&q=80\",\"descricao\":\"Churros de Doce de Leite.\",\"criado_em\":\"2026-11-30 13:38:41\"}', 1, '2026-12-01 00:35:05');

-- --------------------------------------------------------

--
-- Estrutura para tabela `relatorio_downloads`
--

CREATE TABLE `relatorio_downloads` (
  `id` int(10) UNSIGNED NOT NULL,
  `usuario_id` int(10) UNSIGNED DEFAULT NULL,
  `tipo_relatorio` varchar(100) NOT NULL,
  `data_download` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `relatorio_downloads`
--

INSERT INTO `relatorio_downloads` (`id`, `usuario_id`, `tipo_relatorio`, `data_download`) VALUES
(1, 1, 'financeiro', '2026-11-30 17:10:54'),
(2, 1, 'financeiro', '2026-11-30 18:14:21'),
(3, 1, 'financeiro', '2026-11-30 18:24:58');

-- --------------------------------------------------------

--
-- Estrutura para tabela `suporte_respostas`
--

CREATE TABLE `suporte_respostas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `solicitacao_id` bigint(20) UNSIGNED NOT NULL,
  `resposta` text NOT NULL,
  `atendente_id` int(11) NOT NULL,
  `respondido_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `suporte_solicitacoes`
--

CREATE TABLE `suporte_solicitacoes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nome` varchar(150) NOT NULL,
  `gmail` varchar(190) NOT NULL,
  `assunto` varchar(200) NOT NULL,
  `mensagem` text NOT NULL,
  `status` enum('Pendente','Respondido') NOT NULL DEFAULT 'Pendente',
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_categorias_ativo_ordem` (`ativo`,`ordem`,`id`);

--
-- Índices de tabela `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `gmail` (`gmail`),
  ADD UNIQUE KEY `cpf` (`cpf`);

--
-- Índices de tabela `entrega`
--
ALTER TABLE `entrega`
  ADD PRIMARY KEY (`ID_ENTREGA`);

--
-- Índices de tabela `funcionarios`
--
ALTER TABLE `funcionarios`
  ADD PRIMARY KEY (`ID_FUNCIONARIO`);

--
-- Índices de tabela `historico_relatorios`
--
ALTER TABLE `historico_relatorios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_historico_relatorios_usuario` (`usuario_id`),
  ADD KEY `idx_historico_relatorios_data` (`data_geracao`);

--
-- Índices de tabela `item_pedido`
--
ALTER TABLE `item_pedido`
  ADD PRIMARY KEY (`ID_ITEM_PEDIDO`);

--
-- Índices de tabela `mensagens_suporte`
--
ALTER TABLE `mensagens_suporte`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_mensagens_suporte_criado_em` (`criado_em`);

--
-- Índices de tabela `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_pedidos_codigo_rastreio` (`codigo_rastreio`),
  ADD KEY `idx_pedidos_hyperswitch_payment` (`hyperswitch_payment_id`);

--
-- Índices de tabela `pedido_cancelamentos`
--
ALTER TABLE `pedido_cancelamentos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pedido_cancelamentos_pedido` (`pedido_id`),
  ADD KEY `idx_pedido_cancelamentos_status` (`status`);

--
-- Índices de tabela `pedido_refundos`
--
ALTER TABLE `pedido_refundos`
  ADD PRIMARY KEY (`refund_id`),
  ADD KEY `idx_pedido_refundos_payment` (`payment_id`),
  ADD KEY `idx_pedido_refundos_pedido` (`pedido_id`);

--
-- Índices de tabela `primecoffee_secrets`
--
ALTER TABLE `primecoffee_secrets`
  ADD PRIMARY KEY (`secret_name`);

--
-- Índices de tabela `produtos`
--
ALTER TABLE `produtos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_produtos_categoria` (`categoria_id`);

--
-- Índices de tabela `produto_logs`
--
ALTER TABLE `produto_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_produto_logs_produto_id` (`produto_id`),
  ADD KEY `idx_produto_logs_usuario` (`usuario_id`);

--
-- Índices de tabela `relatorio_downloads`
--
ALTER TABLE `relatorio_downloads`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_relatorio_downloads_usuario` (`usuario_id`),
  ADD KEY `idx_relatorio_downloads_data` (`data_download`);

--
-- Índices de tabela `suporte_respostas`
--
ALTER TABLE `suporte_respostas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_suporte_respostas_solicitacao` (`solicitacao_id`);

--
-- Índices de tabela `suporte_solicitacoes`
--
ALTER TABLE `suporte_solicitacoes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_suporte_solicitacoes_status_data` (`status`,`criado_em`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `entrega`
--
ALTER TABLE `entrega`
  MODIFY `ID_ENTREGA` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `funcionarios`
--
ALTER TABLE `funcionarios`
  MODIFY `ID_FUNCIONARIO` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de tabela `historico_relatorios`
--
ALTER TABLE `historico_relatorios`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `item_pedido`
--
ALTER TABLE `item_pedido`
  MODIFY `ID_ITEM_PEDIDO` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT de tabela `mensagens_suporte`
--
ALTER TABLE `mensagens_suporte`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de tabela `pedido_cancelamentos`
--
ALTER TABLE `pedido_cancelamentos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `produtos`
--
ALTER TABLE `produtos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de tabela `produto_logs`
--
ALTER TABLE `produto_logs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT de tabela `relatorio_downloads`
--
ALTER TABLE `relatorio_downloads`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `suporte_respostas`
--
ALTER TABLE `suporte_respostas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `suporte_solicitacoes`
--
ALTER TABLE `suporte_solicitacoes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `produtos`
--
ALTER TABLE `produtos`
  ADD CONSTRAINT `fk_produtos_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Restrições para tabelas `suporte_respostas`
--
ALTER TABLE `suporte_respostas`
  ADD CONSTRAINT `fk_suporte_respostas_solicitacao` FOREIGN KEY (`solicitacao_id`) REFERENCES `suporte_solicitacoes` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
