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
SELECT 'Produtos', 4, 'grid_3', 1
WHERE NOT EXISTS (SELECT 1 FROM categorias WHERE nome = 'Produtos');

UPDATE categorias
SET ordem = 4
WHERE nome IN ('Produtos', 'Produtos Fictício');

UPDATE produtos
SET categoria_id = (SELECT id FROM categorias WHERE nome = 'Produtos' ORDER BY id LIMIT 1)
WHERE categoria_id IS NULL;

INSERT INTO categorias (nome, ordem, formato_exibicao, ativo)
SELECT 'Cafés', 1, 'grid_3', 1
WHERE NOT EXISTS (SELECT 1 FROM categorias WHERE nome = 'Cafés');

SET @categoria_cafes = (
    SELECT id FROM categorias WHERE nome = 'Cafés' ORDER BY id LIMIT 1
);

INSERT INTO categorias (nome, ordem, formato_exibicao, ativo)
SELECT 'Bebidas', 2, 'grid_3', 1
WHERE NOT EXISTS (SELECT 1 FROM categorias WHERE nome = 'Bebidas');

SET @categoria_bebidas = (
    SELECT id FROM categorias WHERE nome = 'Bebidas' ORDER BY id LIMIT 1
);

UPDATE produtos
SET categoria_id = @categoria_cafes
WHERE categoria_id IN (
    SELECT id FROM categorias WHERE nome = 'Cafés e bebidas'
);

UPDATE categorias
SET ativo = 0
WHERE nome = 'Cafés e bebidas';

INSERT INTO categorias (nome, ordem, formato_exibicao, ativo)
SELECT 'Salgadinhos', 3, 'grid_3', 1
WHERE NOT EXISTS (SELECT 1 FROM categorias WHERE nome = 'Salgadinhos');

SET @categoria_salgadinhos = (
    SELECT id FROM categorias WHERE nome = 'Salgadinhos' ORDER BY id LIMIT 1
);

UPDATE categorias
SET ordem = 3
WHERE nome = 'Salgadinhos';

UPDATE produtos
SET nome = 'Café Preto',
    marca = 'Prime Coffee',
    modelo = 'Três Corações',
    cor = 'Marrom Escuro',
    capacidade = '180ml',
    estoque = NULL,
    qnt_bolso = NULL,
    categoria_id = @categoria_cafes,
    preco_normal = 3.50,
    preco_promocional = NULL,
    status_promocao = 0,
    imagem_url = 'uploads/menu-cafe-preto.png',
    descricao = 'Café preto, sabor intenso e puro em cada gole.'
WHERE categoria_id = @categoria_cafes
  AND nome IN ('Café preto', 'Café Preto', 'Café 3 Corações Extraforte');

UPDATE produtos
SET nome = 'Café Expresso',
    marca = 'Prime Coffee',
    modelo = 'Express',
    cor = 'Marrom',
    capacidade = '180ml',
    estoque = 10,
    qnt_bolso = NULL,
    categoria_id = @categoria_cafes,
    preco_normal = 6.00,
    preco_promocional = NULL,
    status_promocao = 0,
    imagem_url = 'uploads/menu-cafe-expresso.png',
    descricao = 'A mistura perfeita entre a intensidade do café e a cremosidade do leite, dando origem a um sabor único e irresistível.'
WHERE categoria_id = @categoria_cafes
  AND nome IN ('Café expresso', 'Café Expresso');

UPDATE produtos
SET nome = 'Copo de Água',
    marca = '',
    modelo = 'H2O',
    cor = 'Transparente',
    capacidade = '200ml',
    estoque = 22,
    qnt_bolso = NULL,
    categoria_id = @categoria_cafes,
    preco_normal = 2.00,
    preco_promocional = NULL,
    status_promocao = 0,
    imagem_url = 'uploads/menu-copo-agua.png',
    descricao = 'Água.'
WHERE nome IN ('Copo de Água', 'Copo d''Água');

UPDATE produtos
SET categoria_id = @categoria_bebidas
WHERE nome IN ('Copo de Água', 'Copo d''Água');

UPDATE produtos
SET nome = 'Refri Pepsi Cola Black Mini',
    marca = 'Pepsi',
    modelo = 'Pepsi Black Mini',
    cor = 'Preta',
    capacidade = '300ml a unidade',
    estoque = 12,
    qnt_bolso = NULL,
    categoria_id = @categoria_cafes,
    preco_normal = 3.00,
    preco_promocional = NULL,
    status_promocao = 0,
    imagem_url = 'uploads/p_6b0e0397c33bb.jpg',
    descricao = 'A Pepsi Black perfeita para quem busca sabor intenso sem açúcar.'
WHERE nome = 'Refri Pepsi Cola Black Mini';

UPDATE produtos
SET categoria_id = @categoria_bebidas
WHERE nome = 'Refri Pepsi Cola Black Mini';

UPDATE produtos
SET nome = 'Croquete de Calabresa e Queijo',
    marca = 'Coxitta''s',
    modelo = 'Casual',
    cor = 'Dourado',
    capacidade = '5 UNIDADES',
    estoque = 4,
    qnt_bolso = NULL,
    categoria_id = @categoria_salgadinhos,
    preco_normal = 11.00,
    preco_promocional = NULL,
    status_promocao = 0,
    imagem_url = 'uploads/menu-croquete-calabresa-queijo.png',
    descricao = 'Um croquete irresistível, crocante por fora e delicioso por dentro.'
WHERE nome = 'Croquete de Calabresa e Queijo';

UPDATE produtos
SET nome = 'Coxinha de Frango',
    marca = 'Coxitta''s',
    modelo = 'Coxinha',
    cor = 'Dourado',
    capacidade = '5 UNIDADES',
    estoque = 4,
    qnt_bolso = NULL,
    categoria_id = @categoria_salgadinhos,
    preco_normal = 11.00,
    preco_promocional = NULL,
    status_promocao = 0,
    imagem_url = 'uploads/p_6b0e131076b4e.png',
    descricao = 'A coxinha de frango que conquista pelo recheio saboroso e pela massa dourada e crocante.'
WHERE nome = 'Coxinha de Frango';

UPDATE produtos
SET nome = 'Bolinho de Queijo',
    marca = 'Coxitta''s',
    modelo = 'Casual',
    cor = 'Dourado',
    capacidade = '5 UNIDADES',
    estoque = 4,
    qnt_bolso = NULL,
    categoria_id = @categoria_salgadinhos,
    preco_normal = 11.00,
    preco_promocional = NULL,
    status_promocao = 0,
    imagem_url = 'uploads/p_6b0e14e3a5952.jpeg',
    descricao = 'Uma casquinha crocante por fora e um recheio de queijo derretido que conquista a cada mordida.'
WHERE nome IN ('Bolinhas de queijo', 'Bolinho de Queijo');

UPDATE produtos
SET nome = 'Enroladinho de Salsicha',
    marca = 'Coxitas',
    modelo = 'Casual',
    cor = 'Dourado',
    capacidade = '5 UNIDADES',
    estoque = 4,
    qnt_bolso = NULL,
    categoria_id = @categoria_salgadinhos,
    preco_normal = 11.00,
    preco_promocional = NULL,
    status_promocao = 0,
    imagem_url = 'uploads/p_6b0e158c6fa99.png',
    descricao = 'Massa douradinha envolvendo uma salsicha saborosa, perfeita para qualquer momento do dia.'
WHERE nome IN ('Salsichonas', 'Enroladinho de Salsicha');

UPDATE produtos
SET nome = 'Churros de Doce de Leite',
    marca = 'Coxitta''s',
    modelo = 'Casual',
    cor = 'Castanho',
    capacidade = '5 UNIDADES',
    estoque = 4,
    qnt_bolso = NULL,
    categoria_id = @categoria_salgadinhos,
    preco_normal = 11.00,
    preco_promocional = NULL,
    status_promocao = 0,
    descricao = 'Recheio cremoso de doce de leite, trazendo aquele sabor doce e delicioso a cada mordida.'
WHERE nome = 'Churros de Doce de Leite';

UPDATE produtos
SET nome = 'Bolinho',
    marca = 'Bauduco',
    modelo = 'Casual',
    cor = 'Marrom',
    capacidade = '40g',
    estoque = 31,
    qnt_bolso = NULL,
    categoria_id = @categoria_salgadinhos,
    preco_normal = 6.00,
    preco_promocional = 5.00,
    status_promocao = 1,
    imagem_url = 'uploads/menu-bolinho.png',
    descricao = 'O bolinho de chocolate que traz aquele sabor doce e irresistível.'
WHERE nome = 'Bolinho';

INSERT INTO produtos
    (nome, marca, modelo, cor, capacidade, estoque, qnt_bolso, categoria_id,
     preco_normal, preco_promocional, status_promocao, imagem_url, descricao)
SELECT 'Copo de Água', '', 'H2O', 'Transparente', '200ml', 22, NULL, @categoria_bebidas,
       2.00, NULL, 0, 'uploads/menu-copo-agua.png', 'Água.'
WHERE NOT EXISTS (
    SELECT 1 FROM produtos WHERE nome = 'Copo de Água' AND categoria_id = @categoria_bebidas
);

INSERT INTO produtos
    (nome, marca, modelo, cor, capacidade, estoque, qnt_bolso, categoria_id,
     preco_normal, preco_promocional, status_promocao, imagem_url, descricao)
SELECT 'Croquete de Calabresa e Queijo', 'Coxitta''s', 'Casual', 'Dourado',
       '5 UNIDADES', 4, NULL, @categoria_salgadinhos, 11.00, NULL, 0,
       'uploads/menu-croquete-calabresa-queijo.png',
       'Um croquete irresistível, crocante por fora e delicioso por dentro.'
WHERE NOT EXISTS (
    SELECT 1 FROM produtos
    WHERE nome = 'Croquete de Calabresa e Queijo' AND categoria_id = @categoria_salgadinhos
);

INSERT INTO produtos
    (nome, marca, modelo, cor, capacidade, estoque, qnt_bolso, categoria_id,
     preco_normal, preco_promocional, status_promocao, imagem_url, descricao)
SELECT 'Bolinho', 'Bauduco', 'Casual', 'Marrom', '40g', 31, NULL, @categoria_salgadinhos,
       6.00, 5.00, 1, 'uploads/menu-bolinho.png',
       'O bolinho de chocolate que traz aquele sabor doce e irresistível.'
WHERE NOT EXISTS (
    SELECT 1 FROM produtos WHERE nome = 'Bolinho' AND categoria_id = @categoria_salgadinhos
);

INSERT INTO produtos
    (nome, marca, modelo, cor, capacidade, estoque, qnt_bolso, categoria_id,
     preco_normal, preco_promocional, status_promocao, imagem_url, descricao)
SELECT 'Refri Pepsi Cola Black Mini', 'Pepsi', 'Pepsi Black Mini', 'Preta',
       '300ml a unidade', 12, NULL, @categoria_bebidas, 3.00, NULL, 0,
       'uploads/p_6b0e0397c33bb.jpg',
       'A Pepsi Black perfeita para quem busca sabor intenso sem açúcar.'
WHERE NOT EXISTS (
    SELECT 1 FROM produtos
    WHERE nome = 'Refri Pepsi Cola Black Mini' AND categoria_id = @categoria_bebidas
);

INSERT INTO produtos
    (nome, marca, modelo, cor, capacidade, estoque, qnt_bolso, categoria_id,
     preco_normal, preco_promocional, status_promocao, imagem_url, descricao)
SELECT 'Coxinha de Frango', 'Coxitta''s', 'Coxinha', 'Dourado',
       '5 UNIDADES', 4, NULL, @categoria_salgadinhos, 11.00, NULL, 0,
       'uploads/p_6b0e131076b4e.png',
       'A coxinha de frango que conquista pelo recheio saboroso e pela massa dourada e crocante.'
WHERE NOT EXISTS (
    SELECT 1 FROM produtos
    WHERE nome = 'Coxinha de Frango' AND categoria_id = @categoria_salgadinhos
);

INSERT INTO produtos
    (nome, marca, modelo, cor, capacidade, estoque, qnt_bolso, categoria_id,
     preco_normal, preco_promocional, status_promocao, imagem_url, descricao)
SELECT 'Bolinho de Queijo', 'Coxitta''s', 'Casual', 'Dourado',
       '5 UNIDADES', 4, NULL, @categoria_salgadinhos, 11.00, NULL, 0,
       'uploads/p_6b0e14e3a5952.jpeg',
       'Uma casquinha crocante por fora e um recheio de queijo derretido que conquista a cada mordida.'
WHERE NOT EXISTS (
    SELECT 1 FROM produtos
    WHERE nome = 'Bolinho de Queijo' AND categoria_id = @categoria_salgadinhos
);

INSERT INTO produtos
    (nome, marca, modelo, cor, capacidade, estoque, qnt_bolso, categoria_id,
     preco_normal, preco_promocional, status_promocao, imagem_url, descricao)
SELECT 'Enroladinho de Salsicha', 'Coxitas', 'Casual', 'Dourado',
       '5 UNIDADES', 4, NULL, @categoria_salgadinhos, 11.00, NULL, 0,
       'uploads/p_6b0e158c6fa99.png',
       'Massa douradinha envolvendo uma salsicha saborosa, perfeita para qualquer momento do dia.'
WHERE NOT EXISTS (
    SELECT 1 FROM produtos
    WHERE nome = 'Enroladinho de Salsicha' AND categoria_id = @categoria_salgadinhos
);

INSERT INTO produtos
    (nome, marca, modelo, cor, capacidade, estoque, qnt_bolso, categoria_id,
     preco_normal, preco_promocional, status_promocao, imagem_url, descricao)
SELECT 'Churros de Doce de Leite', 'Coxitta''s', 'Casual', 'Castanho',
       '5 UNIDADES', 4, NULL, @categoria_salgadinhos, 11.00, NULL, 0,
       'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=900&q=80',
       'Recheio cremoso de doce de leite, trazendo aquele sabor doce e delicioso a cada mordida.'
WHERE NOT EXISTS (
    SELECT 1 FROM produtos
    WHERE nome = 'Churros de Doce de Leite' AND categoria_id = @categoria_salgadinhos
);

INSERT INTO produtos
    (nome, marca, modelo, cor, capacidade, estoque, qnt_bolso, categoria_id,
     preco_normal, preco_promocional, status_promocao, imagem_url, descricao)
SELECT 'Café Preto', 'Prime Coffee', 'Três Corações', 'Marrom Escuro', '180ml', NULL, NULL, @categoria_cafes,
       3.50, NULL, 0, 'uploads/menu-cafe-preto.png', 'Café preto, sabor intenso e puro em cada gole.'
WHERE NOT EXISTS (
    SELECT 1 FROM produtos WHERE nome = 'Café Preto' AND categoria_id = @categoria_cafes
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
SELECT 'Café Expresso', 'Prime Coffee', 'Express', 'Marrom', '180ml', 10, NULL, @categoria_cafes,
       6.00, NULL, 0, 'uploads/menu-cafe-expresso.png',
       'A mistura perfeita entre a intensidade do café e a cremosidade do leite, dando origem a um sabor único e irresistível.'
WHERE NOT EXISTS (
    SELECT 1 FROM produtos WHERE nome = 'Café Expresso' AND categoria_id = @categoria_cafes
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
