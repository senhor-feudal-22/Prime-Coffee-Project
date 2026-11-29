<?php
declare(strict_types=1);
require_once __DIR__ . '/../../../sql/conecta.php';
require_once __DIR__ . '/payment_security.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, private');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit;
}

try {
    $input = json_decode((string) file_get_contents('php://input'), true, 16, JSON_THROW_ON_ERROR);
    if (!is_array($input)) {
        throw new JsonException('Expected an object.');
    }
    $code = is_string($input['codigo'] ?? null) ? trim($input['codigo']) : '';
    $claims = decode_order_tracking_code($code);
    if ($claims === null) {
        http_response_code(404);
        echo json_encode(['error' => 'Pedido não encontrado.']);
        exit;
    }

    $stmt = $conn->prepare('SELECT id, status, motivo_cancelamento, status_pagamento, codigo_rastreio FROM pedidos WHERE id = ? LIMIT 1');
    $stmt->execute([$claims['order_id']]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$order || !tracking_code_matches_order($code, $order)) {
        http_response_code(404);
        echo json_encode(['error' => 'Pedido não encontrado.']);
        exit;
    }

    echo json_encode([
        'status' => (string) $order['status'],
        'cancellation_reason' => (string) ($order['motivo_cancelamento'] ?? ''),
        'status_pagamento' => (string) $order['status_pagamento'],
        'status_label' => order_status_label((string) $order['status']),
        'payment_label' => payment_status_label((string) $order['status_pagamento']),
    ]);
} catch (JsonException) {
    http_response_code(400);
    echo json_encode(['error' => 'Requisição inválida.']);
} catch (Throwable $error) {
    error_log('Prime Coffee order status error: ' . $error->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Não foi possível consultar o pedido.']);
}
