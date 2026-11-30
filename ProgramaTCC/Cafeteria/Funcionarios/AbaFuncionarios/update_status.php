<?php
session_start();
require_once __DIR__ . '/../../../sql/conecta.php';
require_once __DIR__ . '/../../Clientes/Processos/payment_security.php';
require_once __DIR__ . '/../../Clientes/Processos/pix_manual_config.php';
header('Content-Type: application/json; charset=utf-8');

if (empty($_SESSION['cargo'])) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => 'Acesso negado']);
    exit;
}

if (!is_string($_POST['csrf_token'] ?? null) || !hash_equals(payment_session_token(), $_POST['csrf_token'])) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Sessão expirada. Atualize a página e tente novamente.']);
    exit;
}

$pedido_id = filter_var($_POST['pedido_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;
$acao = is_string($_POST['acao'] ?? null) ? $_POST['acao'] : '';
$role = strtolower(trim((string)($_SESSION['cargo'] ?? '')));
$motivo = is_string($_POST['motivo'] ?? null) ? trim($_POST['motivo']) : '';
$motivo = $motivo !== '' ? $motivo : 'Sem motivo informado';

$allowed = false;
$new_status = '';
$delete = false;
$directCancel = false;
$requestCancel = false;
$approveCancel = false;
$rejectCancel = false;
$confirmPixPayment = false;

switch ($acao) {
    case 'aprovar':
        if (in_array($role, ['gerente', 'caixa'])) {
            $new_status = 'Em Preparo';
            $allowed = true;
        }
        break;
    case 'pronto':
        if (in_array($role, ['barista', 'gerente'])) {
            $new_status = 'A Caminho';
            $allowed = true;
        }
        break;
    case 'entregue':
        if (in_array($role, ['entregador', 'gerente'])) {
            $new_status = 'Entregue';
            $allowed = true;
        }
        break;
    case 'cancelar':
        if (in_array($role, ['gerente', 'caixa'])) {
            $new_status = 'Cancelado';
            $allowed = true;
            $directCancel = true;
        }
        break;
    case 'solicitar_cancelamento':
        if (in_array($role, ['entregador', 'gerente'])) {
            $allowed = true;
            $requestCancel = true;
        }
        break;
    case 'aprovar_cancelamento':
        if (in_array($role, ['gerente', 'caixa'])) {
            $allowed = true;
            $approveCancel = true;
        }
        break;
    case 'rejeitar_cancelamento':
        if (in_array($role, ['gerente', 'caixa'])) {
            $allowed = true;
            $rejectCancel = true;
        }
        break;
    case 'confirmar_pagamento_pix':
        if (in_array($role, ['gerente', 'caixa'])) {
            $allowed = true;
            $confirmPixPayment = true;
        }
        break;
    case 'delete':
        if (in_array($role, ['gerente', 'barista'])) {
            $allowed = true;
            $delete = true;
        }
        break;
}

if (!$allowed) {
    echo json_encode(['ok' => false, 'error' => 'Permissão negada']);
    exit;
}

if (!empty($delete)) {
    $stmt = $conn->prepare('DELETE FROM pedidos WHERE id = ?');
    $ok = $stmt->execute([$pedido_id]);
    if ($ok) {
        echo json_encode(['ok' => true, 'deleted' => true]);
    } else {
        echo json_encode(['ok' => false, 'error' => 'Erro ao excluir pedido']);
    }
    exit;
}

try {
    $conn->beginTransaction();

    $stmt = $conn->prepare('SELECT status, items, status_pagamento, forma_pagamento FROM pedidos WHERE id = ? FOR UPDATE');
    $stmt->execute([$pedido_id]);
    $pedido = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$pedido) {
        throw new RuntimeException('Pedido não encontrado');
    }

    if ($confirmPixPayment) {
        $formaPagamento = trim((string) ($pedido['forma_pagamento'] ?? ''));
        $statusAtualPedido = trim((string) ($pedido['status'] ?? ''));
        $statusPagamentoAtual = strtolower(trim((string) ($pedido['status_pagamento'] ?? '')));
        $pixManualMethod = defined('PIX_MANUAL_METHOD') ? PIX_MANUAL_METHOD : 'PIX Manual';

        if ($formaPagamento !== $pixManualMethod || $statusAtualPedido === 'Cancelado' || $statusPagamentoAtual === 'pago') {
            throw new RuntimeException('Este pedido não está elegível para confirmação manual de pagamento PIX.');
        }

        $novoStatusPedido = in_array($statusAtualPedido, ['Aguardando Pagamento', 'pendente'], true) ? 'Aguardando Aprovação' : $statusAtualPedido;
        $stmt = $conn->prepare(
            "UPDATE pedidos SET status_pagamento = 'pago', status = ? WHERE id = ?"
        );
        $stmt->execute([$novoStatusPedido, $pedido_id]);

        $conn->commit();
        echo json_encode([
            'ok' => true,
            'confirmed' => true,
            'new_status' => $novoStatusPedido,
            'new_payment_status' => 'pago',
        ]);
        exit;
    }
    if ($requestCancel) {
        $statusAtual = trim((string)($pedido['status'] ?? ''));
        if ($statusAtual === 'Cancelado' || $statusAtual === 'Solicitou Cancelamento') {
            throw new RuntimeException('Este pedido já não está elegível para cancelamento.');
        }

        $nomeEntregador = trim((string)($_SESSION['nome'] ?? 'Entregador'));
        $stmt = $conn->prepare('SELECT id, status_anterior FROM pedido_cancelamentos WHERE pedido_id = ? AND status = "pendente" ORDER BY id DESC LIMIT 1 FOR UPDATE');
        $stmt->execute([$pedido_id]);
        $cancelamentoExistente = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($cancelamentoExistente) {
            throw new RuntimeException('Já existe uma solicitação pendente para este pedido.');
        }

        $stmt = $conn->prepare('INSERT INTO pedido_cancelamentos (pedido_id, cliente_nome, entregador_nome, motivo, tipo, status, status_anterior, criado_em) VALUES (?, ?, ?, ?, "solicitado", "pendente", ?, NOW())');
        $stmt->execute([
            $pedido_id,
            trim((string)($pedido['cliente_nome'] ?? 'Cliente')),
            $nomeEntregador,
            $motivo,
            $statusAtual,
        ]);

        $stmt = $conn->prepare('UPDATE pedidos SET status = ?, motivo_cancelamento = ? WHERE id = ?');
        $stmt->execute(['Solicitou Cancelamento', $motivo, $pedido_id]);

        $conn->commit();
        echo json_encode(['ok' => true, 'new_status' => 'Solicitou Cancelamento']);
        exit;
    }
    $statusPagamentoPedido = strtolower(trim((string) ($pedido['status_pagamento'] ?? '')));
    if ($acao === 'aprovar'
        && $pedido['forma_pagamento'] !== 'Dinheiro'
        && $statusPagamentoPedido !== 'pago'
    ) {
        throw new RuntimeException('Este pedido só pode ser aprovado após a confirmação do pagamento.');
    }

    if (($directCancel || $approveCancel) && in_array($statusPagamentoPedido, ['pago', 'reembolso_pendente', 'reembolso_parcial'], true)) {
        $formaPagamento = trim((string) ($pedido['forma_pagamento'] ?? ''));
        if ($formaPagamento === PIX_MANUAL_METHOD) {
            throw new RuntimeException('Este pedido já foi pago via PIX Manual. Faça o estorno/reembolso conforme a política interna antes de cancelar.');
        }
        throw new RuntimeException('Este pedido já foi pago. Faça o estorno no painel Hyperswitch antes de cancelar.');
    }
    if ($directCancel && in_array($pedido['status'], ['Cancelado', 'Solicitou Cancelamento'], true)) {
        throw new RuntimeException('Este pedido já foi cancelado ou possui solicitação de cancelamento pendente.');
    }

    if ($approveCancel) {
        $stmt = $conn->prepare('SELECT id, motivo, status_anterior, tipo FROM pedido_cancelamentos WHERE pedido_id = ? AND status = "pendente" ORDER BY id DESC LIMIT 1 FOR UPDATE');
        $stmt->execute([$pedido_id]);
        $solicitacao = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$solicitacao) {
            throw new RuntimeException('Nenhuma solicitação pendente encontrada para este pedido.');
        }

        $statusAnterior = trim((string)($solicitacao['status_anterior'] ?? 'A Caminho'));
        $items = [];
        $itemStmt = $conn->prepare('SELECT ID_PRODUTO AS id, QUANTIDADE AS qty FROM ITEM_PEDIDO WHERE ID_PEDIDO = ?');
        $itemStmt->execute([$pedido_id]);
        $items = $itemStmt->fetchAll(PDO::FETCH_ASSOC);

        if (!empty($items)) {
            if ($statusAnterior === 'Em Preparo') {
                foreach ($items as $item) {
                    $qty = max(1, (int)($item['qty'] ?? 1));
                    $stockStmt = $conn->prepare('UPDATE produtos SET estoque = estoque + ? WHERE id = ?');
                    $stockStmt->execute([$qty, (int)($item['id'] ?? 0)]);
                }
            }
        }

        $stmt = $conn->prepare('UPDATE pedidos SET status = ?, motivo_cancelamento = ? WHERE id = ?');
        $stmt->execute(['Cancelado', $solicitacao['motivo'] ?? $motivo, $pedido_id]);

        $stmt = $conn->prepare('UPDATE pedido_cancelamentos SET status = "aprovado", atualizado_em = NOW() WHERE id = ?');
        $stmt->execute([$solicitacao['id']]);

        $conn->commit();
        echo json_encode(['ok' => true, 'new_status' => 'Cancelado']);
        exit;
    }

    if ($rejectCancel) {
        $stmt = $conn->prepare('SELECT id, status_anterior, motivo FROM pedido_cancelamentos WHERE pedido_id = ? AND status = "pendente" ORDER BY id DESC LIMIT 1 FOR UPDATE');
        $stmt->execute([$pedido_id]);
        $solicitacao = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$solicitacao) {
            throw new RuntimeException('Nenhuma solicitação pendente encontrada para este pedido.');
        }

        $novoStatus = trim((string)($solicitacao['status_anterior'] ?? 'A Caminho'));
        $stmt = $conn->prepare('UPDATE pedidos SET status = ?, motivo_cancelamento = NULL WHERE id = ?');
        $stmt->execute([$novoStatus, $pedido_id]);

        $stmt = $conn->prepare('UPDATE pedido_cancelamentos SET status = "rejeitado", atualizado_em = NOW() WHERE id = ?');
        $stmt->execute([$solicitacao['id']]);

        $conn->commit();
        echo json_encode(['ok' => true, 'new_status' => $novoStatus]);
        exit;
    }

    if ($directCancel) {
        if ($pedido['status'] === 'Em Preparo') {
            $itemStmt = $conn->prepare('SELECT ID_PRODUTO AS id, QUANTIDADE AS qty FROM ITEM_PEDIDO WHERE ID_PEDIDO = ?');
            $itemStmt->execute([$pedido_id]);
            foreach ($itemStmt->fetchAll(PDO::FETCH_ASSOC) as $item) {
                $stockStmt = $conn->prepare('UPDATE produtos SET estoque = estoque + ? WHERE id = ?');
                $stockStmt->execute([(int) $item['qty'], (int) $item['id']]);
            }
        }

        $stmt = $conn->prepare('INSERT INTO pedido_cancelamentos (pedido_id, cliente_nome, entregador_nome, motivo, tipo, status, status_anterior, criado_em) VALUES (?, ?, ?, ?, "direto", "aprovado", ?, NOW())');
        $stmt->execute([
            $pedido_id,
            trim((string)($pedido['cliente_nome'] ?? 'Cliente')),
            trim((string)($_SESSION['nome'] ?? 'Caixa')),
            $motivo,
            trim((string)($pedido['status'] ?? 'A Caminho')),
        ]);

        $stmt = $conn->prepare('UPDATE pedidos SET status = ?, motivo_cancelamento = ? WHERE id = ?');
        $stmt->execute([$new_status, $motivo, $pedido_id]);

        $conn->commit();
        echo json_encode(['ok' => true, 'new_status' => $new_status]);
        exit;
    }

    // O estoque só é baixado uma vez, na aprovação do pedido.
    if ($acao === 'aprovar' && in_array($pedido['status'], ['Aguardando Aprovação', 'pendente'], true)) {
        $stmt = $conn->prepare('SELECT ID_PRODUTO AS id, QUANTIDADE AS qty FROM ITEM_PEDIDO WHERE ID_PEDIDO = ?');
        $stmt->execute([$pedido_id]);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$items) {
            $legacyItems = json_decode($pedido['items'], true);
            foreach (is_array($legacyItems) ? $legacyItems : [] as $item) {
                $items[] = ['id' => (int)($item['id'] ?? 0), 'qty' => (int)($item['qty'] ?? 0)];
            }
        }

        foreach ($items as $item) {
            $quantity = max(1, (int)($item['qty'] ?? 1));
            $productId = (int) ($item['id'] ?? 0);
            $stockCheck = $conn->prepare('SELECT estoque FROM produtos WHERE id = ? FOR UPDATE');
            $stockCheck->execute([$productId]);
            $stock = $stockCheck->fetchColumn();
            if ($stock === null) {
                continue;
            }
            $stockStmt = $conn->prepare('UPDATE produtos SET estoque = estoque - ? WHERE id = ? AND estoque >= ?');
            $stockStmt->execute([$quantity, $productId, $quantity]);
            if ($stockStmt->rowCount() !== 1) {
                throw new RuntimeException('Estoque insuficiente');
            }
        }
    }

    $stmt = $conn->prepare('UPDATE pedidos SET status = ?, motivo_cancelamento = NULL WHERE id = ?');
    $stmt->execute([$new_status, $pedido_id]);
    $conn->commit();
    echo json_encode(['ok' => true, 'new_status' => $new_status]);
} catch (Throwable $error) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    $errorMessage = $error->getMessage();
    echo json_encode([
        'ok' => false,
        'error' => $errorMessage === 'Estoque insuficiente'
            ? 'Estoque insuficiente para aprovar o pedido'
            : $errorMessage,
    ]);
}
