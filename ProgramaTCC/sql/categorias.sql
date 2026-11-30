-- Execute uma vez depois de importar banco.sql.
SET NAMES utf8mb4;

-- No esquema legado, `estoque` corresponde a `quantidade`, `preco_normal`
-- corresponde a `valor` e `imagem_url` corresponde a `imagem`.
-- A coluna gerada `quantidade` mantém compatibilidade com rotinas legadas.
CREATE TABLE IF NOT EXISTS categorias (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    ordem INT NOT NULL DEFAULT 0,
    formato_exibicao ENUM('grid_3', 'grid_4', 'lista_horizontal', 'destaque') NOT NULL DEFAULT 'grid_3',
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    INDEX idx_categorias_ativo_ordem (ativo, ordem, id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE produtos
    MODIFY estoque BIGINT UNSIGNED NULL DEFAULT 100000,
    ADD COLUMN quantidade BIGINT UNSIGNED GENERATED ALWAYS AS (estoque) VIRTUAL AFTER estoque,
    ADD COLUMN qnt_bolso INT NULL DEFAULT NULL AFTER quantidade,
    ADD COLUMN categoria_id INT UNSIGNED NULL AFTER id,
    ADD INDEX idx_produtos_categoria (categoria_id),
    ADD CONSTRAINT fk_produtos_categoria
        FOREIGN KEY (categoria_id) REFERENCES categorias(id)
        ON UPDATE CASCADE ON DELETE SET NULL;

-- A categoria "Produtos" preserva a exibição dos itens que já existiam.
INSERT INTO categorias (nome, ordem, formato_exibicao, ativo)
SELECT 'Produtos', 2, 'grid_3', 1
WHERE NOT EXISTS (SELECT 1 FROM categorias WHERE nome = 'Produtos');

UPDATE produtos
SET categoria_id = (SELECT id FROM categorias WHERE nome = 'Produtos' ORDER BY id LIMIT 1)
WHERE categoria_id IS NULL;

INSERT INTO categorias (nome, ordem, formato_exibicao, ativo)
SELECT 'Cafés e bebidas', 1, 'grid_3', 1
WHERE NOT EXISTS (SELECT 1 FROM categorias WHERE nome = 'Cafés e bebidas');

SET @categoria_cafes = (
    SELECT id FROM categorias WHERE nome = 'Cafés e bebidas' ORDER BY id LIMIT 1
);

INSERT INTO produtos
    (nome, marca, modelo, cor, capacidade, estoque, qnt_bolso, categoria_id,
     preco_normal, preco_promocional, status_promocao, imagem_url, descricao)
SELECT 'Café preto', 'Prime Coffee', '', '', '', NULL, NULL, @categoria_cafes,
       3.99, NULL, 0, '', 'Café preto preparado na hora.'
WHERE NOT EXISTS (
    SELECT 1 FROM produtos WHERE nome = 'Café preto' AND categoria_id = @categoria_cafes
);

INSERT INTO produtos
    (nome, marca, modelo, cor, capacidade, estoque, qnt_bolso, categoria_id,
     preco_normal, preco_promocional, status_promocao, imagem_url, descricao)
SELECT 'Café com leite', 'Prime Coffee', '', '', '', NULL, NULL, @categoria_cafes,
       4.99, NULL, 0, '', 'Café com leite preparado na hora.'
WHERE NOT EXISTS (
    SELECT 1 FROM produtos WHERE nome = 'Café com leite' AND categoria_id = @categoria_cafes
);

INSERT INTO produtos
    (nome, marca, modelo, cor, capacidade, estoque, qnt_bolso, categoria_id,
     preco_normal, preco_promocional, status_promocao, imagem_url, descricao)
SELECT 'Café expresso', 'Prime Coffee', '', '', '', NULL, NULL, @categoria_cafes,
       7.99, NULL, 0, '', 'Café expresso preparado na hora.'
WHERE NOT EXISTS (
    SELECT 1 FROM produtos WHERE nome = 'Café expresso' AND categoria_id = @categoria_cafes
);

INSERT INTO produtos
    (nome, marca, modelo, cor, capacidade, estoque, qnt_bolso, categoria_id,
     preco_normal, preco_promocional, status_promocao, imagem_url, descricao)
SELECT 'Chocolate quente', 'Prime Coffee', '', '', '', NULL, NULL, @categoria_cafes,
       8.99, NULL, 0, '', 'Chocolate quente preparado na hora.'
WHERE NOT EXISTS (
    SELECT 1 FROM produtos WHERE nome = 'Chocolate quente' AND categoria_id = @categoria_cafes
);

UPDATE produtos
SET categoria_id = @categoria_cafes
WHERE nome IN ('Café preto', 'Café com leite', 'Café expresso', 'Chocolate quente');
