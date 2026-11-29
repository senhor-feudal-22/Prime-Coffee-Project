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

    RelatorioPdfService::salvarRelatorioSnapshot($conn, $start, $end, (int)($_SESSION['id'] ?? 0), 'financeiro');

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

    // Produtos Mais Vendidos no Período
    $productsStmt = $conn->prepare("
        SELECT 
            p.nome, 
            SUM(i.QUANTIDADE) AS unidades, 
            SUM(i.SUBTOTAL) AS faturamento 
        FROM ITEM_PEDIDO i 
        JOIN pedidos ped ON ped.id = i.ID_PEDIDO
        JOIN produtos p ON p.id = i.ID_PRODUTO 
        WHERE i.DATA_PEDIDO BETWEEN ? AND ?
        AND LOWER(TRIM(ped.status)) = 'entregue'
        GROUP BY i.ID_PRODUTO, p.nome 
        ORDER BY unidades DESC 
        LIMIT 10
    ");
    $productsStmt->execute([$startDate, $endDate]);
    $products = $productsStmt->fetchAll(PDO::FETCH_ASSOC);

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
    </style>
    <link rel="stylesheet" href="/ProgramaTCC/css/page_animation.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/page_animation.css') ?>">
    <link rel="stylesheet" href="/ProgramaTCC/css/employee_product_links.css">
    <link rel="stylesheet" href="/ProgramaTCC/css/prime-coffee-internal.css">
</head>
<body>

<?php include_once __DIR__ . '/../Funcionarios/DIR_HOME/UL_GRAFICO.php'; ?>

<main class="report">
    <h1>Relatórios Financeiros e Gerenciais</h1>

    <!-- Filtro de Datas -->
    <form class="panel row g-3 mb-4" method="get">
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
        </div>
    </form>
    <div class="d-flex justify-content-end mb-3">
        <a href="../Funcionarios/downloads_pdf/historico_downloads.php" class="btn btn-outline-light">Histórico</a>
    </div>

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

    <!-- Grid de Estoque e Produtos Mais Vendidos -->
    <section class="grid">
        <div class="panel">
            <h2 class="h5 mb-3">Indicadores de Estoque</h2>
            <p>Produtos cadastrados: <strong><?= (int)$stock['produtos'] ?></strong></p>
            <p>Unidades disponíveis: <strong><?= (int)$stock['unidades'] ?></strong></p>
            <p>Estoque baixo: <strong class="text-warning"><?= (int)$stock['estoque_baixo'] ?></strong></p>
            <p>Esgotados: <strong class="text-danger"><?= (int)$stock['esgotados'] ?></strong></p>
            <p class="mb-0">Cancelados no período: <strong><?= (int)$metrics['cancelados'] ?></strong></p>
        </div>

        <div class="panel">
            <h2 class="h5 mb-3">Produtos Entregues por Item</h2>
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th>Unidades entregues</th>
                            <th>Faturamento líquido</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($products)): ?>
                            <tr><td colspan="3" class="text-center text-muted py-3">Nenhum registro encontrado.</td></tr>
                        <?php else: ?>
                            <?php foreach($products as $product): ?>
                                <tr>
                                    <td><?= htmlspecialchars($product['nome']) ?></td>
                                    <td><?= (int)$product['unidades'] ?></td>
                                    <td><?= money($product['faturamento']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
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
</body>
</html>