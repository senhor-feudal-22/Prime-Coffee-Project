<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../../../sql/conecta.php';
require_once __DIR__ . '/payment_security.php';
require_once __DIR__ . '/pix_manual_config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../Home/public/index.php');
    exit;
}

require_valid_csrf(is_string($_POST['csrf_token'] ?? null) ? $_POST['csrf_token'] : null);
$checkoutNonce = is_string($_POST['checkout_nonce'] ?? null) ? $_POST['checkout_nonce'] : '';
if ($checkoutNonce === '' || empty($_SESSION['checkout_nonce'])
    || !hash_equals((string) $_SESSION['checkout_nonce'], $checkoutNonce)
) {
    header('Location: ../Home/public/FinalizarCompra.php?erro=sessao');
    exit;
}
unset($_SESSION['checkout_nonce']);

$nome = is_string($_POST['nome'] ?? null) ? trim($_POST['nome']) : '';
$telefone = is_string($_POST['telefone'] ?? null) ? trim($_POST['telefone']) : '';
$endereco = is_string($_POST['endereco'] ?? null) ? trim($_POST['endereco']) : '';
$forma = is_string($_POST['forma_pagamento'] ?? null) ? trim($_POST['forma_pagamento']) : '';
$cart = $_SESSION['carrinho'] ?? [];
$allowedPaymentMethods = ['Online', 'Dinheiro', PIX_MANUAL_METHOD];

if (!is_array($cart) || empty($cart) || $nome === '' || $telefone === '' || $endereco === ''
    || strlen($nome) > 200 || strlen($telefone) > 50 || strlen($endereco) > 4000
    || !in_array($forma, $allowedPaymentMethods, true)
) {
    header('Location: ../Home/public/FinalizarCompra.php?erro=campos');
    exit;
}

try {
    $conn->beginTransaction();
    $total = 0.0;
    $items = [];
    $item_rows = [];

    foreach ($cart as $item) {
        if (!is_array($item)) {
            throw new RuntimeException('CARRINHO_INVALIDO');
        }
        $product_id = filter_var($item['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $quantity = filter_var($item['qty'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($product_id === false || $quantity === false) {
            throw new RuntimeException('CARRINHO_INVALIDO');
        }

        $stmt = $conn->prepare('SELECT id, nome, estoque, preco_normal, preco_promocional, status_promocao FROM produtos WHERE id = ? FOR UPDATE');
        $stmt->execute([$product_id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$product) {
            throw new RuntimeException('PRODUTO_NAO_ENCONTRADO');
        }

        if ($product['estoque'] !== null && $quantity > (int) $product['estoque']) {
            throw new RuntimeException('ESTOQUE_INSUFICIENTE');
        }

        $price = ($product['status_promocao'] && (float) $product['preco_promocional'] > 0)
            ? (float) $product['preco_promocional']
            : (float) $product['preco_normal'];

        $subtotal = $price * $quantity;
        $total += $subtotal;
        $items[] = ['id' => (int) $product['id'], 'nome' => $product['nome'], 'price' => $price, 'qty' => $quantity, 'imagem' => $item['imagem'] ?? ''];
        $item_rows[] = [$subtotal, $quantity, (int) $product['id']];
    }

    $items_summary = implode('; ', array_map(
        static fn(array $item): string => $item['qty'] . 'x ' . $item['nome'],
        $items
    ));

    $isCash = $forma === 'Dinheiro';
    $orderStatus = 'Aguardando Aprovação';
    $paymentStatus = $isCash ? 'na_entrega' : 'pendente';
    $clienteId = !empty($_SESSION['cliente_id']) ? (int) $_SESSION['cliente_id'] : null;

    $stmt = $conn->prepare(
        'INSERT INTO pedidos (cliente_id, cliente_nome, telefone, endereco, forma_pagamento, total_pedido, items, status, status_pagamento)
         VALUES (?,?,?,?,?,?,?,?,?)'
    );
    $stmt->execute([
        $clienteId,
        $nome,
        $telefone,
        $endereco,
        $forma,
        $total,
        $items_summary,
        $orderStatus,
        $paymentStatus,
    ]);
    $orderId = (int) $conn->lastInsertId();

    $trackingCode = create_order_tracking_code($orderId, time());
    $stmt = $conn->prepare('UPDATE pedidos SET codigo_rastreio = ? WHERE id = ?');
    $stmt->execute([$trackingCode, $orderId]);

    $stmt = $conn->prepare('INSERT INTO ITEM_PEDIDO (SUBTOTAL, DATA_PEDIDO, QUANTIDADE, ID_PRODUTO, ID_PEDIDO) VALUES (?, NOW(), ?, ?, ?)');
    foreach ($item_rows as [$subtotal, $quantity, $product_id]) {
        $stmt->execute([$subtotal, $quantity, $product_id, $orderId]);
    }

    $conn->commit();
} catch (Throwable $error) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    $errorCode = 'pedido';
    if (str_contains($error->getMessage(), 'ESTOQUE_INSUFICIENTE') || str_contains($error->getMessage(), 'estoque')) {
        $errorCode = 'estoque';
    } elseif (str_contains($error->getMessage(), 'ORDER_TRACKING_SECRET')) {
        $errorCode = 'configuracao';
        error_log('Checkout requires ORDER_TRACKING_SECRET with at least 32 characters.');
    } else {
        error_log('Prime Coffee order creation error: ' . $error->getMessage());
    }

    header('Location: ../Home/public/FinalizarCompra.php?erro=' . $errorCode);
    exit;
}

unset($_SESSION['carrinho']);
header('Location: ../Home/public/success.php?codigo=' . rawurlencode($trackingCode));
exit;
