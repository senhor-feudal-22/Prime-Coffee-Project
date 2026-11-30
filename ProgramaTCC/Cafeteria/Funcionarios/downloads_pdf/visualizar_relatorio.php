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

$relatorioId = (int)($_GET['id'] ?? 0);
$relatorio = $relatorioId ? RelatorioPdfService::buscarRelatorioSalvo($conn, $relatorioId) : null;

if (!$relatorio) {
    http_response_code(404);
    exit('Relatório não encontrado.');
}

$jsonData = json_decode((string)($relatorio['json_data'] ?? '[]'), true);
$reportData = is_array($jsonData) && isset($jsonData['dados']) ? $jsonData['dados'] : RelatorioPdfService::getReportData($conn, $relatorio['periodo_inicio'], $relatorio['periodo_fim']);
$previewHtml = $relatorio['html_content'] ?? RelatorioPdfService::buildDashboardHtml($reportData, $relatorio['periodo_inicio'], $relatorio['periodo_fim'], $relatorio['tipo_relatorio']);
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visualização do Relatório</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #3a230d 0%, #4d2b10 100%);
            color: #2c1d0e;
            min-height: 100vh;
            font-family: Arial, sans-serif;
        }
        .container-box {
            max-width: 1200px;
            margin: 40px auto;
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
        .report-view {
            border-radius: 18px;
            overflow: hidden;
            background: #f7efe7;
            padding: 12px;
        }
        .btn-space {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        @media print {
            body { background: #fff !important; }
            .container-box {
                max-width: none;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }
            .page-header .btn-space,
            .page-header > a,
            .rodape,
            .grafico-navbar {
                display: none !important;
            }
            .report-view {
                padding: 0;
                overflow: visible;
                background: #fff;
            }
        }
    </style>
<link rel="stylesheet" href="/ProgramaTCC/css/rodape_termos.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/rodape_termos.css') ?>">
    <link rel="stylesheet" href="/ProgramaTCC/css/page_animation.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/page_animation.css') ?>">
    <link rel="stylesheet" href="/ProgramaTCC/css/employee_product_links.css">
</head>
<body>
    <div class="container-box">
        <div class="page-header">
            <div>
                <h1 class="mb-1">Visualização do Relatório</h1>
                <p class="text-muted mb-0"><?= htmlspecialchars($relatorio['titulo'] ?? 'Relatório salvo', ENT_QUOTES, 'UTF-8') ?></p>
            </div>
            <div class="btn-space">
                <a href="download_relatorio.php?start=<?= urlencode((string)$relatorio['periodo_inicio']) ?>&end=<?= urlencode((string)$relatorio['periodo_fim']) ?>" class="btn btn-warning" target="_blank">Baixar PDF</a>
                <a href="historico_downloads.php" class="btn btn-outline-dark">Voltar ao histórico</a>
            </div>
        </div>

        <div class="report-view">
            <?= $previewHtml ?>
        </div>
    </div>
    <?php include_once __DIR__ . '/../DIR_HOME/Rodape.php'; ?>
</body>
</html>
