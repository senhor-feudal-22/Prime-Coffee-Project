<?php
declare(strict_types=1);
session_start();
if (strtolower(trim((string) ($_SESSION['cargo'] ?? ''))) !== 'gerente') {
    http_response_code(403);
    exit('Acesso restrito ao gerente.');
}

require_once __DIR__ . '/../../../sql/conecta.php';
require_once __DIR__ . '/../../Clientes/Processos/payment_security.php';
require_once __DIR__ . '/../../Clientes/Processos/pix_manual_config.php';

$allowedStatuses = ['Aguardando Aprovação', 'Em Preparo', 'A Caminho', 'Entregue', 'Solicitou Cancelamento', 'Cancelado'];
$allowedPayments = ['pendente', 'iniciando', 'aguardando', 'pago', 'falhou', 'na_entrega', 'reembolso_pendente', 'reembolso_parcial', 'estornado'];
$statusFilter = is_string($_GET['status'] ?? null) ? trim($_GET['status']) : '';
$paymentFilter = is_string($_GET['pagamento'] ?? null) ? trim($_GET['pagamento']) : '';
$conditions = [];
$params = [];
if (in_array($statusFilter, $allowedStatuses, true)) {
    $conditions[] = 'status = ?';
    $params[] = $statusFilter;
} else {
    $statusFilter = '';
}
if (in_array($paymentFilter, $allowedPayments, true)) {
    $conditions[] = 'status_pagamento = ?';
    $params[] = $paymentFilter;
} else {
    $paymentFilter = '';
}
$where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';
$stmt = $conn->prepare("SELECT id, cliente_nome, forma_pagamento, total_pedido, data_pedido, status, status_pagamento, hyperswitch_payment_id FROM pedidos $where ORDER BY data_pedido DESC LIMIT 100");
$stmt->execute($params);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
$metrics = $conn->query("SELECT COUNT(*) AS total_pedidos, SUM(LOWER(status_pagamento) IN ('pendente', 'iniciando', 'aguardando', 'aguardando pagamento', 'falhou')) AS pagamentos_pendentes, SUM(LOWER(status_pagamento) = 'pago') AS pagos, SUM(status = 'Entregue') AS entregues FROM pedidos")->fetch(PDO::FETCH_ASSOC);
$csrfToken = payment_session_token();
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestão de pedidos | Prime Coffee</title>
    <style>
        :root{--coffee:#4a260c;--brown:#8f5d20;--amber:#f2ab3b;--cream:#fdfaf6;--bg:#211107;--panel:#321b0d;--border:#70451f;--text-soft:#d3bda5;--text-label:#e5d7c8}
        *{box-sizing:border-box}
        body{margin:0;background:var(--bg);color:var(--cream);font:15px/1.4 Arial,sans-serif}
        main{width:100%;max-width:1320px;margin:104px auto 48px;padding:0 24px}
        h1{color:var(--amber);margin:0 0 8px;font-size:clamp(1.8rem,2.5vw,2.2rem)}
        .sub{color:var(--text-soft);margin:0;max-width:70ch;line-height:1.5}

        .metrics{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px;margin:24px 0 20px}
        .metric,.panel{border:1px solid var(--border);border-radius:14px;background:var(--panel)}
        .metric{padding:18px 20px;min-height:108px;display:flex;flex-direction:column;justify-content:space-between;gap:8px}
        .metric strong{display:block;color:var(--amber);font-size:1.75rem;line-height:1.1;margin-top:4px}

        .panel{padding:20px}
        .filters{display:flex;flex-wrap:wrap;gap:12px 14px;align-items:flex-end;margin:4px 0 18px}
        .filters label{display:grid;gap:6px;color:var(--text-label);font-size:14px;font-weight:600}
        .filters select{
            min-width:210px;height:44px;padding:10px 12px;
            border:1px solid var(--brown);border-radius:8px;
            background:var(--bg);color:var(--cream);font:inherit;
        }
        .filters select:focus-visible,
        button:focus-visible,
        .button:focus-visible{
            outline:2px solid var(--amber);
            outline-offset:2px;
        }
        button,.button{
            display:inline-flex;align-items:center;justify-content:center;
            min-height:44px;padding:10px 16px;
            border:1px solid transparent;border-radius:8px;
            background:var(--amber);color:#281306;
            font:inherit;font-weight:700;line-height:1.2;
            cursor:pointer;text-decoration:none;white-space:nowrap;
            transition:filter .15s ease,transform .15s ease;
        }
        button:hover,.button:hover{filter:brightness(1.05)}
        button:active,.button:active{transform:translateY(1px)}

        .table-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch;border-radius:10px}
        .table{width:100%;border-collapse:separate;border-spacing:0;min-width:1180px;table-layout:fixed}
        th,td{padding:14px 12px;text-align:left;border-bottom:1px solid var(--border);vertical-align:middle}
        th{color:var(--amber);font-size:13px;letter-spacing:.02em;text-transform:none;white-space:nowrap;background:rgba(33,17,7,.35)}
        tbody tr:hover td{background:rgba(242,171,59,.03)}
        tbody tr:last-child td{border-bottom:0}

        .table th:nth-child(1),.table td:nth-child(1),
        .table th:nth-child(2),.table td:nth-child(2),
        .table th:nth-child(3),.table td:nth-child(3),
        .table th:nth-child(5),.table td:nth-child(5),
        .table th:nth-child(6),.table td:nth-child(6){white-space:nowrap}
        .table td:nth-child(4){min-width:170px}
        .table td:nth-child(4) small{display:inline-block;margin-top:4px;color:var(--text-soft);line-height:1.3}

        .badge{
            display:inline-flex;align-items:center;
            padding:5px 10px;border-radius:999px;
            background:#603813;color:var(--cream);
            font-size:13px;font-weight:600;line-height:1.2;
            white-space:nowrap;
        }
        .actions{
            display:flex;align-items:flex-start;align-content:flex-start;
            flex-direction:column;justify-content:center;gap:8px;
            width:100%;min-width:0;
        }
        .actions button,.actions .button{min-height:40px;padding:8px 12px;font-size:14px}
        .actions .badge{
            display:block;
            max-width:280px;
            padding:8px 10px;
            border-radius:10px;
            white-space:normal;
            line-height:1.35;
            font-weight:600;
            background:#5a3416;
        }
        .cancel{background:#a33d2e;color:#fff;border-color:#a33d2e}
        .cancel:hover{filter:brightness(1.08)}
        .empty{text-align:center;padding:36px 16px;color:var(--text-soft);white-space:normal}

        @media (max-width:1024px){
            .metrics{grid-template-columns:repeat(2,minmax(0,1fr))}
            .panel{padding:18px}
        }
        @media (max-width:640px){
            main{margin:96px auto 32px;padding:0 16px}
            .metrics{grid-template-columns:1fr;gap:12px}
            .metric{min-height:auto}
            .filters{flex-direction:column;align-items:stretch}
            .filters label{width:100%}
            .filters select, .filters button, .filters .button{width:100%;min-width:0}
            .panel{padding:14px}
        }
    </style>
    <link rel="stylesheet" href="/ProgramaTCC/css/prime-coffee-internal.css">
</head>
<body>
<?php include_once __DIR__ . '/../DIR_HOME/UL_GRAFICO.php'; ?>
<main>
    <h1>Gestão de pedidos</h1>
    <p class="sub">Acompanhe pedidos e pagamentos em tempo real. Pedidos digitais (Online ou PIX Manual) só podem ser aprovados após confirmação do pagamento.</p>
    <section class="metrics" aria-label="Resumo operacional">
        <div class="metric">Pedidos registrados<strong><?= (int) ($metrics['total_pedidos'] ?? 0) ?></strong></div>
        <div class="metric">Pagamentos pendentes<strong><?= (int) ($metrics['pagamentos_pendentes'] ?? 0) ?></strong></div>
        <div class="metric">Pagamentos confirmados<strong><?= (int) ($metrics['pagos'] ?? 0) ?></strong></div>
        <div class="metric">Entregues<strong><?= (int) ($metrics['entregues'] ?? 0) ?></strong></div>
    </section>
    <section class="panel">
        <form class="filters" method="get">
            <label>Status do pedido
                <select name="status">
                    <option value="">Todos</option>
                    <?php foreach ($allowedStatuses as $status): ?>
                        <option value="<?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>" <?= $statusFilter === $status ? 'selected' : '' ?>><?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Status do pagamento
                <select name="pagamento">
                    <option value="">Todos</option>
                    <?php foreach ($allowedPayments as $payment): ?>
                        <option value="<?= htmlspecialchars($payment, ENT_QUOTES, 'UTF-8') ?>" <?= $paymentFilter === $payment ? 'selected' : '' ?>><?= htmlspecialchars($payment, ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <button type="submit">Filtrar</button>
            <a class="button" href="/ProgramaTCC/Cafeteria/produto/index.php">Produtos e estoque</a>
            <a class="button" href="/ProgramaTCC/Cafeteria/produto/GraficoPizza.php">Relatórios</a>
        </form>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Pedido</th><th>Cliente</th><th>Valor</th><th>Pagamento</th><th>Status do pedido</th><th>Data</th><th>Ações</th></tr></thead>
                <tbody>
                <?php foreach ($orders as $order): ?>
                    <?php
                        $statusPagAtual = strtolower(trim((string) ($order['status_pagamento'] ?? '')));
                        $statusPedidoLabel = order_status_label((string) ($order['status'] ?? ''));
                    ?>
                    <tr>
                        <td>#<?= (int) $order['id'] ?></td>
                        <td><?= htmlspecialchars($order['cliente_nome'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>R$ <?= number_format((float) $order['total_pedido'], 2, ',', '.') ?></td>
                        <td>
                            <span class="badge"><?= htmlspecialchars(payment_status_label((string) $order['status_pagamento']), ENT_QUOTES, 'UTF-8') ?></span><br>
                            <small><?= htmlspecialchars((string) $order['forma_pagamento'], ENT_QUOTES, 'UTF-8') ?></small>
                        </td>
                        <td><?= htmlspecialchars($statusPedidoLabel, ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars(date('d/m/Y H:i', strtotime($order['data_pedido'])), ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="actions">
                            <?php if ($statusPedidoLabel === 'Concluído'): ?>
                                <span class="badge" role="status">Produto entregue</span>
                            <?php endif; ?>
                            <?php if ($order['forma_pagamento'] === PIX_MANUAL_METHOD && $statusPagAtual !== 'pago' && !in_array($order['status'], ['Cancelado', 'Entregue'], true)): ?>
                                <button type="button" onclick="confirmPixPayment(<?= (int) $order['id'] ?>)">Confirmar pagamento (baixa manual)</button>
                            <?php endif; ?>
                            <?php if ($order['status'] === 'Aguardando Aprovação' && ($statusPagAtual === 'pago' || $order['forma_pagamento'] === 'Dinheiro')): ?>
                                <button type="button" onclick="updateOrder(<?= (int) $order['id'] ?>, 'aprovar')">Aprovar</button>
                            <?php endif; ?>
                            <?php if (!in_array($order['status'], ['Cancelado', 'Entregue', 'Solicitou Cancelamento'], true) && !in_array($statusPagAtual, ['pago', 'reembolso_pendente', 'reembolso_parcial'], true)): ?>
                                <button type="button" class="cancel" onclick="cancelOrder(<?= (int) $order['id'] ?>)">Cancelar</button>
                            <?php elseif (in_array($statusPagAtual, ['pago', 'reembolso_pendente', 'reembolso_parcial'], true) && !in_array($order['status'], ['Cancelado', 'Entregue'], true)): ?>
                                <span class="badge"><?= $statusPagAtual === 'reembolso_pendente' ? 'Aguardando estorno' : ($statusPagAtual === 'reembolso_parcial' ? 'Estorno parcial; pedido não pode ser cancelado' : ($order['forma_pagamento'] === PIX_MANUAL_METHOD ? 'Pagamento confirmado; cancele conforme política interna' : 'Estorno no gateway antes do cancelamento')) ?></span>
                            <?php endif; ?>
                            <?php if (($order['status'] ?? '') === 'Cancelado'): ?>
                                <span class="badge">Pedido cancelado</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$orders): ?><tr><td class="empty" colspan="7">Nenhum pedido corresponde aos filtros.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<script>
const managerCsrfToken = <?= json_encode($csrfToken, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
async function updateOrder(id, action, reason = '') {
    const body = new FormData();
    body.append('pedido_id', String(id));
    body.append('acao', action);
    body.append('csrf_token', managerCsrfToken);
    if (reason) body.append('motivo', reason);
    try {
        const response = await fetch('update_status.php', {method: 'POST', body});
        const result = await response.json();
        if (!response.ok || !result.ok) throw new Error(result.error || 'Não foi possível atualizar o pedido.');
        window.location.reload();
    } catch (error) {
        alert(error.message);
    }
}
function confirmPixPayment(id) {
    if (!confirm('Confirmar o pagamento PIX Manual deste pedido?')) return;
    updateOrder(id, 'confirmar_pagamento_pix');
}
function cancelOrder(id) {
    const reason = prompt('Informe o motivo do cancelamento:');
    if (reason === null) return;
    if (!reason.trim()) {
        alert('O motivo é obrigatório.');
        return;
    }
    updateOrder(id, 'cancelar', reason.trim());
}
window.setTimeout(() => window.location.reload(), 20000);
</script>
<?php include_once __DIR__ . '/../DIR_HOME/Rodape.php'; ?>
</body>
</html>
