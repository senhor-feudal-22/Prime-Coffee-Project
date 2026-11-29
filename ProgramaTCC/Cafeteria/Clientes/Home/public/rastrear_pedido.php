<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require_once __DIR__ . '/../../../../sql/conecta.php';
require_once __DIR__ . '/../../Processos/payment_security.php';

$trackingCode = is_string($_POST['codigo'] ?? null) ? trim($_POST['codigo']) : '';
$error = '';
$order = null;
$blockedAwaitingPayment = false;
$blockedOrderCode = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf(is_string($_POST['csrf_token'] ?? null) ? $_POST['csrf_token'] : null);
} elseif (is_string($_GET['id'] ?? null)) {
    $identifier = trim($_GET['id']);
    $claims = decode_order_tracking_code($identifier);
    if ($claims !== null) {
        $trackingCode = $identifier;
    } elseif (ctype_digit($identifier) && !empty($_SESSION['cliente_id'])) {
        $stmt = $conn->prepare('SELECT codigo_rastreio FROM pedidos WHERE id = ? AND cliente_id = ? LIMIT 1');
        $stmt->execute([(int) $identifier, (int) $_SESSION['cliente_id']]);
        $ownedCode = $stmt->fetchColumn();
        $trackingCode = is_string($ownedCode) ? $ownedCode : '';
        if ($trackingCode === '') {
            $error = 'Não foi possível rastrear este pedido. O código de rastreamento não está disponível.';
        }
    } elseif ($identifier !== '') {
        $error = 'Código inválido. Confira o pedido e tente novamente.';
    }
}

if ($trackingCode !== '') {
    $claims = decode_order_tracking_code($trackingCode);
    if ($claims !== null) {
        $stmt = $conn->prepare('SELECT id, cliente_nome, data_pedido, status, motivo_cancelamento, status_pagamento, codigo_rastreio FROM pedidos WHERE id = ? LIMIT 1');
        $stmt->execute([$claims['order_id']]);
        $candidate = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($candidate && tracking_code_matches_order($trackingCode, $candidate)) {
            if ((string) ($candidate['status'] ?? '') === 'Aguardando Pagamento') {
                $blockedAwaitingPayment = true;
                $blockedOrderCode = $trackingCode;
                $error = '';
                $order = null;
            } else {
                $order = $candidate;
                $error = '';
            }
        }
    }
    if (!$order && !$blockedAwaitingPayment && $error === '') {
        $error = 'Código inválido. Confira o recibo e tente novamente.';
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rastrear pedido | Prime Coffee</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/ProgramaTCC/css/estilo.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/estilo.css') ?>">
</head>
<body class="cart-theme-page">
<?php include_once __DIR__ . '/../Cabecalho&UL/UL.php'; ?>
<main class="pagina cart-container">
    <div class="cart-theme-header">
        <span class="cart-theme-icon" aria-hidden="true">↗</span>
        <h1>Rastreie seu pedido</h1>
    </div>
    <p class="cart-theme-intro">Informe o código do recibo para consultar o status atualizado.</p>
    <section class="cart-theme-card cart-theme-card-body">
        <form method="post" class="tracking-form" id="tracking-form">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(payment_session_token(), ENT_QUOTES, 'UTF-8') ?>">
            <input class="cart-theme-input tracking-code-input" id="tracking-code" name="codigo" maxlength="1024" placeholder="Cole o código do recibo" required value="<?= htmlspecialchars($trackingCode, ENT_QUOTES, 'UTF-8') ?>">
            <button class="cart-theme-button" type="submit">Consultar</button>
        </form>
        <?php if ($error !== ''): ?><p class="cart-error mt-3" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
        <?php if ($blockedAwaitingPayment): ?>
            <section class="cart-theme-card cart-theme-card-body mt-4" role="alert" aria-live="polite">
                <h2 class="h5 mb-2">Pagamento pendente</h2>
                <p class="mb-2">O acompanhamento e o avanço para as próximas etapas só são liberados após a confirmação do pagamento. Enquanto o pedido estiver com status <strong>Aguardando Pagamento</strong>, não é possível avançar.</p>
                <p class="mb-3">Conclua o pagamento na aba de pagamento ou aguarde a confirmação (automática pelo gateway ou manual pela equipe). Assim que o pagamento for confirmado, o avanço será liberado.</p>
                <a class="cart-theme-button" href="success.php?codigo=<?= rawurlencode($blockedOrderCode) ?>#payment-panel">Ir para a aba de pagamento</a>
            </section>
        <?php endif; ?>
        <?php if ($order): ?>
            <?php $showPaymentTabLink = !is_payment_status_confirmed((string) ($order['status_pagamento'] ?? ''))
                && is_payment_status_pending((string) ($order['status_pagamento'] ?? ''), (string) ($order['status'] ?? '')); ?>
            <section class="cart-theme-card cart-theme-card-body mt-4" id="order-status" data-code="<?= htmlspecialchars($trackingCode, ENT_QUOTES, 'UTF-8') ?>">
                <strong>Pedido #<?= (int) $order['id'] ?></strong>
                <p><strong>Status: <span data-status><?= htmlspecialchars(order_status_label((string) $order['status']), ENT_QUOTES, 'UTF-8') ?></span></strong></p>
                <p><strong>Pagamento: <span data-payment><?= htmlspecialchars(payment_status_label((string) $order['status_pagamento']), ENT_QUOTES, 'UTF-8') ?></span></strong></p>
                <div class="cart-theme-progress" aria-label="Etapas do pedido">
                    <div class="cart-theme-step" data-step="0"><strong class="cart-theme-step-dot">1</strong><strong>Pedido recebido</strong></div>
                    <div class="cart-theme-step" data-step="1"><strong class="cart-theme-step-dot">2</strong><strong>Em preparo</strong></div>
                    <div class="cart-theme-step" data-step="2"><strong class="cart-theme-step-dot">3</strong><strong>Saiu para entrega</strong></div>
                    <div class="cart-theme-step" data-step="3"><strong class="cart-theme-step-dot">4</strong><strong>Entregue</strong></div>
                </div>
                <br>
                <p data-cancelled class="cancelled" hidden><strong><span data-cancellation-status></span><br><br><span data-cancellation-reason></span></strong></p>
                <?php if ($showPaymentTabLink): ?>
                    <p class="mt-2 mb-2">
                        <a class="cart-theme-button" href="success.php?codigo=<?= rawurlencode($trackingCode) ?>#payment-panel">Ir para a aba de pagamento</a>
                    </p>
                <?php endif; ?>
                <br>
                <strong><p class="mb-0 small text-secondary" data-refresh-feedback aria-live="polite">Atualizando status automaticamente.</p></strong>
            </section>
        <?php endif; ?>
    </section>
    <p class="cart-back-link"><a href="meus_pedidos.php">← Voltar aos meus pedidos</a></p>
</main>
<?php include_once __DIR__ . '/../Cabecalho&UL/Rodape.php'; ?>
<?php if ($order): ?>

<script>
const statusPanel = document.getElementById('order-status');
const trackingInput = document.getElementById('tracking-code');
const steps = [...statusPanel.querySelectorAll('[data-step]')];
const searchParams = new URLSearchParams(window.location.search);
const orderIdentifier = searchParams.get('id');
if (orderIdentifier) trackingInput.value = statusPanel.dataset.code;

function renderStatus(status, label, cancellationReason) {
    statusPanel.querySelector('[data-status]').textContent = label;
    const cancelled = status === 'Cancelado' || status === 'Solicitou Cancelamento';
    const cancellationNotice = statusPanel.querySelector('[data-cancelled]');
    cancellationNotice.hidden = !cancelled;
    cancellationNotice.querySelector('[data-cancellation-status]').textContent =
        status === 'Cancelado' ? 'Este pedido foi cancelado.' : 'O cancelamento deste pedido foi solicitado.';
    const reason = cancellationReason ? `Motivo: ${cancellationReason}` : '';
    cancellationNotice.querySelector('[data-cancellation-reason]').textContent = reason;
    const stage = ({'Aguardando Pagamento': 0, 'Aguardando Aprovação': 0, 'pendente': 0, 'Em Preparo': 1, 'A Caminho': 2, 'Entregue': 3})[status] ?? -1;
    for (const step of steps) {
        const index = Number(step.dataset.step);
        step.classList.toggle('done', !cancelled && stage >= 0 && index < stage);
        step.classList.toggle('active', !cancelled && stage >= 0 && index === stage);
    }
}

async function refreshOrderStatus() {
    try {
        const response = await fetch('../../Processos/order_status.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json', 'Accept': 'application/json'},
            body: JSON.stringify({codigo: statusPanel.dataset.code})
        });
        const data = await response.json();
        if (!response.ok) throw new Error(data.error || 'Não foi possível atualizar o pedido.');
        renderStatus(data.status, data.status_label, data.cancellation_reason);
        statusPanel.querySelector('[data-payment]').textContent = data.payment_label;
        statusPanel.querySelector('[data-refresh-feedback]').textContent = 'Status atualizado agora. Nova consulta em 5 segundos.';
    } catch (error) {
        statusPanel.querySelector('[data-refresh-feedback]').textContent = error.message;
    }
}

renderStatus(<?= json_encode((string) $order['status'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>, <?= json_encode(order_status_label((string) $order['status']), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>, <?= json_encode((string) ($order['motivo_cancelamento'] ?? ''), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>);
if (orderIdentifier) refreshOrderStatus();
window.setInterval(refreshOrderStatus, 5000);
</script>
<?php endif; ?>
</body>
</html>
