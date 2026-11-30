<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['cargo'] ?? '')) { echo '<p>Acesso negado. Faça login como funcionário/dono.</p>'; exit; }
require_once __DIR__ . '/../../sql/conecta.php';
require_once __DIR__ . '/../Clientes/Processos/payment_security.php';
require_once __DIR__ . '/../Funcionarios/AbaFuncionarios/order_items.php';
$csrfToken = payment_session_token();
$canCancelOrders = in_array(strtolower(trim((string) ($_SESSION['cargo'] ?? ''))), ['gerente', 'owner', 'dono'], true);

$expected_statuses = ['A Caminho','Cancelado','Em Preparo','Entregue','Aguardando Aprovação'];
$paymentStatuses = ['pendente', 'iniciando', 'aguardando', 'pago', 'falhou', 'na_entrega', 'reembolso_pendente', 'reembolso_parcial', 'estornado'];
$status_map = [
    'a caminho' => 'A Caminho',
    'em entrega' => 'A Caminho',
    'cancelado' => 'Cancelado',
    'em preparo' => 'Em Preparo',
    'entregue' => 'Entregue',
    'aguardando aprovacao' => 'Aguardando Aprovação',
    'pendente' => 'Aguardando Aprovação'
];

function normalize_order_status($status) {
    $status = strtolower(trim((string)$status));
    $status = str_replace(['_', '-'], ' ', $status);
    $status = preg_replace('/\s+/', ' ', $status);
    $transliterated = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $status);
    return $transliterated !== false ? $transliterated : $status;
}

$stmt = $conn->query("SELECT status, COUNT(*) AS cnt FROM pedidos GROUP BY status");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
$status_counts = array_fill_keys($expected_statuses, 0);
foreach($rows as $r){
    $normalized_status = normalize_order_status($r['status']);
    if (isset($status_map[$normalized_status])) {
        $canonical_status = $status_map[$normalized_status];
        $status_counts[$canonical_status] += (int)$r['cnt'];
    }
}
$total_orders = (int)$conn->query("SELECT COUNT(*) FROM pedidos")->fetchColumn();
$stmt = $conn->prepare("SELECT COALESCE(SUM(total_pedido),0) AS total FROM pedidos WHERE DATE(data_pedido) = ? AND status = 'Entregue'");
$stmt->execute([date('Y-m-d')]); $total_vendas = $stmt->fetchColumn();
$produtos_ativos = $conn->query("SELECT COUNT(*) FROM produtos")->fetchColumn();
$where = []; $params = [];
if (!empty($_GET['status'])) { $where[] = 'status = ?'; $params[] = $_GET['status']; }
if (!empty($_GET['start'])) { $where[] = 'DATE(data_pedido) >= ?'; $params[] = $_GET['start']; }
if (!empty($_GET['end'])) { $where[] = 'DATE(data_pedido) <= ?'; $params[] = $_GET['end']; }
if (is_string($_GET['pagamento'] ?? null) && in_array($_GET['pagamento'], $paymentStatuses, true)) {
    $where[] = 'status_pagamento = ?';
    $params[] = $_GET['pagamento'];
}
$stmt = $conn->prepare('SELECT * FROM pedidos '.($where ? 'WHERE '.implode(' AND ', $where) : '').' ORDER BY data_pedido DESC');
$stmt->execute($params); $pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);
$orderItemsByOrder = fetch_employee_order_items($conn, $pedidos);
$qtd = count($pedidos);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grafico - Dono | Prime Coffee</title>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<style>
    /* ==========================================================
        VARIÁVEIS DE DESIGN SYSTEM (MODERNAS)
       ========================================================== */
    :root {
        --marrom:           #8F5D20;
        --marrom-escuro:    #4E3113;
        --caramelo:         #F2AB3B;
        --caramelo-claro:   #FDF9F2;
        --sucesso:          #10B981;
        --sucesso-bg:       #D1FAE5;
        --erro:             #EF4444;
        --erro-bg:          #FEE2E2;
        --status-pendente:  #F59E0B;
        --pendente-bg:      #FEF3C7;
        --info-bg:          #E0E7FF;
        --info:             #6366F1;
        
        --bg:               #F3F4F6;
        --bg-card:          #FFFFFF;
        --borda:            #E5E7EB;
        --texto:            #1F2937;
        --texto-fraco:      #6B7280;
        --raio:             12px;
        --sombra-suave:     0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        --sombra-hover:     0 10px 15px -3px rgba(0, 0, 0, 0.08), 0 4px 6px -2px rgba(0, 0, 0, 0.04);
    }

    /* ==========================================================
        RESET & BASE
       ========================================================== */
    *, *::before, *::after {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    html, body {
        height: 100%;
    }

    body {
        font-family: Arial, sans-serif;
        color: #3A230D;
        background: rgb(74, 38, 12);
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        -webkit-font-smoothing: antialiased;
    }

    a { color: var(--marrom); text-decoration: none; }
    a:hover { text-decoration: underline; }

    /* ==========================================================
        CABEÇALHO
       ========================================================== */
    .cabecalho {
        position: sticky;
        top: 0;
        width: 100%;
        background: var(--marrom-escuro);
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        z-index: 1000;
    }

    .cabecalho nav {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .menu-navegacao {
        list-style: none;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 25px;
        flex-wrap: wrap;
    }

    .menu-navegacao img { height: 50px; width: auto; margin-right: 12px; }

    .menu-navegacao li a {
        color: #fff;
        text-decoration: none;
        font-weight: 500;
        font-size: 14px;
        padding: 8px 14px;
        border-radius: 6px;
        transition: all 0.2s ease;
    }

    .menu-navegacao li a:hover {
        background: rgba(255, 255, 255, 0.1);
        color: var(--caramelo);
    }

    /* ==========================================================
        PÁGINA PRINCIPAL
       ========================================================== */
    .pagina {
        flex: 1;
        padding: 32px 20px;
        max-width: 1200px;
        margin: 0 auto;
        width: 100%;
    }

    .pagina h2 {
        font-size: 24px;
        font-weight: 700;
        color: #fff;
        margin-bottom: 24px;
        letter-spacing: -0.5px;
    }

    /* ==========================================================
        CARDS DE RESUMO (ESTATÍSTICAS)
       ========================================================== */
    .Graficos-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
        gap: 16px;
        margin-bottom: 28px;
    }

    .card-stat {
        background: var(--bg-card);
        border: 1px solid var(--borda);
        border-radius: var(--raio);
        padding: 20px;
        box-shadow: var(--sombra-suave);
        transition: all 0.2s ease;
    }

    .card-stat:hover {
        box-shadow: var(--sombra-hover);
        transform: translateY(-2px);
        border-color: var(--caramelo);
    }

    .card-stat h6 {
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--texto-fraco);
        margin-bottom: 8px;
    }

    .card-stat .value {
        font-size: 26px;
        font-weight: 700;
        color: var(--texto);
        line-height: 1.1;
    }

    .card-stat .sub {
        font-size: 12px;
        color: var(--texto-fraco);
        margin-top: 6px;
        font-weight: 500;
    }

    /* ==========================================================
        GRÁFICO
       ========================================================== */
    .dashboard-chart {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 24px;
        align-items: center;
        background: var(--bg-card);
        border: 1px solid var(--borda);
        border-radius: var(--raio);
        padding: 24px;
        margin-bottom: 28px;
        box-shadow: var(--sombra-suave);
    }

    .chart-card {
        position: relative;
        min-height: 220px;
    }

    .chart-legend { padding: 8px 0; display: flex; flex-direction: column; gap: 8px; }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 12px;
        font-size: 13px;
        font-weight: 500;
        color: var(--texto);
        background: #F9FAFB;
        border-radius: 8px;
        border: 1px solid var(--borda);
    }

    .legend-swatch {
        display: inline-block;
        width: 12px;
        height: 12px;
        border-radius: 4px;
        flex-shrink: 0;
    }

    /* ==========================================================
        CONTAINER DA LISTA DE PEDIDOS
       ========================================================== */
    .card-pedidos {
        background: var(--bg-card);
        border: 1px solid var(--borda);
        border-radius: var(--raio);
        box-shadow: var(--sombra-suave);
        padding: 24px;
    }

    .card-pedidos h5 {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 20px;
        color: var(--texto);
    }

    /* Filtros Modernos */
    .filtros {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: flex-end;
        margin-bottom: 24px;
        background: #F9FAFB;
        padding: 16px;
        border-radius: var(--raio);
        border: 1px solid var(--borda);
    }

    .filtro-item { flex: 1 1 180px; min-width: 150px; }

    .filtro-item input,
    .filtro-item select {
        width: 100%;
        padding: 10px 14px;
        font-size: 13px;
        border: 1px solid var(--borda);
        border-radius: 8px;
        background: #FFFFFF;
        color: var(--texto);
        font-family: Arial, sans-serif;
        transition: all 0.2s ease;
    }

    .filtro-item input:focus,
    .filtro-item select:focus {
        outline: none;
        border-color: var(--marrom);
        box-shadow: 0 0 0 3px rgba(143,93,32,0.15);
    }

    .btn-filtrar {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 24px;
        font-size: 13px;
        font-weight: 600;
        border: none;
        border-radius: 8px;
        background: var(--marrom);
        color: #fff;
        cursor: pointer;
        transition: background 0.2s;
        height: 41px;
    }

    .btn-filtrar:hover { background: var(--marrom-escuro); }

    /* ==========================================================
        BADGES DE STATUS (MODERNAS COM CORES SUAVES)
       ========================================================== */
    .badge-status {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 9999px;
        font-size: 15px;
        font-weight: 600;
        letter-spacing: 0.2px;
        white-space: nowrap;
    }

    /* Classes de Status padronizadas */
    .status-entregue { background: var(--sucesso-bg); color: var(--sucesso); }
    .status-cancelado { background: var(--erro-bg); color: var(--erro); }
    .status-preparo, .status-caminho, .status-aprovacao { background: var(--pendente-bg); color: var(--status-pendente); }

    /* ==========================================================
        BOTÕES DE AÇÃO
       ========================================================== */
    .btn-acao {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 600;
        border: 1px solid var(--borda);
        border-radius: 6px;
        background: #F9FAFB;
        color: var(--texto);
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-acao:hover { background: var(--borda); color: var(--marrom-escuro); }

    .btn-cancelar {
        background: var(--erro-bg);
        color: var(--erro);
        border-color: #FCA5A5;
    }

    .btn-cancelar:hover { background: var(--erro); color: #fff; }

    /* ==========================================================
        NOVO GRID DE CARDS MODERNO PARA OS PEDIDOS
       ========================================================== */
    .pedidos-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 16px;
    }

    .pedido-card {
        background: #FFFFFF;
        border: 1px solid var(--borda);
        border-radius: var(--raio);
        padding: 16px 20px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        box-shadow: var(--sombra-suave);
        transition: all 0.2s ease;
        position: relative;
        overflow: hidden;
    }

    .pedido-card:hover {
        box-shadow: var(--sombra-hover);
        transform: translateY(-2px);
        border-color: var(--caramelo);
    }

    .pedido-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .pedido-id {
        font-size: 13px;
        font-weight: 700;
        color: var(--texto-fraco);
        background: #F3F4F6;
        padding: 2px 8px;
        border-radius: 4px;
    }

    .pedido-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .pedido-itens {
        margin-top: 8px;
        padding: 9px;
        border: 1px solid #eadfce;
        border-radius: 9px;
        background: #fffaf4;
    }

    .pedido-itens-titulo {
        color: #705c4c;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .6px;
        text-transform: uppercase;
    }

    .pedido-itens-lista {
        max-height: 190px;
        overflow: auto;
        list-style: none;
        margin: 5px 0 0;
        padding: 0;
    }

    .pedido-itens-lista li + li {
        margin-top: 7px;
        padding-top: 7px;
        border-top: 1px solid #e8e0d9;
    }

    .pedido-item-linha { display: flex; align-items: center; gap: 8px; }
    .pedido-item-imagem {
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        border-radius: 8px;
        background: #f3eadf;
        object-fit: cover;
    }
    .pedido-item-info { min-width: 0; }
    .pedido-item-nome {
        display: block;
        color: #3a230d;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.35;
    }
    .pedido-item-preco,
    .pedido-itens--empty {
        display: block;
        margin-top: 3px;
        color: #705c4c;
        font-size: 11px;
        line-height: 1.4;
    }

    .pedido-cliente {
        font-size: 15px;
        font-weight: 600;
        color: var(--texto);
    }

    .pedido-meta {
        font-size: 16px;
        font-weight: 700;
        color: var(--marrom);
    }

    .pedido-pagamento {
        color: var(--texto-fraco);
        font-size: 12px;
        line-height: 1.4;
    }

    .pedido-card-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: auto;
        padding-top: 12px;
        border-top: 1px solid var(--borda);
    }

    .pedido-data {
        font-size: 15px;
        color: var(--texto-fraco);
    }

    .pedido-acoes {
        display: flex;
        gap: 8px;
    }

    /* ==========================================================
        RESPONSIVO
       ========================================================== */
    @media (max-width: 768px) {
        .dashboard-chart {
            grid-template-columns: 1fr;
        }
        .Graficos-container {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 480px) {
        .Graficos-container {
            grid-template-columns: 1fr;
        }
    }
</style>
    <link rel="stylesheet" href="/ProgramaTCC/css/page_animation.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/page_animation.css') ?>">
    <link rel="stylesheet" href="/ProgramaTCC/css/employee_product_links.css">
    <link rel="stylesheet" href="/ProgramaTCC/css/prime-coffee-internal.css">
</head>
<body>

    <!-- ==================== CABEÇALHO ==================== -->
    <?php require_once __DIR__ . '/../Funcionarios/DIR_HOME/UL_GRAFICO.php'; ?>

    <!-- ==================== CONTEÚDO ==================== -->
    <main class="pagina">
        <h2>Grafico — Dono</h2>

        <!-- CARDS DE RESUMO -->
        <div class="Graficos-container">
            <div class="card-stat">
                <h6>Total de pedidos</h6>
                <div class="value"><?= (int)$total_orders ?></div>
                <div class="sub">Pedidos registrados</div>
            </div>
            <div class="card-stat">
                <h6>Entregues</h6>
                <div class="value"><?= (int)($status_counts['Entregue'] ?? 0) ?></div>
                <div class="sub"><?= $total_orders>0 ? round((($status_counts['Entregue'] ?? 0)/$total_orders)*100,1)."%" : '0%' ?></div>
            </div>
            <div class="card-stat">
                <h6>Em Preparo</h6>
                <div class="value"><?= (int)($status_counts['Em Preparo'] ?? 0) ?></div>
                <div class="sub"><?= $total_orders>0 ? round((($status_counts['Em Preparo'] ?? 0)/$total_orders)*100,1)."%" : '0%' ?></div>
            </div>
            <div class="card-stat">
                <h6>A Caminho</h6>
                <div class="value"><?= (int)($status_counts['A Caminho'] ?? 0) ?></div>
                <div class="sub"><?= $total_orders>0 ? round((($status_counts['A Caminho'] ?? 0)/$total_orders)*100,1)."%" : '0%' ?></div>
            </div>
            <div class="card-stat">
                <h6>Cancelados</h6>
                <div class="value"><?= (int)($status_counts['Cancelado'] ?? 0) ?></div>
                <div class="sub"><?= $total_orders>0 ? round((($status_counts['Cancelado'] ?? 0)/$total_orders)*100,1)."%" : '0%' ?></div>
            </div>
            <div class="card-stat">
                <h6>Aguardando Aprovação</h6>
                <div class="value"><?= (int)($status_counts['Aguardando Aprovação'] ?? 0) ?></div>
                <div class="sub"><?= $total_orders>0 ? round((($status_counts['Aguardando Aprovação'] ?? 0)/$total_orders)*100,1)."%" : '0%' ?></div>
            </div>
        </div>

        <!-- GRÁFICO -->
        <div class="dashboard-chart">
            <div class="chart-card">
                <canvas id="statusChart" aria-label="Distribuição de pedidos por status" role="img"></canvas>
            </div>
            <div class="chart-legend">
                <?php foreach($expected_statuses as $s): ?>
                    <div class="legend-item">
                        <span class="legend-swatch" style="background: <?= ($s==='Entregue'? 'var(--sucesso)' : ($s==='Cancelado'? 'var(--erro)' : ($s==='Em Preparo'? 'var(--status-pendente)' : 'var(--caramelo)'))) ?>;"></span>
                        <div><?= htmlspecialchars($s) ?> — <strong><?= (int)($status_counts[$s] ?? 0) ?></strong> (<?= $total_orders>0 ? round((($status_counts[$s] ?? 0)/$total_orders)*100,1)."%" : '0%' ?>)</div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- LISTA DE PEDIDOS EM CARDS MODERNOS -->
        <div class="card-pedidos">
            <h5>Lista de Pedidos (<?= $qtd ?>)</h5>

            <!-- FILTROS -->
            <form class="filtros" method="get">
                <div class="filtro-item">
                    <input type="date" name="start" aria-label="Data inicial" value="<?= htmlspecialchars($_GET['start'] ?? '') ?>">
                </div>
                <div class="filtro-item">
                    <input type="date" name="end" aria-label="Data final" value="<?= htmlspecialchars($_GET['end'] ?? '') ?>">
                </div>
                <div class="filtro-item">
                    <select name="status">
                        <option value="">Todos os Status</option>
                        <?php foreach(['Aguardando Aprovação','Em Preparo','A Caminho','Entregue','Cancelado'] as $s): ?>
                            <option value="<?= htmlspecialchars($s, ENT_QUOTES, 'UTF-8') ?>" <?= (($_GET['status'] ?? '')===$s) ? 'selected' : '' ?>><?= htmlspecialchars($s, ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="filtro-item">
                    <select name="pagamento" aria-label="Status do pagamento">
                        <option value="">Todos os pagamentos</option>
                        <?php foreach ($paymentStatuses as $paymentStatus): ?>
                            <option value="<?= htmlspecialchars($paymentStatus, ENT_QUOTES, 'UTF-8') ?>" <?= (($_GET['pagamento'] ?? '') === $paymentStatus) ? 'selected' : '' ?>>
                                <?= htmlspecialchars(payment_status_label($paymentStatus), ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="filtro-item">
                    <button type="submit" class="btn-filtrar">Filtrar</button>
                    <a href="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>" class="btn-filtrar">Reset</a>
                </div>
            </form>

            <!-- GRID DE CARDS MODERNO -->
            <div class="pedidos-grid">
                <?php foreach($pedidos as $p): ?>
                    <?php
                        $st = $p['status'];
                        $badgeClass = ($st === 'Entregue') ? 'status-entregue' : (($st === 'Cancelado') ? 'status-cancelado' : 'status-preparo');
                    ?>
                    <div class="pedido-card">
                        <div class="pedido-card-top">
                            <span class="pedido-id">#<?= $p['id'] ?></span>
                            <span class="badge-status <?= $badgeClass ?>">
                                <?= htmlspecialchars($st) ?>
                            </span>
                        </div>
                        <div class="pedido-info">
                            <span class="pedido-cliente"><?= htmlspecialchars($p['cliente_nome']) ?></span>
                            <span class="pedido-meta">R$ <?= number_format($p['total_pedido'], 2, ',', '.') ?></span>
                            <span class="pedido-pagamento">
                                <?= htmlspecialchars((string) ($p['forma_pagamento'] ?? ''), ENT_QUOTES, 'UTF-8') ?> ·
                                <?= htmlspecialchars(payment_status_label((string) ($p['status_pagamento'] ?? '')), ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </div>
                        <?php render_employee_order_items($orderItemsByOrder[(int) $p['id']] ?? []); ?>
                        <div class="pedido-card-bottom">
                            <span class="pedido-data"><?= $p['data_pedido'] ?></span>
                            <div class="pedido-acoes">
                                <?php if($canCancelOrders && $p['status'] !== 'Entregue' && $p['status'] !== 'Cancelado' && $p['status'] !== 'Solicitou Cancelamento' && !in_array($p['status_pagamento'], ['pago', 'reembolso_pendente', 'reembolso_parcial'], true)): ?>
                                    <button class="btn-acao btn-cancelar" onclick="cancelOrder(<?= $p['id'] ?>)">Cancelar</button>
                                <!-gateway Não Funcionando-!>
                                    <!--  elseif($canCancelOrders ?? in_array($p[?status_pagamento?], [?pago?, ?reembolso_pendente?, ?reembolso_parcial?], true) ?? $p[?status?] !== ?Entregue? ?? $p[?status?] !== ?Cancelado?): -->
                                    <!-- <span>Estorno no gateway antes do cancelamento</span> -->
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>

    <!-- ==================== RODAPÉ ==================== -->
    <?php require_once __DIR__ . '/../Funcionarios/DIR_HOME/Rodape.php'; ?>

    <!-- ==================== SCRIPTS ==================== -->
    <script>
        const managerCsrfToken = <?= json_encode($csrfToken, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

        function viewDetails(id){
            fetch('../public/get_order_details.php?id='+id)
                .then(r => r.text())
                .then(html => {
                    document.getElementById('orderDetailBody').innerHTML = html;
                    var m = new bootstrap.Modal(document.getElementById('orderModal'));
                    m.show();
                });
        }

        function cancelOrder(id){
            if(!confirm('Deseja realmente cancelar este pedido?')) return;
            const reason = prompt('Informe o motivo do cancelamento:');
            if (reason === null) return;
            if (!reason.trim()) {
                alert('O motivo é obrigatório.');
                return;
            }
            const body = new URLSearchParams();
            body.set('id', String(id));
            body.set('csrf_token', managerCsrfToken);
            body.set('motivo', reason.trim());
            fetch('cancel_order.php', {
                method: 'POST',
                headers: {'Content-Type':'application/x-www-form-urlencoded'},
                body: body.toString()
            })
            .then(r => r.json())
            .then(d => {
                if(d.ok) location.reload();
                else alert(d.error || 'Erro ao cancelar o pedido.');
            });
        }
    </script>

    <script>
    (function(){
        const labels    = <?= json_encode($expected_statuses) ?>;
        const dataVals  = <?= json_encode(array_map(function($s) use($status_counts){ return (int)($status_counts[$s] ?? 0); }, $expected_statuses)) ?>;
        const total     = <?= (int)$total_orders ?>;

        const palette = getComputedStyle(document.documentElement);
        const colors = labels.map(l => {
            if (l === 'Entregue')   return palette.getPropertyValue('--cream-dark').trim();
            if (l === 'Cancelado')  return palette.getPropertyValue('--marrom-escuro').trim();
            if (l === 'Em Preparo') return palette.getPropertyValue('--caramelo').trim();
            if (l === 'A Caminho')  return palette.getPropertyValue('--caramelo-medio').trim();
            return palette.getPropertyValue('--cafe-profundo').trim();
        });

        const canvas = document.getElementById('statusChart');
        if (!canvas) return;

        canvas.parentElement.style.minHeight = '260px';

        new Chart(canvas.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: dataVals,
                    backgroundColor: colors,
                    borderColor: palette.getPropertyValue('--card-bg').trim(),
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(ctx){
                                const v = ctx.parsed;
                                const pct = total > 0 ? ((v / total * 100).toFixed(1)) + '%' : '0%';
                                return ctx.label + ': ' + v + ' (' + pct + ')';
                            }
                        }
                    }
                }
            }
        });
    })();
    </script>

</body>
</html>