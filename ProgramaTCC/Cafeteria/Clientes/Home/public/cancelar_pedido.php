<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, private');

if (empty($_SESSION['cliente_id']) || filter_var($_SESSION['cliente_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
    http_response_code(401);
    echo json_encode(['error' => 'Faça login para cancelar um pedido.']);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    echo json_encode(['error' => 'Método não permitido.']);
    exit;
}

require_once __DIR__ . '/../../../../sql/conecta.php';
require_once __DIR__ . '/../../Processos/payment_security.php';

final class CustomerOrderCancellationException extends RuntimeException
{
}

if (!is_string($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    echo json_encode(['error' => 'Sessão expirada. Atualize a página e tente novamente.']);
    exit;
}
$expectedToken = payment_session_token();
if (!hash_equals($expectedToken, $_POST['csrf_token'])) {
    http_response_code(403);
    echo json_encode(['error' => 'Sessão expirada. Atualize a página e tente novamente.']);
    exit;
}

$orderId = filter_var($_POST['pedido_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($orderId === false) {
    http_response_code(400);
    echo json_encode(['error' => 'Pedido inválido.']);
    exit;
}

try {
    $conn->beginTransaction();
    $stmt = $conn->prepare(
        'SELECT id, cliente_id, cliente_nome, status, status_pagamento
         FROM pedidos
         WHERE id = ? AND cliente_id = ?
         FOR UPDATE'
    );
    $stmt->execute([(int) $orderId, (int) $_SESSION['cliente_id']]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$order) {
        throw new CustomerOrderCancellationException('Pedido não encontrado.', 404);
    }

    $currentStatus = str_replace('_', ' ', strtolower(trim((string) $order['status'])));
    $paymentStatusNormalized = strtolower(trim((string) ($order['status_pagamento'] ?? '')));
    $isAwaitingApprovalWithPendingPayment = in_array($currentStatus, ['aguardando aprovação', 'aguardando aprovacao'], true)
        && in_array($paymentStatusNormalized, ['pendente', 'falhou'], true);
    $isCancellableStatus = in_array($currentStatus, ['pendente', 'em preparo', 'aguardando pagamento'], true)
        || $isAwaitingApprovalWithPendingPayment;
    if (!$isCancellableStatus) {
        throw new CustomerOrderCancellationException('Este pedido não pode mais ser cancelado pelo cliente.', 409);
    }
    if (in_array($paymentStatusNormalized, ['pago', 'iniciando', 'aguardando', 'reembolso_pendente', 'reembolso_parcial', 'estornado'], true)) {
        throw new CustomerOrderCancellationException('O pagamento foi confirmado ou está em andamento. Fale com o atendimento para cancelar.', 409);
    }

    if ($currentStatus === 'em preparo') {
        $items = $conn->prepare('SELECT ID_PRODUTO, QUANTIDADE FROM ITEM_PEDIDO WHERE ID_PEDIDO = ?');
        $items->execute([(int) $orderId]);
        $restoreStock = $conn->prepare('UPDATE produtos SET estoque = estoque + ? WHERE id = ?');
        foreach ($items->fetchAll(PDO::FETCH_ASSOC) as $item) {
            $restoreStock->execute([(int) $item['QUANTIDADE'], (int) $item['ID_PRODUTO']]);
        }
    }

    $reason = 'Cancelado pelo cliente';
    $cancelLog = $conn->prepare(
        'INSERT INTO pedido_cancelamentos
            (pedido_id, cliente_nome, entregador_nome, motivo, tipo, status, status_anterior, criado_em)
         VALUES (?, ?, NULL, ?, "direto", "aprovado", ?, NOW())'
    );
    $cancelLog->execute([(int) $orderId, (string) $order['cliente_nome'], $reason, (string) $order['status']]);

    $update = $conn->prepare(
        "UPDATE pedidos SET status = 'Cancelado', motivo_cancelamento = ? WHERE id = ? AND cliente_id = ?"
    );
    $update->execute([$reason, (int) $orderId, (int) $_SESSION['cliente_id']]);
    if ($update->rowCount() !== 1) {
        throw new CustomerOrderCancellationException('Não foi possível atualizar o pedido.', 409);
    }

    $conn->commit();
    echo json_encode(['ok' => true, 'status' => 'Cancelado']);
} catch (CustomerOrderCancellationException $error) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    http_response_code(in_array($error->getCode(), [404, 409], true) ? $error->getCode() : 409);
    echo json_encode(['error' => $error->getMessage()]);
} catch (Throwable $error) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    error_log('Prime Coffee customer order cancellation failed: ' . $error->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Não foi possível cancelar o pedido agora. Tente novamente.']);
}
