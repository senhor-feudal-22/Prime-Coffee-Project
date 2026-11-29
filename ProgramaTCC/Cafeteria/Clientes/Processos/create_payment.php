<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../../../sql/conecta.php';
require_once __DIR__ . '/payment_security.php';
require_once __DIR__ . '/hyperswitch_client.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, private');

try {
    $input = json_decode((string) file_get_contents('php://input'), true, 16, JSON_THROW_ON_ERROR);
    if (!is_array($input)) {
        throw new JsonException('Expected an object.');
    }
    require_valid_csrf(is_string($input['csrf_token'] ?? null) ? $input['csrf_token'] : null);
    $trackingCode = is_string($input['codigo'] ?? null) ? trim($input['codigo']) : '';
    $claims = decode_order_tracking_code($trackingCode);
    if ($claims === null) {
        http_response_code(404);
        echo json_encode(['error' => 'Código de pedido inválido.']);
        exit;
    }

    $stmt = $conn->prepare('SELECT id, cliente_id, total_pedido, forma_pagamento, status, status_pagamento, codigo_rastreio, hyperswitch_payment_id FROM pedidos WHERE id = ? LIMIT 1');
    $stmt->execute([$claims['order_id']]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$order || !tracking_code_matches_order($trackingCode, $order)) {
        http_response_code(404);
        echo json_encode(['error' => 'Pedido não encontrado.']);
        exit;
    }
    $statusPagamentoAtual = strtolower(trim((string) ($order['status_pagamento'] ?? '')));
    if (in_array((string) $order['forma_pagamento'], ['Dinheiro', 'PIX Manual'], true) || $statusPagamentoAtual === 'pago') {
        http_response_code(409);
        echo json_encode(['error' => 'Este pedido não precisa de um novo pagamento.']);
        exit;
    }

    $existingPayment = $_SESSION['hyperswitch_payment_sessions'][(string) $order['id']] ?? null;
    if ($statusPagamentoAtual === 'aguardando'
        && is_array($existingPayment)
        && !empty($order['hyperswitch_payment_id'])
        && hash_equals((string) $order['hyperswitch_payment_id'], (string) ($existingPayment['payment_id'] ?? ''))
    ) {
        echo json_encode($existingPayment, JSON_THROW_ON_ERROR);
        exit;
    }
    if ($statusPagamentoAtual === 'aguardando') {
        http_response_code(409);
        echo json_encode(['error' => 'Este pagamento foi iniciado em outra sessão. Reabra o recibo no navegador usado para iniciar o pagamento.']);
        exit;
    }

    $conn->beginTransaction();
    $lock = $conn->prepare('SELECT status, status_pagamento FROM pedidos WHERE id = ? FOR UPDATE');
    $lock->execute([$order['id']]);
    $current = $lock->fetch(PDO::FETCH_ASSOC);
    $currentStatus = trim((string) ($current['status'] ?? ''));
    $currentPaymentStatus = strtolower(trim((string) ($current['status_pagamento'] ?? '')));
    $canStartPayment = $current
        && in_array($currentStatus, ['Aguardando Pagamento', 'Aguardando Aprovação', 'pendente'], true)
        && in_array($currentPaymentStatus, ['pendente', 'falhou'], true);
    if (!$canStartPayment) {
        $conn->rollBack();
        http_response_code(409);
        echo json_encode(['error' => 'O pagamento deste pedido já está em processamento ou não está mais disponível.']);
        exit;
    }

    $markProcessing = $conn->prepare("UPDATE pedidos SET status_pagamento = 'iniciando' WHERE id = ?");
    $markProcessing->execute([$order['id']]);
    $conn->commit();

    try {
        $payment = hyperswitch_create_payment($order, $trackingCode);
        $update = $conn->prepare("UPDATE pedidos SET hyperswitch_payment_id = ?, status_pagamento = 'aguardando' WHERE id = ?");
        $update->execute([$payment['payment_id'], $order['id']]);
        $sessionPayment = [
            'payment_id' => $payment['payment_id'],
            'client_secret' => $payment['client_secret'],
            'publishable_key' => $payment['publishable_key'],
            'api_base_url' => $payment['api_base_url'],
        ];
        $_SESSION['hyperswitch_payment_sessions'][(string) $order['id']] = $sessionPayment;
        echo json_encode($sessionPayment, JSON_THROW_ON_ERROR);
    } catch (Throwable $error) {
        $failed = $conn->prepare("UPDATE pedidos SET status_pagamento = 'falhou' WHERE id = ? AND status_pagamento = 'iniciando'");
        $failed->execute([$order['id']]);
        error_log('Prime Coffee payment setup error: ' . $error->getMessage());
        http_response_code(502);
        echo json_encode(['error' => 'O pagamento não pôde ser iniciado. Tente novamente ou contate a cafeteria.']);
    }
} catch (JsonException) {
    http_response_code(400);
    echo json_encode(['error' => 'Requisição inválida.']);
} catch (Throwable $error) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    error_log('Prime Coffee create-payment error: ' . $error->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Não foi possível preparar o pagamento.']);
}
