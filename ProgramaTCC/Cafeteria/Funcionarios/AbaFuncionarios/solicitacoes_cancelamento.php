<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['cargo']) || !in_array(strtolower($_SESSION['cargo']), ['caixa', 'gerente'], true)) {
    header('Location: ../Home/LoginFuncionario.php');
    exit;
}

require_once __DIR__ . '/../../../sql/conecta.php';
require_once __DIR__ . '/../../Clientes/Processos/payment_security.php';

$sql = 'SELECT c.id, c.pedido_id, c.cliente_nome, c.entregador_nome, c.motivo, c.criado_em, p.status AS status_pedido
        FROM pedido_cancelamentos c
        LEFT JOIN pedidos p ON p.id = c.pedido_id
        WHERE c.status = "pendente"
        ORDER BY c.criado_em DESC';

$stmt = $conn->query($sql);
$solicitacoes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitações de Cancelamento</title>
    <style>
        :root {
            --marrom-escuro: rgb(74, 38, 12);
            --marrom-profundo: #24160b;
            --marrom-claro: #7a4a1b;
            --dourado: #d2a24d;
            --dourado-claro: #f5d48f;
            --creme: #fffaf2;
            --cinza: #7e6e5c;
            --borda: #e7dcc8;
            --sucesso: #2d7a47;
            --erro: #a33d2e;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: rgb(74, 38, 12);
            color: rgb(74, 38, 12);
        }

        .page-shell {
            max-width: 1200px;
            margin: 40px auto;
            padding: 30px 24px 60px;
            background: #fffaf5;
            border-radius: 18px;
            box-shadow: 0 20px 46px rgba(0, 0, 0, 0.18);
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 24px;
            border-bottom: 3px solid var(--dourado);
            padding-bottom: 18px;
        }

        .page-header h1 {
            margin: 0;
            font-size: clamp(2rem, 3vw, 2.8rem);
            color: var(--marrom-escuro);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, var(--marrom-claro), var(--marrom-escuro));
            color: white;
            padding: 10px 18px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 0.82rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .table-wrap {
            overflow-x: auto;
            background: white;
            border-radius: 16px;
            border: 1px solid var(--borda);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 820px;
        }

        th, td {
            padding: 16px 18px;
            text-align: left;
            border-bottom: 1px solid var(--borda);
            vertical-align: middle;
        }

        thead th {
            background: var(--marrom-escuro);
            color: #fff;
            font-size: 0.76rem;
            letter-spacing: 0.11em;
            text-transform: uppercase;
            font-weight: 700;
        }

        tbody tr:hover {
            background: rgba(210, 162, 77, 0.08);
        }

        td {
            color: var(--marrom-profundo);
        }

        .pedido-id {
            font-weight: 800;
            color: var(--marrom-claro);
            font-family: Arial, sans-serif;
        }

        .motivo {
            max-width: 280px;
            line-height: 1.5;
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            border: none;
            border-radius: 10px;
            padding: 10px 14px;
            cursor: pointer;
            font-weight: 700;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.14);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--sucesso), #5ea16d);
            color: white;
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--erro), #c9644d);
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 60px 24px;
            color: var(--cinza);
            background: white;
            border: 1px dashed var(--borda);
            border-radius: 14px;
        }

        .empty-state h2 {
            margin: 0 0 10px;
            color: var(--marrom-escuro);
        }

        @media (max-width: 768px) {
            .page-shell {
                margin: 18px 12px;
                padding: 20px 14px 40px;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
<link rel="stylesheet" href="/ProgramaTCC/css/rodape_termos.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/rodape_termos.css') ?>">
    <link rel="stylesheet" href="/ProgramaTCC/css/page_animation.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/page_animation.css') ?>">
    <link rel="stylesheet" href="/ProgramaTCC/css/employee_product_links.css">
</head>
<body>
    <?php include_once __DIR__ . '/../DIR_HOME/UL_GRAFICO.php'; ?>

    <main class="page-shell">
        <div class="page-header">
            <h1>Solicitações de Cancelamento</h1>
            <span class="badge"><?= count($solicitacoes) ?> pendente(s)</span>
        </div>

        <?php if (empty($solicitacoes)): ?>
            <div class="empty-state">
                <h2>Nenhuma solicitação pendente</h2>
                <p>Os pedidos cancelados por entregadores aparecerão aqui para aprovação.</p>
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Pedido</th>
                            <th>Cliente</th>
                            <th>Entregador</th>
                            <th>Motivo</th>
                            <th>Data/Hora</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($solicitacoes as $solicitacao): ?>
                            <tr>
                                <td class="pedido-id">#<?= (int)$solicitacao['pedido_id'] ?></td>
                                <td><?= htmlspecialchars($solicitacao['cliente_nome'] ?? 'Cliente') ?></td>
                                <td><?= htmlspecialchars($solicitacao['entregador_nome'] ?? 'Não informado') ?></td>
                                <td class="motivo"><?= nl2br(htmlspecialchars($solicitacao['motivo'] ?? 'Sem motivo informado')) ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($solicitacao['criado_em'])) ?></td>
                                <td>
                                    <div class="actions">
                                        <button class="btn btn-success" onclick="processarCancelamento(<?= (int)$solicitacao['pedido_id'] ?>, 'aprovar_cancelamento')">Aprovar Cancelamento</button>
                                        <button class="btn btn-danger" onclick="processarCancelamento(<?= (int)$solicitacao['pedido_id'] ?>, 'rejeitar_cancelamento')">Rejeitar Solicitação</button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>

    <script>
        const employeeCsrfToken = <?= json_encode(payment_session_token(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        async function processarCancelamento(pedidoId, acao) {
            const confirmAction = acao === 'aprovar_cancelamento'
                ? 'Aprovar o cancelamento do pedido #' + pedidoId + '?'
                : 'Rejeitar a solicitação de cancelamento do pedido #' + pedidoId + '?';

            if (!confirm(confirmAction)) return;

            const fd = new FormData();
            fd.append('pedido_id', pedidoId);
            fd.append('acao', acao);
            fd.append('csrf_token', employeeCsrfToken);

            try {
                const res = await fetch('update_status.php', { method: 'POST', body: fd });
                const data = await res.json();
                if (data.ok) {
                    alert('Pedido #' + pedidoId + ' atualizado com sucesso.');
                    window.location.reload();
                    return;
                }
                alert('Erro: ' + (data.error || 'Não foi possível processar o pedido.'));
            } catch (error) {
                alert('Erro de conexão. Tente novamente.');
            }
        }
    </script>
<?php include_once __DIR__ . '/../DIR_HOME/Rodape.php'; ?>
</body>
</html>
