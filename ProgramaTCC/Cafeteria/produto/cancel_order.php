<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../../sql/conecta.php';
require_once __DIR__ . '/../Clientes/Processos/payment_security.php';
header('Content-Type: application/json; charset=utf-8');

if (empty($_SESSION['cargo']) || !in_array(strtolower($_SESSION['cargo']), ['gerente', 'owner', 'dono'], true)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Acesso negado']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST'
    || !is_string($_POST['csrf_token'] ?? null)
    || !hash_equals(payment_session_token(), $_POST['csrf_token'])
) {
    http_response_code($_SERVER['REQUEST_METHOD'] === 'POST' ? 403 : 405);
    echo json_encode(['ok' => false, 'error' => 'Requisição inválida ou sessão expirada.']);
    exit;
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;
$reason = is_string($_POST['motivo'] ?? null) ? trim($_POST['motivo']) : '';
if (!$id || $reason === '' || strlen($reason) > 1000) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'ID ou motivo de cancelamento inválido.']);
    exit;
}

try {
    $conn->beginTransaction();
    $stmt = $conn->prepare('SELECT status, status_pagamento, cliente_nome FROM pedidos WHERE id = ? FOR UPDATE');
    $stmt->execute([$id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$order) {
        throw new RuntimeException('Pedido não encontrado.');
    }
    if (in_array($order['status_pagamento'], ['pago', 'reembolso_pendente', 'reembolso_parcial'], true)) {
        throw new RuntimeException('Este pedido já foi pago. Faça o estorno no Hyperswitch antes de cancelar.');
    }
    if (in_array($order['status'], ['Cancelado', 'Entregue', 'Solicitou Cancelamento'], true)) {
        throw new RuntimeException('O status atual não permite o cancelamento direto.');
    }

    if ($order['status'] === 'Em Preparo') {
        $items = $conn->prepare('SELECT ID_PRODUTO, QUANTIDADE FROM ITEM_PEDIDO WHERE ID_PEDIDO = ?');
        $items->execute([$id]);
        $restoreStock = $conn->prepare('UPDATE produtos SET estoque = estoque + ? WHERE id = ?');
        foreach ($items->fetchAll(PDO::FETCH_ASSOC) as $item) {
            $restoreStock->execute([(int) $item['QUANTIDADE'], (int) $item['ID_PRODUTO']]);
        }
    }

    $cancel = $conn->prepare('INSERT INTO pedido_cancelamentos (pedido_id, cliente_nome, entregador_nome, motivo, tipo, status, status_anterior, criado_em) VALUES (?, ?, ?, ?, "direto", "aprovado", ?, NOW())');
    $cancel->execute([$id, $order['cliente_nome'], trim((string) ($_SESSION['nome'] ?? 'Gerente')), $reason, $order['status']]);
    $update = $conn->prepare("UPDATE pedidos SET status = 'Cancelado', motivo_cancelamento = ? WHERE id = ?");
    $update->execute([$reason, $id]);
    $conn->commit();
    echo json_encode(['ok' => true]);
} catch (Throwable $error) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    http_response_code($error->getMessage() === 'Pedido não encontrado.' ? 404 : 409);
    echo json_encode(['ok' => false, 'error' => $error->getMessage()]);
}