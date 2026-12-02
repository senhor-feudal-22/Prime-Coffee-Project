<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['cargo'] ?? '')) {
    http_response_code(403);
    exit('Acesso negado.');
}

require_once __DIR__ . '/../../../sql/conecta.php';
require_once __DIR__ . '/relatorio_service.php';

RelatorioPdfService::ensureSchema($conn);
$relatorios = RelatorioPdfService::listarRelatoriosSalvos($conn);
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histórico de Relatórios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, rgb(50, 25, 8) 0%, rgb(50, 25, 8) 100%);
            color: rgb(50, 25, 8);
        }
        .container-box {
            max-width: 1200px;
            margin: 50px auto;
            background: #fff;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 12px 35px rgba(0,0,0,0.18);
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }
        .badge {
            padding: 8px 12px;
            border-radius: 999px;
            background: #f7efe7;
            color: #3a230d;
            font-weight: 700;
            font-size: 12px;
        }
        table th {
            background: #f7efe7;
            color: #3a230d;
        }
        .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .btn-sm {
            padding: 0.35rem 0.75rem;
            font-size: 0.8rem;
        }
    </style>
<link rel="stylesheet" href="/ProgramaTCC/css/rodape_termos.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/rodape_termos.css') ?>">
    <link rel="stylesheet" href="/ProgramaTCC/css/page_animation.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/page_animation.css') ?>">
    <link rel="stylesheet" href="/ProgramaTCC/css/employee_product_links.css">
</head>
<body>

    <?php include __DIR__ . '/../DIR_HOME/UL_GRAFICO.php'?>
    <div class="container-box">
        <div class="page-header">
            <div>
                <h1 class="mb-1">Histórico e Gestão de Relatórios</h1>
                <p class="text-muted mb-0">Relatórios financeiros e gerenciais salvos no sistema</p>
            </div>
            <a href="../../produto/relatorios.php" class="btn btn-warning">Voltar ao relatório</a>
        </div>

        <div class="mb-3"><span class="badge"><?= count($relatorios) ?> registros</span></div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Data/Hora</th>
                        <th>Período do Relatório</th>
                        <th>Usuário</th>
                        <th>Tipo</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($relatorios)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Nenhum relatório foi salvo ainda.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($relatorios as $relatorio): ?>
                            <tr>
                                <td><?= (int)$relatorio['id'] ?></td>
                                <td><?= date('d/m/Y H:i:s', strtotime((string)$relatorio['data_geracao'])) ?></td>
                                <td><?= htmlspecialchars($relatorio['periodo_inicio'], ENT_QUOTES, 'UTF-8') ?> até <?= htmlspecialchars($relatorio['periodo_fim'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($relatorio['nome_usuario'] ?? 'Sistema', ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($relatorio['tipo_relatorio'] ?? 'financeiro', ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <div class="actions">
                                        <a href="visualizar_relatorio.php?id=<?= (int)$relatorio['id'] ?>" class="btn btn-sm btn-primary">Visualizar</a>
                                        <a href="download_relatorio.php?start=<?= urlencode((string)$relatorio['periodo_inicio']) ?>&end=<?= urlencode((string)$relatorio['periodo_fim']) ?>" class="btn btn-sm btn-warning">PDF</a>
                                        <form method="post" action="deletar_relatorio.php" onsubmit="return confirm('Deseja realmente excluir este relatório salvo?');" style="display:inline;">
                                            <input type="hidden" name="id" value="<?= (int)$relatorio['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-danger">Excluir</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php include_once __DIR__ . '/../DIR_HOME/Rodape.php'; ?>
</body>
</html>
