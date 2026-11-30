<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['cargo'])) {
    header("Location: ../Home/LoginFuncionario.php");
    exit;
}
require_once __DIR__ . '/../../../sql/conecta.php';
require_once __DIR__ . '/../../Clientes/Processos/payment_security.php';
require_once __DIR__ . '/../../Clientes/Processos/pix_manual_config.php';
require_once __DIR__ . '/order_items.php';

$pixManualMethod = PIX_MANUAL_METHOD;
$stmt = $conn->prepare(
    "SELECT * FROM pedidos
     WHERE (status = 'Aguardando Aprovação' AND status_pagamento IN ('pago', 'na_entrega'))
        OR (forma_pagamento = ? AND status IN ('Aguardando Pagamento', 'Aguardando Aprovação') AND LOWER(status_pagamento) <> 'pago')
     ORDER BY data_pedido DESC"
);
$stmt->execute([$pixManualMethod]);
$pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);
$orderItemsByOrder = fetch_employee_order_items($conn, $pedidos);
?>

<style>
    /* ===== CONTAINER ===== */
    .caixa-container {
        max-width: 1100px;
        margin: 40px auto;
        padding: 30px;
        min-height: calc(100vh - 160px);
        background: #ffffff;
        color: rgb(74, 38, 12);
        border-radius: 12px;
    }

    body {
            font-family: Arial, sans-serif;
            color: rgb(74, 38, 12);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            margin: auto;
            flex-direction: column; 
        }
    /* ===== TÍTULO ===== */
    .caixa-titulo {
        font-size: 28px;
        font-weight: 700;
        color: rgb(74, 38, 12);
        margin-bottom: 8px;
        padding-bottom: 15px;
        border-bottom: 3px solid rgb(143, 93, 32);
        display: inline-block;
    }

    .caixa-subtitulo {
        font-size: 20px;
        color: #8a7a6a;
        margin-bottom: 30px;
    }

    /* ===== TABELA ===== */
    .tabela-caixa {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(74, 38, 12, 0.1);
        border: 20%;
        
    }

    .tabela-caixa thead th {
        background: rgb(74, 38, 12);
        color: #ffffff;
        padding: 16px 20px;
        text-align: left;
        font-size: 14px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .tabela-caixa thead th:first-child {
        border-radius: 12px 0 0 0;
    }

    .tabela-caixa thead th:last-child {
        border-radius: 0 12px 0 0;
        text-align: center;
    }

    .tabela-caixa tbody tr {
        transition: background 0.2s ease;
        background-color: #c99663;
    }

    .tabela-caixa tbody tr:hover {
        background: rgb(42, 160, 105);
    }

    .tabela-caixa tbody tr:not(:last-child) td {
        border-bottom: 1px solid #f0e8dd;
    }

    .tabela-caixa tbody td {
        padding: 16px 20px;
        vertical-align: middle;
    }

    .tabela-caixa tbody td:first-child {
        font-weight: 700;
        color: rgb(143, 93, 32);
        font-size: 16px;
    }

    .tabela-caixa tbody td:last-child {
        text-align: center;
    }

    /* ===== COLUNAS ESPECÍFICAS ===== */
    .col-id {
        width: 60px;
    }

    .col-hora {
        width: 180px;
        color: #020100;
        font-size: 20px;
    }

    .col-total {
        font-weight: 600;
        color: rgb(100, 60, 20);
    }

    .pedido-itens { margin-top: 8px; }
    .pedido-itens-titulo {
        color: #705c4c;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.6px;
        text-transform: uppercase;
    }
    .pedido-itens-lista {
        list-style: none;
        margin: 4px 0 0;
        padding: 0;
        min-width: 170px;
        max-width: 300px;
        font-size: 12px;
    }
    .pedido-itens-lista li + li {
        margin-top: 6px;
        padding-top: 6px;
        border-top: 1px solid #e8e0d9;
    }
    .pedido-item-linha { display: flex; align-items: center; gap: 8px; }
    .pedido-item-imagem {
        width: 44px;
        height: 44px;
        flex: 0 0 44px;
        border-radius: 8px;
        object-fit: cover;
        background: #f3eadf;
    }
    .pedido-item-info { min-width: 0; }
    .pedido-item-nome {
        display: block;
        font-weight: 700;
        line-height: 1.35;
    }
    .pedido-item-preco,
    .pedido-itens--empty {
        display: block;
        margin-top: 4px;
        color: #705c4c;
        font-size: 11px;
        line-height: 1.4;
    }

    /* ===== BOTÕES ===== */
    .btn-aprovar {
        background: rgb(143, 93, 32);
        color: #fff;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 20px;
        font-weight: 60;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-left: 8px;

    }

    .btn-aprovar:hover {
        background: rgb(120, 75, 20);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(143, 93, 32, 0.4);
    }

    .btn-aprovar:active {
        transform: translateY(0);
    }

    .btn-cancelar {
        background: #a33d2e;
        color: #fff;
        border: none;
        padding: 10px 50px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 20px;
        font-weight: 60;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-left: 8px;
    }

    .btn-cancelar:hover {
        background: #8d301f;
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(163, 61, 46, 0.35);
    }

    .btn-link {
        display: inline-block;
        margin: 10px 0 20px;
        background: #f6ebdb;
        color: rgb(74, 38, 12);
        padding: 10px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 700;
        border: 1px solid #e4d3b1;
    }

    .btn-link:hover {
        background: #f0e0c6;
    }

    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(26, 16, 8, 0.65);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 1000;
        padding: 20px;
    }

    .modal-overlay.show {
        display: flex;
    }

    .modal-box {
        width: min(100%, 420px);
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.2);
        padding: 24px;
        color: rgb(74, 38, 12);
    }

    .modal-box h3 {
        margin: 0 0 12px;
        font-size: 24px;
    }

    .modal-box textarea {
        width: 100%;
        min-height: 110px;
        border: 1px solid #d8c8ad;
        border-radius: 10px;
        padding: 12px;
        resize: vertical;
        font-family: Arial, sans-serif;
        font-size: 14px;
        margin: 12px 0;
    }

    .modal-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 12px;
    }

    .modal-actions button {
        border: none;
        border-radius: 8px;
        padding: 10px 16px;
        cursor: pointer;
        font-weight: 700;
    }

    .modal-actions .secondary {
        background: #eae0d5;
        color: rgb(74, 38, 12);
    }

    .modal-actions .primary {
        background: #a33d2e;
        color: white;
    }

    /* ===== ESTADO VAZIO ===== */
    .sem-pedidos {
        text-align: center;
        padding: 60px 20px;
        color: #8a7a6a;
    }

    .sem-pedidos .icone {
        font-size: 48px;
        margin-bottom: 15px;
        opacity: 0.5;
    }

    .sem-pedidos p {
        font-size: 18px;
        margin: 0;
    }

    .sem-pedidos span {
        font-size: 14px;
        display: block;
        margin-top: 8px;
        color: #b0a090;
    }

    /* ===== CONTADOR ===== */
    .contador-pedidos {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgb(143, 93, 32);
        color: #fff;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 20px;
        font-weight: 600;
        margin-left: 15px;
    }

    /* ===== ANIMAÇÃO ===== */
    .tabela-caixa tbody tr {
        animation: fadeUp 0.4s ease forwards;
        opacity: 0;
    }

    .tabela-caixa tbody tr:nth-child(1) { animation-delay: 0.0s; }
    .tabela-caixa tbody tr:nth-child(2) { animation-delay: 0.05s; }
    .tabela-caixa tbody tr:nth-child(3) { animation-delay: 0.10s; }
    .tabela-caixa tbody tr:nth-child(4) { animation-delay: 0.15s; }
    .tabela-caixa tbody tr:nth-child(5) { animation-delay: 0.20s; }
    .tabela-caixa tbody tr:nth-child(6) { animation-delay: 0.25s; }
    .tabela-caixa tbody tr:nth-child(7) { animation-delay: 0.30s; }
    .tabela-caixa tbody tr:nth-child(8) { animation-delay: 0.35s; }
    .tabela-caixa tbody tr:nth-child(9) { animation-delay: 0.40s; }
    .tabela-caixa tbody tr:nth-child(10) { animation-delay: 0.45s; }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(15px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* ===== RESPONSIVO ===== */
    @media (max-width: 768px) {
        .caixa-container {
            padding: 15px;
            margin: 15px;
        }

        .caixa-titulo {
            font-size: 22px;
        }

        .tabela-caixa thead th,
        .tabela-caixa tbody td {
            padding: 12px 10px;
            font-size: 20px;
        }

        .btn-aprovar {
            padding: 8px 12px;
            font-size: 12px;
        }
    }
</style>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/DIR_HOME/rodape.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/DIR_HOME/rodape.css') ?>">
    <link rel="stylesheet" href="/ProgramaTCC/css/page_animation.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/page_animation.css') ?>">
    <link rel="stylesheet" href="/ProgramaTCC/css/employee_product_links.css">
    <link rel="stylesheet" href="/ProgramaTCC/css/prime-coffee-internal.css">
</head>
<body>

<?php include_once __DIR__ . '/../DIR_HOME/UL_GRAFICO.php'; ?>

<main class="caixa-container">
    <h2 class="caixa-titulo">Caixa — Aprovação e confirmação de pagamento</h2>
    <span class="contador-pedidos"><?= count($pedidos) ?> pedido(s)</span>
    <p class="caixa-subtitulo">Confirme pagamentos PIX Manual recebidos e aprove pedidos pagos/na entrega para enviar à cozinha</p>
    <a class="btn-link" href="solicitacoes_cancelamento.php">📌 Ver solicitações de cancelamento</a>

    <?php if (count($pedidos) > 0): ?>
        <div class="caixa-table-wrap">
        <table class="tabela-caixa">
            <thead>
                <tr>
                    <th class="col-id">#</th>
                    <th>Cliente</th>
                    <th>Total</th>
                    <th>Pagamento</th>
                    <th>Status</th>
                    <th class="col-hora">Hora</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($pedidos as $p): ?>
                    <?php
                        $orderItems = $orderItemsByOrder[(int) $p['id']] ?? [];
                        $statusPagAtual = strtolower(trim((string)($p['status_pagamento'] ?? '')));
                        $isPixManualPendente = (($p['forma_pagamento'] ?? '') === PIX_MANUAL_METHOD && $statusPagAtual !== 'pago');
                        if ($statusPagAtual === 'pago' && ($p['forma_pagamento'] ?? '') === PIX_MANUAL_METHOD) {
                            $pagamentoLabel = 'PIX Manual confirmado';
                        } elseif ($statusPagAtual === 'pago') {
                            $pagamentoLabel = 'Pagamento online confirmado';
                        } elseif ($isPixManualPendente) {
                            $pagamentoLabel = 'PIX Manual — aguardando confirmação';
                        } else {
                            $pagamentoLabel = 'Na entrega';
                        }
                    ?>
                    <tr>
                        <td><?= (int) $p['id'] ?></td>
                        <td>
                            <?= htmlspecialchars((string) $p['cliente_nome'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                            <?php render_employee_order_items($orderItems); ?>
                        </td>
                        <td class="col-total">R$ <?= number_format((float) $p['total_pedido'], 2, ',', '.') ?></td>
                        <td><?= htmlspecialchars($pagamentoLabel) ?><br><small><?= htmlspecialchars((string) ($p['forma_pagamento'] ?? '')) ?></small></td>
                        <td><?= htmlspecialchars(order_status_label((string) ($p['status'] ?? '')), ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="col-hora"><?= date('d/m/Y H:i', strtotime($p['data_pedido'])) ?></td>
                        <td>
                            <?php if ($isPixManualPendente): ?>
                                <button class="btn-aprovar" onclick="confirmPixPayment(<?= (int) $p['id'] ?>)">
                                    ✅ Confirmar Pagamento
                                </button><br><br>
                                <button class="btn-cancelar" onclick="openCancelModal(<?= (int) $p['id'] ?>)">
                                    ❌ Cancelar Pedido
                                </button>
                            <?php else: ?>
                                <button class="btn-aprovar" style="padding: 10px 40px;" onclick="updateStatus(<?= (int) $p['id'] ?>, 'aprovar')">
                                    ✅ Aprovar e Enviar
                                </button>
                                <?php if ($statusPagAtual !== 'pago'): ?>
                                    <button class="btn-cancelar" onclick="openCancelModal(<?= (int) $p['id'] ?>)">
                                        ❌ Cancelar Pedido
                                    </button>
                                <?php else: ?>
                                    <span><?= ($p['forma_pagamento'] ?? '') === PIX_MANUAL_METHOD ? 'Pagamento confirmado manualmente' : 'Estorno no gateway necessário para cancelar' ?></span>
                                <?php endif; ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    <?php else: ?>
        <div class="sem-pedidos">
            <div class="icone">☕</div>
            <p>Nenhum pedido aguardando confirmação ou aprovação</p>
            <span>Os novos pedidos aparecerão aqui automaticamente</span>
        </div>
    <?php endif; ?>
</main>

<div class="modal-overlay" id="cancelModal">
    <div class="modal-box">
        <h3>Cancelar pedido</h3>
        <p>Informe o motivo do cancelamento para registrar a anulação.</p>
        <textarea id="motivoCancelamento" placeholder="Ex.: Cliente solicitou cancelamento após confirmação do pedido."></textarea>
        <div class="modal-actions">
            <button class="secondary" type="button" onclick="closeCancelModal()">Cancelar</button>
            <button class="primary" type="button" id="confirmCancelBtn">Confirmar</button>
        </div>
    </div>
</div>

<script>
const employeeCsrfToken = <?= json_encode(payment_session_token(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
let pedidoCancelId = null;

function openCancelModal(id) {
    pedidoCancelId = id;
    const modal = document.getElementById('cancelModal');
    modal.classList.add('show');
    const input = document.getElementById('motivoCancelamento');
    input.value = '';
    input.focus();
}

function closeCancelModal() {
    pedidoCancelId = null;
    document.getElementById('cancelModal').classList.remove('show');
}

async function updateStatus(id, action) {
    const confirmMsg = action === 'confirmar_pagamento_pix'
        ? 'Confirmar o recebimento do pagamento PIX Manual deste pedido?'
        : 'Confirmar ação?';
    if (!confirm(confirmMsg)) return;
    const fd = new FormData();
    fd.append('pedido_id', id);
    fd.append('acao', action);
    fd.append('csrf_token', employeeCsrfToken);
    const res = await fetch('update_status.php', { method: 'POST', body: fd });
    const data = await res.json();
    if (data.ok) location.reload();
    else alert('Erro: ' + (data.error || 'unknown'));
}

function confirmPixPayment(id) {
    updateStatus(id, 'confirmar_pagamento_pix');
}

const confirmCancelBtn = document.getElementById('confirmCancelBtn');
confirmCancelBtn.addEventListener('click', async () => {
    if (!pedidoCancelId) return;
    const motivo = document.getElementById('motivoCancelamento').value.trim();
    if (!motivo) {
        alert('Informe o motivo do cancelamento antes de confirmar.');
        return;
    }

    const fd = new FormData();
    fd.append('pedido_id', pedidoCancelId);
    fd.append('acao', 'cancelar');
    fd.append('motivo', motivo);
    fd.append('csrf_token', employeeCsrfToken);

    const res = await fetch('update_status.php', { method: 'POST', body: fd });
    const data = await res.json();

    if (data.ok) {
        closeCancelModal();
        location.reload();
        return;
    }

    alert('Erro: ' + (data.error || 'Erro ao cancelar pedido.'));
});
</script>

<?php include_once __DIR__ . '/../DIR_HOME/Rodape.php'; ?>
</body>
</html>