<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

class RelatorioPdfService
{
    public static function ensureSchema(PDO $conn): void
    {
        $conn->exec("
            CREATE TABLE IF NOT EXISTS produto_logs (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                produto_id INT UNSIGNED NOT NULL,
                acao VARCHAR(20) NOT NULL,
                dados_anteriores JSON NULL,
                dados_novos JSON NULL,
                usuario_id INT UNSIGNED NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_produto_logs_produto_id (produto_id),
                INDEX idx_produto_logs_usuario (usuario_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        $conn->exec("
            CREATE TABLE IF NOT EXISTS relatorio_downloads (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                usuario_id INT UNSIGNED NULL,
                tipo_relatorio VARCHAR(100) NOT NULL,
                data_download TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_relatorio_downloads_usuario (usuario_id),
                INDEX idx_relatorio_downloads_data (data_download)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        $conn->exec("
            CREATE TABLE IF NOT EXISTS historico_relatorios (
               id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
               titulo VARCHAR(200) NOT NULL,
               tipo_relatorio VARCHAR(100) NOT NULL,
               periodo_inicio DATE NOT NULL,
               periodo_fim DATE NOT NULL,
               usuario_id INT UNSIGNED NULL,
               nome_usuario VARCHAR(150) NULL,
               data_geracao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
               json_data JSON NULL,
               html_content LONGTEXT NULL,
               INDEX idx_historico_relatorios_usuario (usuario_id),
               INDEX idx_historico_relatorios_data (data_geracao)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        $userNameColumn = $conn->query("SHOW COLUMNS FROM historico_relatorios LIKE 'nome_usuario'")->fetch(PDO::FETCH_ASSOC);
        if (!$userNameColumn) {
            $conn->exec('ALTER TABLE historico_relatorios ADD COLUMN nome_usuario VARCHAR(150) NULL AFTER usuario_id');
        }
    }

    public static function productImageSrc(string $imagePath): string
    {
        $imagePath = trim($imagePath);
        if (preg_match('~^https?://~i', $imagePath)) {
            return $imagePath;
        }

        $root = realpath(__DIR__ . '/../../');
        $relativePath = ltrim(str_replace('\\', '/', $imagePath), '/');
        if ($root !== false && $relativePath !== '' && !preg_match('~(^|/)\.\.(/|$)|^[A-Za-z]:~', $relativePath)) {
            $localPath = realpath($root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath));
            if ($localPath !== false
                && strpos($localPath, $root . DIRECTORY_SEPARATOR) === 0
                && is_file($localPath)
            ) {
                $imageInfo = @getimagesize($localPath);
                $contents = file_get_contents($localPath);
                if ($imageInfo !== false && $contents !== false) {
                    return 'data:' . $imageInfo['mime'] . ';base64,' . base64_encode($contents);
                }
            }
        }

        $scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $cafeteriaPosition = strpos($scriptPath, '/Cafeteria');
        $cafeteriaUrl = $cafeteriaPosition === false
            ? '/ProgramaTCC/Cafeteria'
            : substr($scriptPath, 0, $cafeteriaPosition + strlen('/Cafeteria'));

        return $cafeteriaUrl . '/img/LogoCafeteria.png';
    }

    public static function registrarProdutoLog(PDO $conn, int $produtoId, string $acao, array $dadosAnteriores = [], array $dadosNovos = [], ?int $usuarioId = null): void
    {
        self::ensureSchema($conn);

        $usuario = $usuarioId ?? (int)($_SESSION['id'] ?? 0);
        $acao = strtoupper(trim($acao));

        $stmt = $conn->prepare(
            'INSERT INTO produto_logs (produto_id, acao, dados_anteriores, dados_novos, usuario_id, created_at) VALUES (?, ?, ?, ?, ?, NOW())'
        );

        $stmt->execute([
            $produtoId,
            $acao,
            empty($dadosAnteriores) ? null : json_encode($dadosAnteriores, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
            empty($dadosNovos) ? null : json_encode($dadosNovos, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
            $usuario ?: null,
        ]);
    }

    public static function registrarDownload(PDO $conn, ?int $usuarioId, string $tipoRelatorio = 'financeiro'): void
    {
        self::ensureSchema($conn);

        $usuario = $usuarioId ?? (int)($_SESSION['id'] ?? 0);

        $stmt = $conn->prepare(
            'INSERT INTO relatorio_downloads (usuario_id, tipo_relatorio, data_download) VALUES (?, ?, NOW())'
        );

        $stmt->execute([
            $usuario ?: null,
            $tipoRelatorio,
        ]);
    }

    public static function salvarRelatorioSnapshot(PDO $conn, string $start, string $end, ?int $usuarioId = null, string $tipoRelatorio = 'financeiro', ?string $titulo = null): int
    {
        self::ensureSchema($conn);
        $data = self::getReportData($conn, $start, $end);
        return self::insertReportSnapshot($conn, $start, $end, $usuarioId, $tipoRelatorio, $titulo, $data);
    }

    private static function insertReportSnapshot(PDO $conn, string $start, string $end, ?int $usuarioId, string $tipoRelatorio, ?string $titulo, array $data): int
    {
        $usuario = $usuarioId ?? (int)($_SESSION['id'] ?? 0);
        $titulo = trim((string)($titulo ?: 'Relatório ' . $tipoRelatorio . ' - ' . $start . ' até ' . $end));

        $jsonData = json_encode([
            'tipo_relatorio' => $tipoRelatorio,
            'periodo' => ['inicio' => $start, 'fim' => $end],
            'dados' => $data,
        ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);

        $htmlContent = self::buildDashboardHtml($data, $start, $end, $tipoRelatorio);

        $nomeUsuario = trim((string) ($_SESSION['nome'] ?? $_SESSION['nome_funcionario'] ?? $_SESSION['gmail'] ?? 'Sistema'));
        $stmt = $conn->prepare(
            'INSERT INTO historico_relatorios (titulo, tipo_relatorio, periodo_inicio, periodo_fim, usuario_id, nome_usuario, data_geracao, json_data, html_content)
             VALUES (?, ?, ?, ?, ?, ?, NOW(), ?, ?)'
        );

        $stmt->execute([
            $titulo,
            $tipoRelatorio,
            $start,
            $end,
            $usuario ?: null,
            $nomeUsuario !== '' ? $nomeUsuario : 'Sistema',
            $jsonData,
            $htmlContent,
        ]);

        return (int)$conn->lastInsertId();
    }

    public static function listarRelatoriosSalvos(PDO $conn): array
    {
        self::ensureSchema($conn);

        $stmt = $conn->query(
            "SELECT hr.id, hr.titulo, hr.tipo_relatorio, hr.periodo_inicio, hr.periodo_fim, hr.data_geracao, COALESCE(hr.nome_usuario, f.NOME_FUNCIONARIO, 'Sistema') AS nome_usuario
             FROM historico_relatorios hr
             LEFT JOIN FUNCIONARIOS f ON f.ID_FUNCIONARIO = hr.usuario_id
             ORDER BY hr.data_geracao DESC"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function buscarRelatorioSalvo(PDO $conn, int $id): ?array
    {
        self::ensureSchema($conn);

        $stmt = $conn->prepare(
            "SELECT hr.*, COALESCE(hr.nome_usuario, f.NOME_FUNCIONARIO, 'Sistema') AS nome_usuario
             FROM historico_relatorios hr
             LEFT JOIN FUNCIONARIOS f ON f.ID_FUNCIONARIO = hr.usuario_id
             WHERE hr.id = ?"
        );
        $stmt->execute([$id]);
        $relatorio = $stmt->fetch(PDO::FETCH_ASSOC);

        return $relatorio ?: null;
    }

    public static function excluirRelatorio(PDO $conn, int $id): bool
    {
        self::ensureSchema($conn);

        $stmt = $conn->prepare('DELETE FROM historico_relatorios WHERE id = ?');
        $stmt->execute([$id]);

        return $stmt->rowCount() > 0;
    }

    public static function getReportData(PDO $conn, string $start, string $end): array
    {
        $startDate = $start . ' 00:00:00';
        $endDate = $end . ' 23:59:59';
        $params = [$startDate, $endDate];

        $metricsStmt = $conn->prepare(
            "SELECT COUNT(*) AS pedidos,
                   COALESCE(SUM(total_pedido), 0) AS faturamento,
                   COALESCE(AVG(total_pedido), 0) AS ticket_medio,
                   COUNT(*) AS entregues,
                   0 AS cancelados
             FROM pedidos
             WHERE data_pedido BETWEEN ? AND ?
               AND LOWER(TRIM(status)) = 'entregue'"
        );
        $metricsStmt->execute($params);
        $metrics = $metricsStmt->fetch(PDO::FETCH_ASSOC) ?: [];

        $stockStmt = $conn->query(
            'SELECT COUNT(*) AS produtos,
                   COALESCE(SUM(estoque), 0) AS unidades,
                   SUM(estoque = 0) AS esgotados,
                   SUM(estoque BETWEEN 1 AND 5) AS estoque_baixo
             FROM produtos'
        );
        $stock = $stockStmt->fetch(PDO::FETCH_ASSOC) ?: [];

        $historyStmt = $conn->prepare(
            "SELECT DATE(data_pedido) AS dia,
                   COUNT(*) AS pedidos,
                   COALESCE(SUM(total_pedido), 0) AS faturamento
             FROM pedidos
             WHERE data_pedido BETWEEN ? AND ?
               AND LOWER(TRIM(status)) = 'entregue'
             GROUP BY DATE(data_pedido)
             ORDER BY dia DESC"
        );
        $historyStmt->execute($params);
        $history = $historyStmt->fetchAll(PDO::FETCH_ASSOC);

        $productsStmt = $conn->prepare(
            "SELECT p.id,
                   p.nome,
                   p.marca,
                   p.modelo,
                   p.imagem_url,
                   SUM(i.QUANTIDADE) AS unidades,
                   SUM(i.SUBTOTAL) AS faturamento,
                   SUM(i.SUBTOTAL) / NULLIF(SUM(i.QUANTIDADE), 0) AS preco_unitario
             FROM ITEM_PEDIDO i
             JOIN pedidos ped ON ped.id = i.ID_PEDIDO
             JOIN produtos p ON p.id = i.ID_PRODUTO
             WHERE ped.data_pedido BETWEEN ? AND ?
               AND LOWER(TRIM(ped.status)) = 'entregue'
             GROUP BY p.id, p.nome, p.marca, p.modelo, p.imagem_url
             ORDER BY unidades DESC, p.nome ASC"
        );
        $productsStmt->execute([$startDate, $endDate]);
        $products = $productsStmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            'metrics' => $metrics,
            'stock' => $stock,
            'history' => $history,
            'products' => $products,
            'range' => ['start' => $start, 'end' => $end],
        ];
    }

    public static function buildDashboardHtml(array $data, string $start, string $end, string $tipoRelatorio = 'financeiro'): string
    {
        $metrics = $data['metrics'] ?? [];
        $stock = $data['stock'] ?? [];
        $history = $data['history'] ?? [];
        $products = $data['products'] ?? [];
        $chartSvg = self::buildPieChartSvg($products);
        $totalSoldUnits = array_sum(array_map(static function ($product): int {
            return (int)($product['unidades'] ?? 0);
        }, $products));

        $formatter = static fn($value) => 'R$ ' . number_format((float)$value, 2, ',', '.');

        $productRows = empty($products)
            ? '<tr><td colspan="6" class="text-muted">Nenhum registro encontrado.</td></tr>'
            : implode('', array_map(function ($product) use ($formatter, $totalSoldUnits) {
               $name = htmlspecialchars((string)($product['nome'] ?? 'Produto'), ENT_QUOTES, 'UTF-8');
               $details = htmlspecialchars(trim((string)($product['marca'] ?? '') . ' · ' . (string)($product['modelo'] ?? '')), ENT_QUOTES, 'UTF-8');
               $image = htmlspecialchars(self::productImageSrc((string)($product['imagem_url'] ?? '')), ENT_QUOTES, 'UTF-8');
               $quantity = (int)($product['unidades'] ?? 0);
               $percentage = $totalSoldUnits > 0 ? number_format(($quantity / $totalSoldUnits) * 100, 1, ',', '.') . '%' : '0,0%';
               return '<tr><td><img src="' . $image . '" alt="' . $name . '" style="width:48px;height:48px;object-fit:cover;border-radius:8px;"></td><td><strong>' . $name . '</strong><br><small>' . $details . '</small></td><td>' . $quantity . '</td><td>' . $percentage . '</td><td>' . $formatter((float)($product['preco_unitario'] ?? 0)) . '</td><td>' . $formatter((float)($product['faturamento'] ?? 0)) . '</td></tr>';
            }, $products));

        $historyRows = empty($history)
            ? '<tr><td colspan="3" class="text-muted">Nenhum registro encontrado para este período.</td></tr>'
            : implode('', array_map(function ($day) use ($formatter) {
               $date = $day['dia'] ?? null;
               return '<tr><td>' . ($date ? date('d/m/Y', strtotime((string)$date)) : '-') . '</td><td>' . (int)($day['pedidos'] ?? 0) . '</td><td>' . $formatter((float)($day['faturamento'] ?? 0)) . '</td></tr>';
            }, $history));

        return '
        <div style="font-family: Arial, sans-serif; color: #3a230d; background: #f7efe7; padding: 24px; border-radius: 20px;">
            <div style="background: linear-gradient(135deg, #3a230d 0%, #5d3512 100%); color: #fff; padding: 28px 30px; border-radius: 18px; margin-bottom: 18px;">
               <div style="font-size: 26px; font-weight: 700; letter-spacing: 0.04em;">Prime Coffee</div>
               <div style="font-size: 12px; opacity: 0.8; margin-top: 8px;">' . htmlspecialchars(ucfirst((string)$tipoRelatorio), ENT_QUOTES, 'UTF-8') . ' · período: ' . htmlspecialchars($start, ENT_QUOTES, 'UTF-8') . ' até ' . htmlspecialchars($end, ENT_QUOTES, 'UTF-8') . '</div>
            </div>

            <div style="display:flex; gap:12px; flex-wrap:wrap; margin-bottom:18px;">
               <div style="flex:1; min-width:180px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:16px;">
                   <small style="display:block; color:#7c624f; text-transform:uppercase; font-size:11px; font-weight:700; margin-bottom:8px;">Faturamento</small>
                   <strong style="font-size:22px; color:#2d1b0d;">' . $formatter((float)($metrics['faturamento'] ?? 0)) . '</strong>
               </div>
               <div style="flex:1; min-width:180px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:16px;">
                   <small style="display:block; color:#7c624f; text-transform:uppercase; font-size:11px; font-weight:700; margin-bottom:8px;">Pedidos</small>
                   <strong style="font-size:22px; color:#2d1b0d;">' . (int)($metrics['pedidos'] ?? 0) . '</strong>
               </div>
               <div style="flex:1; min-width:180px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:16px;">
                   <small style="display:block; color:#7c624f; text-transform:uppercase; font-size:11px; font-weight:700; margin-bottom:8px;">Ticket Médio</small>
                   <strong style="font-size:22px; color:#2d1b0d;">' . $formatter((float)($metrics['ticket_medio'] ?? 0)) . '</strong>
               </div>
               <div style="flex:1; min-width:180px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:16px;">
                   <small style="display:block; color:#7c624f; text-transform:uppercase; font-size:11px; font-weight:700; margin-bottom:8px;">Entregues</small>
                   <strong style="font-size:22px; color:#2d1b0d;">' . (int)($metrics['entregues'] ?? 0) . '</strong>
               </div>
            </div>

            <div style="display:flex; gap:18px; margin-bottom:18px; flex-wrap:wrap;">
               <div style="flex:1; min-width:260px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:18px;">
                   <div style="font-size:12px; font-weight:700; color:#7c624f; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:14px;">Indicadores de Estoque</div>
                   <p style="margin:0 0 8px;">Produtos cadastrados: <strong>' . (int)($stock['produtos'] ?? 0) . '</strong></p>
                   <p style="margin:0 0 8px;">Unidades disponíveis: <strong>' . (int)($stock['unidades'] ?? 0) . '</strong></p>
                   <p style="margin:0 0 8px;">Estoque baixo: <strong>' . (int)($stock['estoque_baixo'] ?? 0) . '</strong></p>
                   <p style="margin:0 0 8px;">Esgotados: <strong>' . (int)($stock['esgotados'] ?? 0) . '</strong></p>
                   <p style="margin:0;">Cancelados no período: <strong>' . (int)($metrics['cancelados'] ?? 0) . '</strong></p>
               </div>
               <div style="flex:1; min-width:260px; background:#fff; border:1px solid #e8dece; border-radius:12px; padding:18px;">
                   <div style="font-size:12px; font-weight:700; color:#7c624f; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:14px;">Produtos vendidos por quantidade</div>
                   <div style="display:flex; justify-content:center;">' . $chartSvg . '</div>
               </div>
            </div>

            <div style="background:#fff; border:1px solid #e8dece; border-radius:12px; padding:18px; margin-bottom:18px;">
                   <div style="font-size:12px; font-weight:700; color:#7c624f; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:14px;">Produtos entregues por item</div>
               <table style="width:100%; border-collapse:collapse; font-size:12px;">
                   <thead>
                       <tr>
                           <th style="border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;">Imagem</th>
                           <th style="border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;">Produto / linha</th>
                           <th style="border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;">Quantidade</th>
                           <th style="border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;">Participação</th>
                           <th style="border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;">Preço unitário médio</th>
                           <th style="border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;">Total vendido</th>
                       </tr>
                   </thead>                   <tbody>' . $productRows . '</tbody>
               </table>
            </div>

            <div style="background:#fff; border:1px solid #e8dece; border-radius:12px; padding:18px; margin-bottom:18px;">
               <div style="font-size:12px; font-weight:700; color:#7c624f; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:14px;">Histórico de vendas</div>
               <table style="width:100%; border-collapse:collapse; font-size:12px;">
                   <thead>
                       <tr>
                           <th style="border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;">Data</th>
                           <th style="border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;">Pedidos</th>
                           <th style="border-bottom:1px solid #eadfce; padding:8px 6px; text-align:left; background:#f7efe7; color:#3a230d;">Faturamento</th>
                       </tr>
                   </thead>
                   <tbody>' . $historyRows . '</tbody>
               </table>
            </div>

            <div style="margin-top:16px; font-size:11px; color:#7c624f; text-align:right;">Gerado em ' . date('d/m/Y H:i:s') . '</div>
        </div>';
    }

    public static function buildPieChartSvg(array $products): string
    {
        $total = 0;
        foreach ($products as $product) {
            $total += (int)($product['unidades'] ?? 0);
        }

        if ($total === 0) {
            return '<svg width="360" height="220" viewBox="0 0 360 220" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Gráfico em pizza sem dados">
               <circle cx="120" cy="110" r="76" fill="#f7f2ed" stroke="#d9c8b7" stroke-width="1"/>
               <text x="120" y="112" text-anchor="middle" font-size="14" font-family="Arial, sans-serif" fill="#6d4a2c">Sem dados</text>
            </svg>';
        }

        $colors = ['#8F5D20', '#F2AB3B', '#C98A48', '#4A260C', '#D9B07C', '#6B4A2F'];
        $cx = 120;
        $cy = 110;
        $radius = 76;
        $startAngle = 0;
        $segments = [];
        $visibleProducts = array_values(array_filter($products, static function ($product): bool {
            return (int)($product['unidades'] ?? 0) > 0;
        }));

        if (count($visibleProducts) === 1) {
            $product = $visibleProducts[0];
            $label = (string)($product['nome'] ?? 'Produto') . ': ' . (int)$product['unidades'] . ' (100%)';
            $segment = '<circle cx="' . $cx . '" cy="' . $cy . '" r="' . $radius . '" fill="' . $colors[0] . '"><title>' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</title></circle>';
            return '<svg width="360" height="220" viewBox="0 0 360 220" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Gráfico de pizza dos produtos vendidos">
                ' . $segment . '
                <circle cx="120" cy="110" r="40" fill="#ffffff" />
                <text x="120" y="114" text-anchor="middle" font-size="20" font-family="Arial, sans-serif" font-weight="700" fill="#3a230d">' . $total . '</text>
            </svg>';
        }

        foreach ($visibleProducts as $index => $product) {
            $value = (int)($product['unidades'] ?? 0);
            if ($value <= 0) {
               continue;
            }

            $percentage = ($value / $total) * 360;
            $endAngle = $startAngle + $percentage;
            $label = (string)($product['nome'] ?? 'Produto') . ': ' . $value . ' (' . number_format(($value / $total) * 100, 1, ',', '.') . '%)';
            $segments[] = self::describeSegment($cx, $cy, $radius, $startAngle, $endAngle, $colors[$index % count($colors)], $label);
            $startAngle = $endAngle;
        }

        return '<svg width="360" height="220" viewBox="0 0 360 220" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Gráfico de pizza dos produtos vendidos">
            <g>
               ' . implode("\n", $segments) . '
               <circle cx="120" cy="110" r="40" fill="#ffffff" />
               <text x="120" y="114" text-anchor="middle" font-size="20" font-family="Arial, sans-serif" font-weight="700" fill="#3a230d">' . $total . '</text>
            </g>
        </svg>';
    }

    private static function describeSegment(float $cx, float $cy, float $radius, float $startAngle, float $endAngle, string $color, string $label): string
    {
        $start = self::polarToCartesian($cx, $cy, $radius, $startAngle);
        $end = self::polarToCartesian($cx, $cy, $radius, $endAngle);
        $largeArcFlag = ($endAngle - $startAngle) > 180 ? 1 : 0;

        return '<path d="M ' . $cx . ' ' . $cy . '
            L ' . $start['x'] . ' ' . $start['y'] . '
            A ' . $radius . ' ' . $radius . ' 0 ' . $largeArcFlag . ' 1 ' . $end['x'] . ' ' . $end['y'] . '
            Z" fill="' . $color . '" stroke="#fff" stroke-width="2"><title>' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</title></path>';
    }

    private static function polarToCartesian(float $cx, float $cy, float $radius, float $angleInDegrees): array
    {
        $angleInRadians = deg2rad($angleInDegrees - 90);

        return [
            'x' => $cx + ($radius * cos($angleInRadians)),
            'y' => $cy + ($radius * sin($angleInRadians)),
        ];
    }

    public static function gerarPdfUnificado(PDO $conn, string $start, string $end, ?int $usuarioId = null): string
    {
        self::ensureSchema($conn);

        $data = self::getReportData($conn, $start, $end);
        $chartSvg = self::buildPieChartSvg($data['products'] ?? []);
        $totalSoldUnits = array_sum(array_map(static function ($product): int {
            return (int)($product['unidades'] ?? 0);
        }, $data['products'] ?? []));

        $formatter = static fn($value) => 'R$ ' . number_format((float)$value, 2, ',', '.');
        $html = '
        <html>
        <head>
            <meta charset="UTF-8">
            <style>
               body { font-family: Arial, sans-serif; background: #f7efe7; color: #3a230d; margin: 0; padding: 0; }
               .page { width: 100%; padding: 30px; box-sizing: border-box; }
               .header { background: linear-gradient(135deg, #3a230d 0%, #5d3512 100%); color: #fff; padding: 28px 30px; border-radius: 18px; margin-bottom: 18px; }
               .brand { font-size: 26px; font-weight: 700; letter-spacing: 0.04em; }
               .subtitle { font-size: 12px; opacity: 0.8; margin-top: 8px; }
               .metric-row { display: flex; gap: 12px; margin-bottom: 18px; }
               .metric { flex: 1; background: #fff; border: 1px solid #e8dece; border-radius: 12px; padding: 16px; }
               .metric small { display: block; color: #7c624f; text-transform: uppercase; font-size: 11px; font-weight: 700; margin-bottom: 8px; }
               .metric strong { font-size: 22px; color: #2d1b0d; }
               .panel { background: #fff; border: 1px solid #e8dece; border-radius: 12px; padding: 18px; margin-bottom: 18px; }
               .two-col { display: flex; gap: 18px; }
               .half { flex: 1; }
               .label { font-size: 12px; font-weight: 700; color: #7c624f; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 14px; }
               table { width: 100%; border-collapse: collapse; font-size: 12px; }
               th, td { border-bottom: 1px solid #eadfce; padding: 8px 6px; text-align: left; }
               th { background: #f7efe7; color: #3a230d; }
               .product-photo { width: 48px; height: 48px; border-radius: 8px; object-fit: cover; }
               .product-detail { color: #7c624f; font-size: 10px; }
               tr { page-break-inside: avoid; }
               .footer { margin-top: 18px; font-size: 11px; color: #7c624f; text-align: right; }
               .chart-wrap { display: flex; align-items: center; justify-content: center; padding: 8px 0; }
            </style>
        </head>
        <body>
            <div class="page">
               <div class="header">
                   <div class="brand">Prime Coffee</div>
                   <div class="subtitle">Relatório financeiro consolidado · período: ' . htmlspecialchars($start, ENT_QUOTES, 'UTF-8') . ' até ' . htmlspecialchars($end, ENT_QUOTES, 'UTF-8') . '</div>
               </div>

               <div class="metric-row">
                   <div class="metric"><small>Faturamento</small><strong>' . $formatter((float)($data['metrics']['faturamento'] ?? 0)) . '</strong></div>
                   <div class="metric"><small>Pedidos</small><strong>' . (int)($data['metrics']['pedidos'] ?? 0) . '</strong></div>
                   <div class="metric"><small>Ticket Médio</small><strong>' . $formatter((float)($data['metrics']['ticket_medio'] ?? 0)) . '</strong></div>
                   <div class="metric"><small>Entregues</small><strong>' . (int)($data['metrics']['entregues'] ?? 0) . '</strong></div>
               </div>

               <div class="two-col">
                   <div class="panel half">
                       <div class="label">Indicadores de Estoque</div>
                       <p>Produtos cadastrados: <strong>' . (int)($data['stock']['produtos'] ?? 0) . '</strong></p>
                       <p>Unidades disponíveis: <strong>' . (int)($data['stock']['unidades'] ?? 0) . '</strong></p>
                       <p>Estoque baixo: <strong>' . (int)($data['stock']['estoque_baixo'] ?? 0) . '</strong></p>
                       <p>Esgotados: <strong>' . (int)($data['stock']['esgotados'] ?? 0) . '</strong></p>
                       <p>Cancelados no período: <strong>' . (int)($data['metrics']['cancelados'] ?? 0) . '</strong></p>
                   </div>

                   <div class="panel half">
                       <div class="label">Produtos vendidos por quantidade</div>
                       <div class="chart-wrap">' . $chartSvg . '</div>
                   </div>
               </div>

               <div class="panel">
                   <div class="label">Produtos entregues por item</div>
                   <table>
                       <thead>
                           <tr>
                               <th>Imagem</th>
                               <th>Produto / linha</th>
                               <th>Quantidade</th>
                               <th>Participação</th>
                               <th>Preço unitário médio</th>
                               <th>Total vendido</th>
                           </tr>
                       </thead>
                       <tbody>
                           ' . (empty($data['products']) ? '<tr><td colspan="6">Nenhum registro encontrado.</td></tr>' : '') . '
                           ' . implode('', array_map(function ($product) use ($formatter, $totalSoldUnits) {
                               $name = htmlspecialchars((string)($product['nome'] ?? 'Produto'), ENT_QUOTES, 'UTF-8');
                               $details = htmlspecialchars(trim((string)($product['marca'] ?? '') . ' · ' . (string)($product['modelo'] ?? '')), ENT_QUOTES, 'UTF-8');
                               $image = htmlspecialchars(self::productImageSrc((string)($product['imagem_url'] ?? '')), ENT_QUOTES, 'UTF-8');
                               $quantity = (int)($product['unidades'] ?? 0);
                               $percentage = $totalSoldUnits > 0 ? number_format(($quantity / $totalSoldUnits) * 100, 1, ',', '.') . '%' : '0,0%';
                               return '<tr><td><img class="product-photo" src="' . $image . '" alt="' . $name . '"></td><td><strong>' . $name . '</strong><br><span class="product-detail">' . $details . '</span></td><td>' . $quantity . '</td><td>' . $percentage . '</td><td>' . $formatter((float)($product['preco_unitario'] ?? 0)) . '</td><td>' . $formatter((float)($product['faturamento'] ?? 0)) . '</td></tr>';
                           }, $data['products'])) . '
                       </tbody>
                   </table>
               </div>

               <div class="panel">
                   <div class="label">Histórico de vendas</div>
                   <table>
                       <thead>
                           <tr>
                               <th>Data</th>
                               <th>Pedidos</th>
                               <th>Faturamento</th>
                           </tr>
                       </thead>
                       <tbody>
                           ' . (empty($data['history']) ? '<tr><td colspan="3">Nenhum registro encontrado para este período.</td></tr>' : '') . '
                           ' . implode('', array_map(function ($day) use ($formatter) {
                               $date = $day['dia'] ?? null;
                               return '<tr><td>' . ($date ? date('d/m/Y', strtotime((string)$date)) : '-') . '</td><td>' . (int)($day['pedidos'] ?? 0) . '</td><td>' . $formatter((float)($day['faturamento'] ?? 0)) . '</td></tr>';
                           }, $data['history'])) . '
                       </tbody>
                   </table>
               </div>

               <div class="footer">Gerado em ' . date('d/m/Y H:i:s') . '</div>
            </div>
        </body>
        </html>';

        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Arial');
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $directory = __DIR__ . '/tmp';
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new RuntimeException('Não foi possível criar o diretório temporário do relatório.');
        }

        $filename = 'relatorio_prime_coffee_' . date('Ymd_His') . '_' . uniqid() . '.pdf';
        $path = $directory . '/' . $filename;
        if (file_put_contents($path, $dompdf->output()) === false) {
            throw new RuntimeException('Não foi possível gravar o arquivo PDF do relatório.');
        }

        $downloadUserId = $usuarioId ?? (int)($_SESSION['id'] ?? 0);
        try {
            $conn->beginTransaction();
            $downloadStmt = $conn->prepare(
                'INSERT INTO relatorio_downloads (usuario_id, tipo_relatorio, data_download) VALUES (?, ?, NOW())'
            );
            $downloadStmt->execute([$downloadUserId ?: null, 'financeiro']);
            self::insertReportSnapshot($conn, $start, $end, $downloadUserId, 'financeiro', null, $data);
            $conn->commit();
        } catch (Throwable $error) {
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }
            if (is_file($path)) {
                unlink($path);
            }
            throw $error;
        }

        return $path;
    }
}
