<?php
    /**
     * Painel de Relatórios Financeiros e Gerenciais - Prime Coffee
     */

    // 1. Controle de Sessão e Segurança
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (empty($_SESSION['cargo'] ?? '')) {
        http_response_code(403);
        exit('Acesso negado.');
    }

    // 2. Conexão com o Banco de Dados
    require_once __DIR__ . '/../../sql/conecta.php';
    require_once __DIR__ . '/../Funcionarios/downloads_pdf/relatorio_service.php';

    // 3. Captura e Validação de Filtros de Data
    $start = $_GET['start'] ?? date('Y-m-01');
    $end   = $_GET['end']   ?? date('Y-m-d');

    $startDate = $start . ' 00:00:00';
    $endDate   = $end . ' 23:59:59';
    $params    = [$startDate, $endDate];

    // 4. Consultas ao Banco de Dados (Queries Otimizadas)
    // Todos os relatórios financeiros e gerenciais só incluem pedidos entregues.
    $deliveredFilter = "LOWER(TRIM(status)) = 'entregue'";

    // Métricas de Pedidos e Faturamento
    $metricsStmt = $conn->prepare("
        SELECT 
            COUNT(*) AS pedidos, 
            COALESCE(SUM(total_pedido), 0) AS faturamento, 
            COALESCE(AVG(total_pedido), 0) AS ticket_medio, 
            COUNT(*) AS entregues, 
            0 AS cancelados 
        FROM pedidos 
        WHERE data_pedido BETWEEN ? AND ?
        AND $deliveredFilter
    ");
    $metricsStmt->execute($params);
    $metrics = $metricsStmt->fetch(PDO::FETCH_ASSOC);

    // Indicadores de Estoque (Geral)
    $stockStmt = $conn->query("
        SELECT 
            COUNT(*) AS produtos, 
            COALESCE(SUM(estoque), 0) AS unidades, 
            SUM(estoque = 0) AS esgotados, 
            SUM(estoque BETWEEN 1 AND 5) AS estoque_baixo 
        FROM produtos
    ");
    $stock = $stockStmt->fetch(PDO::FETCH_ASSOC);

    // Histórico de Vendas por Dia
    $historyStmt = $conn->prepare("
        SELECT 
            DATE(data_pedido) AS dia, 
            COUNT(*) AS pedidos, 
            COALESCE(SUM(total_pedido), 0) AS faturamento 
        FROM pedidos 
        WHERE data_pedido BETWEEN ? AND ?
        AND $deliveredFilter
        GROUP BY DATE(data_pedido) 
        ORDER BY dia DESC
    ");
    $historyStmt->execute($params);
    $history = $historyStmt->fetchAll(PDO::FETCH_ASSOC);

    // Todos os produtos vendidos no período; os itens são filtrados pela data do pedido.
    $productsStmt = $conn->prepare("
        SELECT 
            p.id,
            p.nome,
            p.marca,
            p.modelo,
            p.imagem_url,
            SUM(i.QUANTIDADE) AS unidades, 
            SUM(i.SUBTOTAL) AS faturamento,
            SUM(i.SUBTOTAL) / NULLIF(SUM(i.QUANTIDADE), 0) AS preco_unitario
        FROM ITEM_PEDIDO i 
        JOIN pedidos ped ON ped.id = i.ID_PEDIDO
        JOIN produtos p ON p.id = i.ID_PRODUTO 
        WHERE ped.data_pedido BETWEEN ? AND ?
        AND LOWER(TRIM(ped.status)) = 'entregue'
        GROUP BY p.id, p.nome, p.marca, p.modelo, p.imagem_url
        ORDER BY unidades DESC, p.nome ASC
    ");
    $productsStmt->execute([$startDate, $endDate]);
    $products = $productsStmt->fetchAll(PDO::FETCH_ASSOC);
    $totalSoldUnits = array_sum(array_map(static function (array $product): int {
        return (int) $product['unidades'];
    }, $products));
    $chartProducts = array_map(static function (array $product): array {
        return [
            'nome' => (string) $product['nome'],
            'imagem' => RelatorioPdfService::productImageSrc((string) ($product['imagem_url'] ?? '')),
            'quantidade' => (int) $product['unidades'],
            'preco_unitario' => (float) $product['preco_unitario'],
            'faturamento' => (float) $product['faturamento'],
        ];
    }, $products);
    $fallbackProductImage = RelatorioPdfService::productImageSrc('');

    // 5. Funções Auxiliares de Formatação
    function money($value) {
        return 'R$ ' . number_format((float)$value, 2, ',', '.');
    }
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Relatórios | Prime Coffee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: rgb(74, 38, 12);
            color: #2c2016;
        }
        .report {
            max-width: 1200px;
            margin: 0 auto;
            padding: 32px 20px;
        }
        .panel, .metric {
            background: #fff;
            border: 1px solid #e8dfd2;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 8px #3b220c22;
        }
        .metrics {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }
        .metric small {
            color: #8a7a6a;
            text-transform: uppercase;
            font-weight: 700;
        }
        .metric strong {
            display: block;
            font-size: 25px;
            margin-top: 8px;
        }
        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 20px;
        }
        h1 {
            color: #fff;
            margin-bottom: 20px;
        }
        .table {
            margin-bottom: 0;
        }
        .filter-actions .btn {
            white-space: nowrap;
        }
        .filter-actions .btn-warning {
            flex: 1 1 auto;
        }
        @media(max-width: 768px) {
            .metrics, .grid { grid-template-columns: 1fr 1fr; }
        }
        @media(max-width: 480px) {
            .metrics, .grid { grid-template-columns: 1fr; }
            .filter-actions { gap: 4px !important; }
            .filter-actions .btn { padding-inline: 8px; font-size: 14px; }
        }

        .report {
    max-width: 1140px;
    margin: 0 auto;
    padding: 24px 16px;
}
.report-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 16px;
}
.report-overview {
    display: grid;
    grid-template-columns: 320px 1fr;
    gap: 16px;
    margin-top: 16px;
}
.product-chart-wrap {
    position: relative;
    margin: 0 auto;
}
.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 44px;
    margin-top: 14px;
}
.sold-product-card {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    border: 1px solid #e8dfd2;
    border-radius: 10px;
    background: #fffaf4;
}
.sold-product-card img {
    width: 72px;
    height: 72px;
    flex: 0 0 72px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid #e0d2be;
}
.sold-product-card__body {
    min-width: 0;
    flex: 1;
}
.sold-product-card__body h3 {
    font-size: 15px;
    font-weight: 700;
    margin: 0 0 2px;
}
.sold-product-card__details {
    font-size: 12px;
    color: #7c6a58;
    margin: 0 0 8px;
}
.sold-product-card dl {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 4px 10px;
    margin: 0;
    font-size: 12px;
}
.sold-product-card dl div {
    display: flex;
    justify-content: space-between;
    gap: 6px;
}
.sold-product-card dt {
    color: #7c6a58;
    font-weight: 600;
}
.sold-product-card dd {
    margin: 0;
    font-weight: 700;
    text-align: right;
}
.product-chart-tooltip {
    position: fixed;
    z-index: 9999;
    display: none;
    align-items: center;
    gap: 10px;
    max-width: 300px;
    padding: 10px 12px;
    background: #fffdf9;
    border: 1px solid #d8c3a5;
    border-radius: 10px;
    box-shadow: 0 10px 24px rgba(44, 32, 22, 0.22);
    pointer-events: none;
}
.product-chart-tooltip.is-visible {
    display: flex;
}
.product-chart-tooltip__image {
    width: 52px;
    height: 52px;
    object-fit: cover;
    border-radius: 6px;
    flex-shrink: 0;
}
.product-chart-tooltip__content {
    display: flex;
    flex-direction: column;
    gap: 2px;
    font-size: 12px;
}
@media (max-width: 860px) {
    .report-overview {
        grid-template-columns: 1fr;
    }
}
    </style>
    <link rel="stylesheet" href="/ProgramaTCC/css/page_animation.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/page_animation.css') ?>">
    <link rel="stylesheet" href="/ProgramaTCC/css/employee_product_links.css">
    <link rel="stylesheet" href="/ProgramaTCC/css/prime-coffee-internal.css">
    <link rel="stylesheet" href="/ProgramaTCC/Cafeteria/produto/relatorios.css?v=<?= filemtime(__DIR__ . '/relatorios.css') ?>">
</head>
<body>

<?php include_once __DIR__ . '/../Funcionarios/DIR_HOME/UL_GRAFICO.php'; ?>

<main class="report" style="margin-top: 100px;">

    <!-- Filtro de Datas -->
    <form class="panel row g-3 mb-3 report-controls" method="get">
        <div class="col-md-3">
            <label class="form-label">Data inicial</label>
            <input class="form-control" type="date" name="start" value="<?= htmlspecialchars($start) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Data final</label>
            <input class="form-control" type="date" name="end" value="<?= htmlspecialchars($end) ?>">
        </div>
        <div class="col-md-6 d-flex align-items-end gap-2 flex-nowrap filter-actions">
            <button type="submit" class="btn btn-primary">Filtrar</button>
            <a href="relatorios.php" class="btn btn-outline-light text-nowrap">Limpar filtros</a>
            <a href="../Funcionarios/downloads_pdf/download_relatorio.php?start=<?= urlencode($start) ?>&end=<?= urlencode($end) ?>" class="btn btn-warning text-nowrap" target="_blank" rel="noopener">Baixar PDF</a>
            <a href="../Funcionarios/downloads_pdf/historico_downloads.php" class="btn btn-outline-light">Histórico</a>
        </div>
    </form>

    <!-- Cards de Métricas Principais -->
    <section class="metrics">
        <div class="metric">
            <small>Faturamento</small>
            <strong><?= money($metrics['faturamento']) ?></strong>
        </div>
        <div class="metric">
            <small>Pedidos</small>
            <strong><?= (int)$metrics['pedidos'] ?></strong>
        </div>
        <div class="metric">
            <small>Ticket Médio</small>
            <strong><?= money($metrics['ticket_medio']) ?></strong>
        </div>
        <div class="metric">
            <small>Entregues</small>
            <strong><?= (int)$metrics['entregues'] ?></strong>
        </div>
    </section>

    <section class="report-overview">
        <div class="panel">
            <h2 class="h5 mb-3">Indicadores de Estoque</h2>
            <p>Produtos cadastrados: <strong><?= (int)$stock['produtos'] ?></strong></p>
            <p>Unidades disponíveis: <strong><?= (int)$stock['unidades'] ?></strong></p>
            <p>Estoque baixo: <strong class="text-warning"><?= (int)$stock['estoque_baixo'] ?></strong></p>
            <p>Esgotados: <strong class="text-danger"><?= (int)$stock['esgotados'] ?></strong></p>
            <p class="mb-0">Cancelados no período: <strong><?= (int)$metrics['cancelados'] ?></strong></p>
        </div>

        <div class="panel product-chart-panel">
            <div class="product-chart-heading">
                <h2 class="h5 mb-1">Produtos vendidos</h2>
                <p class="report-muted mb-0">Distribuição por quantidade. Passe o mouse sobre uma fatia para ver os detalhes.</p>
            </div>
            <?php if ($products): ?>
                <div class="product-chart-content">
                    <div class="product-chart-wrap">
                        <canvas id="productSalesChart" style="height: 220px;" role="img" aria-label="Gráfico de pizza dos produtos vendidos"></canvas>
                    </div>
                    <div class="product-chart-legend" aria-label="Legenda dos produtos">
                        <?php foreach ($products as $index => $product): ?>
                            <div class="product-legend-item">
                                <span class="product-legend-swatch" data-product-index="<?= (int) $index ?>"></span>
                                <span><?= htmlspecialchars((string) $product['nome'], ENT_QUOTES, 'UTF-8') ?></span>
                                <strong><?= (int) $product['unidades'] ?></strong>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <aside id="productChartTooltip" class="product-chart-tooltip" role="status" aria-hidden="true">
                    <img class="product-chart-tooltip__image" alt="">
                    <div class="product-chart-tooltip__content">
                        <strong class="product-chart-tooltip__name"></strong>
                        <span class="product-chart-tooltip__quantity"></span>
                        <span class="product-chart-tooltip__share"></span>
                        <span class="product-chart-tooltip__unit"></span>
                        <span class="product-chart-tooltip__total"></span>
                    </div>
                </aside>
            <?php else: ?>
                <p class="product-chart-empty">Nenhum produto entregue neste período.</p>
            <?php endif; ?>
        </div>
    </section>

    <section class="panel products-panel" style="margin-top: 16px;">
        <div class="products-heading">
            <div>
                <h2 class="h5 mb-1">Produtos entregues por item</h2>
                <p class="report-muted mb-0"><?= count($products) ?> produto(s) vendido(s) no período</p>
            </div>
        </div>
        <?php if (!$products): ?>
            <p class="product-chart-empty">Nenhum registro encontrado para o período selecionado.</p>
        <?php else: ?>
            <div class="products-grid">
                <?php foreach ($products as $product):
                    $image = RelatorioPdfService::productImageSrc((string) ($product['imagem_url'] ?? ''));
                    $productDetails = trim(implode(' · ', array_filter([
                        (string) ($product['marca'] ?? ''),
                        (string) ($product['modelo'] ?? ''),
                    ])));
                ?>
                    <article class="sold-product-card">
                        <img src="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars((string) $product['nome'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy" onerror="this.onerror=null;this.src='<?= htmlspecialchars($fallbackProductImage, ENT_QUOTES, 'UTF-8') ?>'">
                        <div class="sold-product-card__body">
                            <h3><?= htmlspecialchars((string) $product['nome'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <p class="sold-product-card__details"><?= htmlspecialchars($productDetails !== '' ? $productDetails : 'Produto', ENT_QUOTES, 'UTF-8') ?></p>
                            <dl>
                                <div><dt>Quantidade</dt><dd><?= (int) $product['unidades'] ?></dd></div>
                                <div><dt>Participação</dt><dd><?= $totalSoldUnits > 0 ? number_format(((int) $product['unidades'] / $totalSoldUnits) * 100, 1, ',', '.') : '0,0' ?>%</dd></div>
                                <div><dt>Preço unitário médio</dt><dd><?= money($product['preco_unitario']) ?></dd></div>
                                <div><dt>Total vendido</dt><dd><?= money($product['faturamento']) ?></dd></div>
                            </dl>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- Histórico de Vendas -->
    <section class="panel mt-4">
        <h2 class="h5 mb-3">Histórico de Vendas</h2>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Pedidos</th>
                        <th>Faturamento</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($history)): ?>
                        <tr><td colspan="3" class="text-center text-muted py-3">Nenhum registro encontrado para este período.</td></tr>
                    <?php else: ?>
                        <?php foreach($history as $day): ?>
                            <tr>
                                <td><?= date('d/m/Y', strtotime($day['dia'])) ?></td>
                                <td><?= (int)$day['pedidos'] ?></td>
                                <td><?= money($day['faturamento']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

    <!-- ==================== RODAPÉ ==================== -->
    <?php require_once __DIR__ . '/../Funcionarios/DIR_HOME/Rodape.php'; ?>
<?php if ($products): ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        const chartProducts = <?= json_encode($chartProducts, JSON_THROW_ON_ERROR | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        const fallbackProductImage = <?= json_encode($fallbackProductImage, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        const chartColors = ['#8F5D20', '#F2AB3B', '#C98A48', '#4A260C', '#D9B07C', '#6B4A2F', '#A66B3F', '#E5C18A'];
        const chartTotal = chartProducts.reduce((total, product) => total + product.quantidade, 0);
        const tooltip = document.getElementById('productChartTooltip');
        const tooltipImage = tooltip.querySelector('.product-chart-tooltip__image');
        const moneyLabel = (value) => 'R$ ' + Number(value).toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        tooltipImage.onerror = () => {
            tooltipImage.onerror = null;
            tooltipImage.src = fallbackProductImage;
        };

        document.querySelectorAll('.product-legend-swatch').forEach((swatch, index) => {
            swatch.style.backgroundColor = chartColors[index % chartColors.length];
        });

        new Chart(document.getElementById('productSalesChart'), {
            type: 'pie',
            data: {
                labels: chartProducts.map((product) => product.nome),
                datasets: [{
                    data: chartProducts.map((product) => product.quantidade),
                    backgroundColor: chartProducts.map((product, index) => chartColors[index % chartColors.length]),
                    borderColor: '#fffaf4',
                    borderWidth: 3,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {display: false},
                    tooltip: {
                        enabled: false,
                        external(context) {
                            const chartTooltip = context.tooltip;
                            if (chartTooltip.opacity === 0 || !chartTooltip.dataPoints.length) {
                                tooltip.classList.remove('is-visible');
                                tooltip.setAttribute('aria-hidden', 'true');
                                return;
                            }
                            const product = chartProducts[chartTooltip.dataPoints[0].dataIndex];
                            tooltipImage.src = product.imagem;
                            tooltipImage.alt = 'Imagem de ' + product.nome;
                            tooltip.querySelector('.product-chart-tooltip__name').textContent = product.nome;
                            tooltip.querySelector('.product-chart-tooltip__quantity').textContent = 'Quantidade: ' + product.quantidade;
                            tooltip.querySelector('.product-chart-tooltip__share').textContent = 'Participação: ' + (chartTotal ? (product.quantidade / chartTotal * 100).toFixed(1) : '0.0') + '%';
                            tooltip.querySelector('.product-chart-tooltip__unit').textContent = 'Preço unitário médio: ' + moneyLabel(product.preco_unitario);
                            tooltip.querySelector('.product-chart-tooltip__total').textContent = 'Total vendido: ' + moneyLabel(product.faturamento);
                            tooltip.classList.add('is-visible');
                            tooltip.setAttribute('aria-hidden', 'false');
                            tooltip.style.left = '0px';
                            tooltip.style.top = '0px';

                            const chartRect = context.chart.canvas.getBoundingClientRect();
                            const box = tooltip.getBoundingClientRect();
                            let left = chartRect.left + chartTooltip.caretX + 14;
                            let top = chartRect.top + chartTooltip.caretY + 14;
                            if (left + box.width > window.innerWidth - 12) {
                                left = chartRect.left + chartTooltip.caretX - box.width - 14;
                            }
                            left = Math.max(12, Math.min(left, window.innerWidth - box.width - 12));
                            top = Math.max(12, Math.min(top, window.innerHeight - box.height - 12));
                            tooltip.style.left = left + 'px';
                            tooltip.style.top = top + 'px';
                        }
                    }
                }
            }
        });
    </script>
<?php endif; ?>
</body>
</html>