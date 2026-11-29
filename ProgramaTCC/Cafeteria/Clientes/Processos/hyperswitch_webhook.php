<?php
declare(strict_types=1);
require_once __DIR__ . '/../../../sql/conecta.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit;
}

$webhookSecret = getenv('HYPERSWITCH_WEBHOOK_SECRET');
$rawBody = (string) file_get_contents('php://input');
$signature = trim((string) ($_SERVER['HTTP_X_WEBHOOK_SIGNATURE_512'] ?? ''));
if (!$webhookSecret || $signature === '') {
    http_response_code(503);
    echo json_encode(['error' => 'Webhook não configurado.']);
    exit;
}

$expectedSignature = hash_hmac('sha512', $rawBody, $webhookSecret);
if (!hash_equals(strtolower($expectedSignature), strtolower($signature))) {
    http_response_code(401);
    echo json_encode(['error' => 'Assinatura inválida.']);
    exit;
}

try {
    $event = json_decode($rawBody, true, 32, JSON_THROW_ON_ERROR);
    $eventType = (string) ($event['event_type'] ?? '');
    $payment = $event['content']['object'] ?? null;
    $paidEvents = ['payment_succeeded', 'payment_captured'];
    $failedEvents = ['payment_failed', 'payment_cancelled', 'payment_expired'];
    $refundEvents = ['refund_succeeded', 'refund_failed', 'refund_review'];
    if (!in_array($eventType, array_merge($paidEvents, $failedEvents, $refundEvents), true)) {
        http_response_code(200);
        echo json_encode(['received' => true, 'ignored' => true]);
        exit;
    }
    $paymentId = is_array($payment) ? (string) ($payment['payment_id'] ?? '') : '';
    if ($paymentId === '') {
        http_response_code(400);
        echo json_encode(['error' => 'Evento sem identificador de pagamento.']);
        exit;
    }

    if (!is_array($payment) || (in_array($eventType, $refundEvents, true) && ($event['content']['type'] ?? '') !== 'refund_details')) {
        http_response_code(400);
        echo json_encode(['error' => 'Formato do evento inválido.']);
        exit;
    }

    $conn->beginTransaction();
    $stmt = $conn->prepare('SELECT id, total_pedido, status, status_pagamento FROM pedidos WHERE hyperswitch_payment_id = ? LIMIT 1 FOR UPDATE');
    $stmt->execute([$paymentId]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$order) {
        $conn->rollBack();
        http_response_code(404);
        echo json_encode(['error' => 'Pagamento não associado a um pedido.']);
        exit;
    }

    $currency = strtoupper((string) ($payment['currency'] ?? ''));
    $expectedAmount = (int) round((float) $order['total_pedido'] * 100);
    if (in_array($eventType, $refundEvents, true)) {
        $refundId = (string) ($payment['refund_id'] ?? '');
        $amount = $payment['amount'] ?? null;
        if ($refundId === '' || !is_numeric($amount) || (int) $amount < 1 || $currency !== 'BRL') {
            $conn->rollBack();
            http_response_code(400);
            echo json_encode(['error' => 'Valor ou identificador do estorno inválido.']);
            exit;
        }

        $refundStatus = match ($eventType) {
            'refund_succeeded' => 'succeeded',
            'refund_failed' => 'failed',
            default => 'review',
        };
        $saveRefund = $conn->prepare("INSERT INTO pedido_refundos (refund_id, pedido_id, payment_id, amount, currency, status) VALUES (?, ?, ?, ?, 'BRL', ?) ON DUPLICATE KEY UPDATE amount = VALUES(amount), status = CASE WHEN status = 'succeeded' THEN status ELSE VALUES(status) END");
        $saveRefund->execute([$refundId, $order['id'], $paymentId, (int) $amount, $refundStatus]);

        $sumRefunds = $conn->prepare("SELECT COALESCE(SUM(amount), 0) FROM pedido_refundos WHERE payment_id = ? AND currency = 'BRL' AND status = 'succeeded'");
        $sumRefunds->execute([$paymentId]);
        $refundedAmount = (int) $sumRefunds->fetchColumn();

        if ($refundedAmount >= $expectedAmount) {
            $shouldCancelOrder = !in_array($order['status'], ['Cancelado', 'Entregue'], true);
            $restoreStatus = $order['status'];
            if ($restoreStatus === 'Solicitou Cancelamento') {
                $pendingCancel = $conn->prepare('SELECT id, status_anterior FROM pedido_cancelamentos WHERE pedido_id = ? AND status = "pendente" ORDER BY id DESC LIMIT 1 FOR UPDATE');
                $pendingCancel->execute([$order['id']]);
                $pending = $pendingCancel->fetch(PDO::FETCH_ASSOC);
                $restoreStatus = (string) ($pending['status_anterior'] ?? '');
                if ($pending) {
                    $markCancelled = $conn->prepare('UPDATE pedido_cancelamentos SET status = "aprovado", atualizado_em = NOW() WHERE id = ?');
                    $markCancelled->execute([$pending['id']]);
                }
            }

            if ($shouldCancelOrder && $restoreStatus === 'Em Preparo') {
                $orderItems = $conn->prepare('SELECT ID_PRODUTO, QUANTIDADE FROM ITEM_PEDIDO WHERE ID_PEDIDO = ?');
                $orderItems->execute([$order['id']]);
                $restoreStock = $conn->prepare('UPDATE produtos SET estoque = estoque + ? WHERE id = ?');
                foreach ($orderItems->fetchAll(PDO::FETCH_ASSOC) as $item) {
                    $restoreStock->execute([(int) $item['QUANTIDADE'], (int) $item['ID_PRODUTO']]);
                }
            }

            $cancelledStatus = $shouldCancelOrder ? 'Cancelado' : $order['status'];
            $update = $conn->prepare("UPDATE pedidos SET status_pagamento = 'estornado', status = ?, motivo_cancelamento = COALESCE(motivo_cancelamento, 'Estorno confirmado via Hyperswitch') WHERE id = ?");
            $update->execute([$cancelledStatus, $order['id']]);
        } elseif ($refundedAmount > 0) {
            $update = $conn->prepare("UPDATE pedidos SET status_pagamento = 'reembolso_parcial' WHERE id = ?");
            $update->execute([$order['id']]);
        } elseif ($refundStatus === 'failed') {
            $update = $conn->prepare("UPDATE pedidos SET status_pagamento = 'pago' WHERE id = ? AND status_pagamento = 'reembolso_pendente'");
            $update->execute([$order['id']]);
        } elseif ($refundStatus === 'review') {
            $update = $conn->prepare("UPDATE pedidos SET status_pagamento = 'reembolso_pendente' WHERE id = ?");
            $update->execute([$order['id']]);
        }
    } else {
        $amount = $payment['amount'] ?? null;
        if (!is_numeric($amount) || (int) $amount !== $expectedAmount || $currency !== 'BRL') {
            $conn->rollBack();
            http_response_code(400);
            echo json_encode(['error' => 'Valor ou moeda do pagamento não correspondem ao pedido.']);
            exit;
        }

        if (in_array($eventType, $paidEvents, true)) {
            $update = $conn->prepare("UPDATE pedidos SET status_pagamento = 'pago', status = CASE WHEN status IN ('Aguardando Pagamento', 'pendente') THEN 'Aguardando Aprovação' ELSE status END WHERE id = ? AND status_pagamento IN ('pendente', 'iniciando', 'aguardando', 'falhou')");
            $update->execute([$order['id']]);
        } else {
            $update = $conn->prepare("UPDATE pedidos SET status_pagamento = 'falhou' WHERE id = ? AND status_pagamento IN ('pendente', 'iniciando', 'aguardando')");
            $update->execute([$order['id']]);
        }
    }

    $conn->commit();
    echo json_encode(['received' => true]);
} catch (JsonException) {
    http_response_code(400);
    echo json_encode(['error' => 'JSON inválido.']);
} catch (Throwable $error) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    error_log('Prime Coffee Hyperswitch webhook error: ' . $error->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Falha ao processar o evento.']);
}
