<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
if (empty($_SESSION['cliente_id'])) {
    header('Location: ./login_cliente.php');
    exit;
}

require_once __DIR__ . '/../../../../sql/conecta.php';
require_once __DIR__ . '/../../Processos/payment_security.php';
$clientId = (int) $_SESSION['cliente_id'];
$stmt = $conn->prepare('SELECT id, data_pedido, total_pedido, endereco, status, status_pagamento, motivo_cancelamento, codigo_rastreio FROM pedidos WHERE cliente_id = ? ORDER BY data_pedido DESC');
$stmt->execute([$clientId]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
$csrfToken = payment_session_token();
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Meus pedidos | Prime Coffee</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/ProgramaTCC/css/estilo.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/estilo.css') ?>">
    <link rel="stylesheet" href="/ProgramaTCC/css/meus_pedidos.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/meus_pedidos.css') ?>">
</head>
<body class="cart-theme-page orders-page">
<?php include_once __DIR__ . '/../Cabecalho&UL/UL.php'; ?>
<main class="pagina cart-container">
    <div class="cart-theme-header">
        <span class="cart-theme-icon" aria-hidden="true">✓</span>
        <h1>Meus pedidos</h1>
    </div>
    <p class="cart-theme-intro">Acompanhe seus pedidos e confira a atualização da entrega.</p>
    <section class="orders-list" aria-label="Lista de pedidos">
        <?php if ($orders): ?>
            <?php foreach ($orders as $order): ?>
                <?php
                $trackingIdentifier = (string) ($order['codigo_rastreio'] ?? '');
                if ($trackingIdentifier === '') {
                    $trackingIdentifier = (string) $order['id'];
                }
                $normalizedStatus = str_replace('_', ' ', strtolower(trim((string) $order['status'])));
                $isCancellableStatus = in_array($normalizedStatus, ['pendente', 'em preparo', 'aguardando pagamento'], true);
                $canCancel = $isCancellableStatus
                    && !in_array(strtolower(trim((string) $order['status_pagamento'])), ['pago', 'iniciando', 'aguardando', 'reembolso_pendente', 'reembolso_parcial', 'estornado'], true);
                $statusLabel = [
                    'pendente' => 'Pendente',
                    'em preparo' => 'Em preparo',
                    'aguardando pagamento' => 'Aguardando pagamento',
                    'cancelado' => 'Cancelado',
                    'solicitou cancelamento' => 'Cancelamento solicitado',
                    'entregue' => 'Entregue',
                    'em entrega' => 'Em entrega',
                ][$normalizedStatus] ?? (string) $order['status'];
                $statusClass = match ($normalizedStatus) {
                    'pendente', 'aguardando pagamento' => 'pending',
                    'em preparo', 'em entrega' => 'preparing',
                    'entregue' => 'delivered',
                    'cancelado' => 'cancelled',
                    'solicitou cancelamento' => 'review',
                    default => 'neutral',
                };
                $cancelled = in_array($normalizedStatus, ['cancelado', 'solicitou cancelamento'], true);
                $itemsStmt = $conn->prepare(
                    'SELECT ip.QUANTIDADE AS qty, p.nome, p.imagem_url
                     FROM ITEM_PEDIDO ip
                     LEFT JOIN produtos p ON p.id = ip.ID_PRODUTO
                     WHERE ip.ID_PEDIDO = ?
                     ORDER BY ip.ID_ITEM_PEDIDO'
                );
                $itemsStmt->execute([(int) $order['id']]);
                $orderItems = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);
                ?>
                <article class="order-card" aria-labelledby="order-title-<?= (int) $order['id'] ?>">
                    <header class="order-card__header">
                        <div>
                            <span class="order-card__eyebrow">Pedido</span>
                            <h2 id="order-title-<?= (int) $order['id'] ?>">#<?= (int) $order['id'] ?></h2>
                        </div>
                        <span class="order-status order-status--<?= $statusClass ?>"><?= htmlspecialchars($statusLabel, ENT_QUOTES, 'UTF-8') ?></span>
                    </header>
                    <div class="order-card__details">
                        <div class="order-card__field">
                            <span class="order-card__label">Data do pedido</span>
                            <time class="order-card__value" datetime="<?= htmlspecialchars((string) $order['data_pedido'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(date('d/m/Y H:i', strtotime((string) $order['data_pedido'])), ENT_QUOTES, 'UTF-8') ?></time>
                        </div>
                        <div class="order-card__field">
                            <span class="order-card__label">Total</span>
                            <span class="order-card__value order-card__value--total">R$ <?= number_format((float) $order['total_pedido'], 2, ',', '.') ?></span>
                        </div>
                        <div class="order-card__field order-card__field--address">
                            <span class="order-card__label">Local de entrega</span>
                            <address class="order-card__value order-card__address"><?= htmlspecialchars((string) $order['endereco'], ENT_QUOTES, 'UTF-8') ?></address>
                        </div>
                    </div>
                    <?php if ($orderItems): ?>
                        <div class="order-card__items">
                            <span class="order-card__label">Itens do pedido</span>
                            <div class="order-items">
                                <?php foreach ($orderItems as $item): ?>
                                    <?php
                                    $itemName = trim((string) ($item['nome'] ?? ''));
                                    if ($itemName === '') {
                                        $itemName = 'Produto';
                                    }
                                    $image = trim((string) ($item['imagem_url'] ?? ''));
                                    $imageSrc = 'https://images.unsplash.com/photo-1511920170033-f8396924c348?auto=format&fit=crop&w=200&q=60';
                                    if (preg_match('/^https?:\\/\\//i', $image)) {
                                        $imageSrc = $image;
                                    } elseif ($image !== '') {
                                        $imageRelative = ltrim(str_replace('\\', '/', $image), '/');
                                        $imageLocal = __DIR__ . '/../../../' . $imageRelative;
                                        if (is_file($imageLocal)) {
                                            $imageSrc = '../../../' . $imageRelative;
                                        }
                                    }
                                    ?>
                                    <div class="order-item">
                                        <img class="order-item__image" src="<?= htmlspecialchars($imageSrc, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($itemName, ENT_QUOTES, 'UTF-8') ?>">
                                        <div class="order-item__info">
                                            <strong class="order-item__name"><?= htmlspecialchars($itemName, ENT_QUOTES, 'UTF-8') ?></strong>
                                            <span class="order-item__quantity"><?= (int) $item['qty'] ?> <?= (int) $item['qty'] === 1 ? 'unidade' : 'unidades' ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if ($cancelled && trim((string) ($order['motivo_cancelamento'] ?? '')) !== ''): ?>
                        <p class="order-cancel-note">
                            <strong>Motivo do cancelamento</strong>
                            <?= htmlspecialchars((string) $order['motivo_cancelamento'], ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    <?php endif; ?>
                    <div class="order-card__actions">
                        <a class="orders-button orders-button--details" href="rastrear_pedido.php?id=<?= rawurlencode($trackingIdentifier) ?>">Ver detalhes</a>
                        <?php if ($canCancel): ?>
                            <form method="post" action="cancelar_pedido.php" data-cancel-order>
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                <input type="hidden" name="pedido_id" value="<?= (int) $order['id'] ?>">
                                <button class="orders-button orders-button--cancel" type="submit">Cancelar pedido</button>
                            </form>
                        <?php elseif ($isCancellableStatus
                            && in_array(strtolower(trim((string) $order['status_pagamento'])), ['pago', 'iniciando', 'aguardando', 'reembolso_pendente', 'reembolso_parcial', 'estornado'], true)): ?>
                            <p class="order-payment-note">Pagamento confirmado ou em andamento. Fale com o atendimento para cancelar.</p>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="orders-empty">
                <h2>Você ainda não fez pedidos</h2>
                <p>Quando fizer um pedido, ele aparecerá aqui.</p>
                <a class="orders-button orders-button--details" href="index.php">Explorar a vitrine</a>
            </div>
        <?php endif; ?>
    </section>
</main>
<?php include_once __DIR__ . '/../Cabecalho&UL/Rodape.php'; ?>
<script>
document.querySelectorAll('[data-cancel-order]').forEach((form) => {
    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!window.confirm('Deseja cancelar este pedido?')) return;

        const button = form.querySelector('button[type="submit"]');
        button.disabled = true;
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {'Accept': 'application/json'},
                body: new FormData(form)
            });
            const result = await response.json();
            if (!response.ok) throw new Error(result.error || 'Não foi possível cancelar o pedido.');
            window.location.reload();
        } catch (error) {
            window.alert(error.message);
            button.disabled = false;
        }
    });
});
</script>
</body>
</html>
