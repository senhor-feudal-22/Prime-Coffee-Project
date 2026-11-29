<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['cargo'])) {
    header("Location: ../Home/LoginFuncionario.php");
    exit;
}
require_once __DIR__ . '/../../../sql/conecta.php';
require_once __DIR__ . '/../../Clientes/Processos/payment_security.php';
$stmt = $conn->query("SELECT * FROM pedidos WHERE status = 'Em Preparo' ORDER BY data_pedido DESC");
$pedidos = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
$pedidos = is_array($pedidos) ? $pedidos : [];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prime Coffee — Barista</title>

<style>
        :root {
            --cafe-profundo: rgb(74, 38, 12);
            --marrom-principal: rgb(143, 93, 32);
            --marrom-escuro: rgb(120, 74, 25);
            --caramelo: rgb(242, 171, 59);
            --caramelo-glow: rgba(242, 171, 59, 0.25);
            --cream: #fdfaf6;
            --cream-dark: #e8e0d9;
            --text-muted: #8a7e75;
            --fundo-mais-escuro: rgb(50, 25, 8);
            --card-bg: #ffffff;
            --sucesso: rgb(56, 120, 60);
            --sucesso-glow: rgba(56, 120, 60, 0.25);
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: Arial, sans-serif;
            background: rgb(74, 38, 12);
            margin: auto;
            flex-direction: column; 
        }

        body::after {
            content: '';
            position: fixed;
            top: 25%;
            right: -6%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(242,171,59,0.05) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        /* =========================================
           CABEÇALHO
           ========================================= */
        .cabecalho {
            background: linear-gradient(135deg, var(--cafe-profundo) 0%, rgb(90,50,18) 100%);
            box-shadow: 0 4px 20px rgba(0,0,0,0.25);
            position: sticky;
            top: 0;
            z-index: 1000;
            width: 100%;
            animation: slideDown 0.57s ease forwards;
        }

        @keyframes slideDown {
            from { transform: translateY(-100%); opacity: 0; }
            to   { transform: translateY(0); opacity: 1; }
        }

        .cabecalho nav {
            max-width: 1200px;
            margin: 0 auto;
            padding: 12px 24px;
        }

        .menu-navegacao {
            display: flex;
            align-items: center;
            justify-content: space-between;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .menu-navegacao img {
            height: 55px;
            object-fit: contain;
            transition: transform 0.4s cubic-bezier(0.22,1,0.36,1);
            filter: drop-shadow(0 2px 6px rgba(0,0,0,0.3));
        }

        .menu-navegacao img:hover {
            transform: scale(1.08) rotate(-1deg);
        }

        .menu-botoes { display: flex; align-items: center; gap: 8px; }

        .nav-link {
            color: var(--cream) !important;
            text-decoration: none;
            font-family: Arial, sans-serif;
            font-weight: 600;
            font-size: 20px;
            padding: 9px 18px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            background-color: var(--marrom-principal);
            color: #ffffff !important;
            transform: translateY(-1px);
        }

        .nav-link--cadastro {
            background: var(--marrom-principal);
            color: #fff !important;
            box-shadow: 0 2px 10px rgba(143,93,32,0.3);
        }

        .nav-link--cadastro:hover {
            background: var(--caramelo);
            color: var(--cafe-profundo) !important;
            box-shadow: 0 4px 18px var(--caramelo-glow);
        }

        .menu-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--cream);
            text-decoration: none;
            font-family: Arial, sans-serif;
            font-weight: 700;
            font-size: 20px;
            position: relative;
            padding: 9px 18px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .menu-btn::after {
            content: "";
            position: absolute;
            left: 18px;
            bottom: 4px;
            width: 0%;
            height: 2px;
            background: var(--caramelo);
            transition: width 0.35s cubic-bezier(0.22,1,0.36,1);
            border-radius: 2px;
        }

        .menu-btn:hover::after { width: calc(100% - 36px); }

        .menu-btn svg {
            width: 16px;
            height: 16px;
            transform: rotate(-45deg);
            transition: all 0.35s cubic-bezier(0.22,1,0.36,1);
        }

        .menu-btn:hover svg { transform: rotate(-25deg) translateX(4px); }
        .menu-btn:hover { color: var(--caramelo); }

        /* =========================================
           MAIN — BARISTA
           ========================================= */
        .pagina {
            flex: 1;
            position: relative;
            z-index: 1;
            padding-bottom: 60px;
        }

        .pagina::before {
            content: '';
            position: absolute;
            top: 80px;
            left: -4%;
            width: 350px;
            height: 350px;
            background: radial-gradient(ellipse, rgba(242,171,59,0.04) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
            animation: float 10s ease-in-out infinite;
            z-index: 0;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); }
            50%      { transform: translateY(-18px) scale(1.04); }
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(25px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .barista-container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 48px 24px 0;
            position: relative;
            z-index: 1;
            animation: fadeUp 0.7s ease forwards;
        }

        /* ── Page header ── */
        .barista-header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 12px;
        }

        .barista-header-icon {
            width: 52px;
            height: 52px;
            background: linear-gradient(135deg, var(--marrom-principal), var(--caramelo));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px var(--caramelo-glow);
            font-size: 24px;
            line-height: 1;
        }

        .barista-header h1 {
            font-family: Arial, sans-serif;
            font-size: 30px;
            font-weight: 400;
            color: #fff;
        }

        .barista-header .pedido-count {
            font-family: Arial, sans-serif;
            font-size: 20px;
            color: var(--text-muted);
            background: var(--cream-dark);
            padding: 4px 14px;
            border-radius: 20px;
            margin-left: auto;
        }

        /* Subtitle */
        .barista-subtitle {
            font-size: 20px;
            color: #fff;
            margin-bottom: 32px;
            padding-left: 66px;
            animation: fadeUp 0.7s ease 0.1s both;
        }

        /* ── Stats row ── */
        .barista-stats {
            display: flex;
            gap: 16px;
            margin-bottom: 28px;
            animation: fadeUp 0.7s ease 0.15s both;
        }

        .stat-card {
            flex: 1;
            background: var(--card-bg);
            border-radius: 14px;
            padding: 20px 24px;
            box-shadow:
                0 1px 3px rgba(74,38,12,0.04),
                0 6px 20px rgba(74,38,12,0.05);
            display: flex;
            align-items: center;
            gap: 14px;
            border-top: 3px solid var(--caramelo);
        }

        .stat-card .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            background: rgba(242,171,59,0.1);
            flex-shrink: 0;
        }

        .stat-card .stat-info {
            display: flex;
            flex-direction: column;
        }

        .stat-card .stat-value {
            font-family: Arial, sans-serif;
            font-size: 26px;
            color: var(--cafe-profundo);
            line-height: 1.1;
        }

        .stat-card .stat-label {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* ── Card da tabela ── */
        .barista-card {
            background: var(--card-bg);
            border-radius: 16px;
            overflow: hidden;
            box-shadow:
                0 1px 3px rgba(74,38,12,0.04),
                0 8px 30px rgba(74,38,12,0.06);
            border-top: 5px solid var(--marrom-principal);
            animation: fadeUp 0.7s ease 0.2s both;
        }

        .barista-card-header {
            padding: 22px 28px 16px;
            border-bottom: 2px solid var(--cream-dark);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .barista-card-header .card-title-area {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .barista-card-header .card-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: rgba(242,171,59,0.12);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .barista-card-header h2 {
            font-family: Arial, sans-serif;
            font-size: 20px;
            font-weight: 400;
            color: var(--cafe-profundo);
        }

        .barista-card-header .header-badge {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: var(--cafe-profundo);
            background: var(--caramelo);
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 500;
        }

        /* ── Tabela ── */
        .barista-table-wrap {
            overflow-x: auto;
        }

        .barista-table {
            width: 100%;
            border-collapse: collapse;
        }

        .barista-table thead th {
            font-family: Arial, sans-serif;
            font-size: 11px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--text-muted);
            padding: 18px 24px 14px;
            border-bottom: 2px solid var(--cream-dark);
            text-align: left;
            white-space: nowrap;
        }

        .barista-table tbody tr {
            transition: background 0.2s ease;
        }

        .barista-table tbody tr:hover {
            background: rgba(242,171,59,0.03);
        }

        .barista-table tbody td {
            padding: 18px 24px;
            border-bottom: 1px solid #f0ebe5;
            vertical-align: middle;
            font-size: 19px;
            color: var(--cafe-profundo);
        }

        .barista-table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Order ID badge */
        .order-id {
            font-family: Arial, sans-serif;
            font-size: 19px;
            font-weight: 500;
            color: var(--marrom-principal);
            background: rgba(143,93,32,0.08);
            padding: 4px 12px;
            border-radius: 8px;
            display: inline-block;
        }

        /* Client name */
        .client-name {
            font-weight: 600;
            font-size: 19px;
            color: var(--cafe-profundo);
        }

        /* Items count */
        .items-count {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: Arial, sans-serif;
            font-size: 19px;
            color: var(--text-muted);
        }

        .items-count .count-badge {
            background: var(--cream-dark);
            padding: 2px 10px;
            border-radius: 20px;
            font-weight: 500;
            font-size: 12px;
            color: var(--cafe-profundo);
        }

        /* Price */
        .pedido-total {
            font-family: Arial, sans-serif;
            font-size: 18px;
            color: var(--cafe-profundo);
            white-space: nowrap;
        }

        /* Action button */
        .btn-pronto {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 22px;
            background: linear-gradient(135deg, var(--sucesso) 0%, rgb(72,150,76) 100%);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-family: Arial, sans-serif;
            font-size: 19px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.35s cubic-bezier(0.22,1,0.36,1);
            white-space: nowrap;
            position: relative;
            overflow: hidden;
        }

        .btn-pronto::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, transparent 0%, rgba(255,255,255,0.1) 100%);
            opacity: 0;
            transition: opacity 0.35s ease;
        }

        .btn-pronto:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(56,120,60,0.3);
            background: linear-gradient(135deg, rgb(72,150,76) 0%, rgb(90,170,94) 100%);
        }

        .btn-pronto:hover::before { opacity: 1; }
        .btn-pronto:active { transform: translateY(0); }
        .btn-pronto svg { width: 16px; height: 16px; fill: white; }

        .btn-cancelar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 18px;
            background: linear-gradient(135deg, #b33a3a 0%, #d85d5d 100%);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-family: Arial, sans-serif;
            font-size: 19px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.35s cubic-bezier(0.22,1,0.36,1);
            white-space: nowrap;
        }

        .btn-cancelar:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(179, 58, 58, 0.28);
        }

        /* ── Toast ── */
        .toast-notification {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: var(--cafe-profundo);
            color: var(--cream);
            font-family: Arial, sans-serif;
            font-size: 19px;
            font-weight: 600;
            padding: 16px 28px;
            border-radius: 12px;
            border-left: 4px solid var(--caramelo);
            box-shadow: 0 10px 30px rgba(0,0,0,0.25);
            z-index: 2000;
            transform: translateX(120%);
            opacity: 0;
            transition: all 0.5s cubic-bezier(0.22,1,0.36,1);
        }

        .toast-notification.show {
            transform: translateX(0);
            opacity: 1;
        }

        /* ── Empty state ── */
        .barista-empty {
            text-align: center;
            padding: 70px 24px;
            animation: fadeUp 0.7s ease forwards;
        }

        .barista-empty .icon-empty {
            width: 72px;
            height: 72px;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, var(--cream-dark), #f5efe8);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
        }

        .barista-empty h3 {
            font-family: Arial, sans-serif;
            font-size: 22px;
            color: var(--cafe-profundo);
            margin-bottom: 8px;
        }

        .barista-empty p {
            color: var(--text-muted);
            font-size: 19px;
        }

        /* =========================================
           RODAPÉ
           ========================================= */
        .rodape {
            background: linear-gradient(180deg, var(--cafe-profundo) 0%, var(--fundo-mais-escuro) 100%);
            color: var(--cream);
            border-top: 4px solid var(--marrom-principal);
        }

        .rodape-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 50px 24px 40px;
        }

        .rodape-div h2,
        .rodape-link h2 {
            color: var(--caramelo);
            font-family: Arial, sans-serif;
            font-size: 19px;
            font-weight: 500;
            margin-bottom: 18px;
            letter-spacing: 2px;
            text-transform: uppercase;
            position: relative;
            padding-bottom: 12px;
        }

        .rodape-div h2::after,
        .rodape-link h2::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 30px;
            height: 2px;
            background: var(--caramelo);
            border-radius: 2px;
        }

        .rodape-div p {
            font-size: 19px;
            line-height: 1.7;
            color: #c9bfb5;
        }

        .rodape-link { display: flex; flex-direction: column; }

        .rodape-link-item {
            color: #c9bfb5;
            text-decoration: none;
            font-size: 19px;
            margin-bottom: 14px;
            transition: all 0.3s cubic-bezier(0.22,1,0.36,1);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .rodape-link-item::before {
            content: '\2192';
            font-size: 19px;
            opacity: 0;
            transform: translateX(-8px);
            transition: all 0.3s ease;
        }

        .rodape-link-item:hover {
            color: var(--caramelo);
            transform: translateX(4px);
        }

        .rodape-link-item:hover::before {
            opacity: 1;
            transform: translateX(0);
        }

        .rodape-bottom {
            background-color: rgba(0,0,0,0.25);
            text-align: center;
            padding: 16px 20px;
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #8a7e75;
            letter-spacing: 0.3px;
        }

        /* =========================================
           RESPONSIVE
           ========================================= */
        @media (max-width: 860px) {
            .barista-stats { flex-direction: column; }
        }

        @media (max-width: 768px) {
            .menu-navegacao {
                flex-wrap: wrap;
                justify-content: center;
                gap: 10px;
            }

            .menu-navegacao img { height: 45px; }
            .menu-botoes { gap: 4px; }

            .nav-link,
            .menu-btn {
                font-size: 19px;
                padding: 7px 12px;
            }

            .barista-container { padding: 32px 16px 0; }
            .barista-header h1 { font-size: 24px; }
            .barista-subtitle { padding-left: 0; }

            .barista-table thead th {
                padding: 14px 14px 12px;
                font-size: 10px;
            }

            .barista-table tbody td {
                padding: 14px;
                font-size: 19px;
            }

            .barista-card-header { padding: 18px 20px 14px; }


            .toast-notification {
                left: 16px;
                right: 16px;
                bottom: 16px;
            }
        }

        @media (max-width: 640px) {
            .barista-table thead { display: none; }

            .barista-table tbody tr {
                display: block;
                padding: 20px 16px;
                border-bottom: 2px solid var(--cream-dark);
            }

            .barista-table tbody tr:last-child { border-bottom: none; }

            .barista-table tbody td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 6px 0;
                border-bottom: none;
            }

            .barista-table tbody td::before {
                content: attr(data-label);
                font-family: Arial, sans-serif;
                font-size: 10px;
                text-transform: uppercase;
                letter-spacing: 1px;
                color: var(--text-muted);
                font-weight: 500;
            }

            .btn-pronto { width: 100%; justify-content: center; }

            .barista-table tbody td:last-child::before { display: none; }

            .barista-table tbody td:last-child {
                display: block;
                padding-top: 12px;
            }
        }
        
        .func-item__col-acoes {
            display: flex;
            align-items: center;
            gap: 8px;
            justify-content: flex-end;
        }

        .btn-acao {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            color: #fff;
            transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
            position: relative;
            overflow: hidden;
            flex-shrink: 0;
        }

        .btn-acao::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, transparent 0%, rgba(255, 255, 255, 0.15) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .btn-acao:hover::before { opacity: 1; }
        .btn-acao:active { transform: translateY(0) !important; }

        .btn-acao svg {
            width: 18px;
            height: 18px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
            position: relative;
            z-index: 1;
        }

        .btn-acao[data-tooltip]::after {
            content: attr(data-tooltip);
            position: absolute;
            bottom: calc(100% + 8px);
            left: 50%;
            transform: translateX(-50%) translateY(4px);
            background: var(--cafe-profundo);
            color: var(--cream);
            font-family: Arial, sans-serif;
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 0.3px;
            padding: 5px 10px;
            border-radius: 6px;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: all 0.2s ease;
            z-index: 10;
        }

        .btn-acao[data-tooltip]:hover::after {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }

        .btn-acao--excluir {
            background: linear-gradient(135deg, rgb(190, 65, 65) 0%, rgb(220, 95, 95) 100%);
            color: #fff;
        }

        .btn-acao--excluir:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 14px rgba(190, 65, 65, 0.25);
        }
            
</style>
<link rel="stylesheet" href="/ProgramaTCC/css/rodape_termos.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/rodape_termos.css') ?>">
    <link rel="stylesheet" href="/ProgramaTCC/css/page_animation.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/page_animation.css') ?>">
    <link rel="stylesheet" href="/ProgramaTCC/css/employee_product_links.css">
</head>
<body>

<div style="margin: 30px;"></div>
<?php include_once __DIR__ . '/../DIR_HOME/UL_GRAFICO.php'; ?>

    <!-- CONTEÚDO -->
    <main class="pagina" style="background: rgb(74, 38, 12);">
        <div class="barista-container">

            <!-- Header -->
            <div class="barista-header">
                <div class="barista-header-icon">☕</div>
                <h1>Pedidos em Preparo</h1>
                <?php if(!empty($pedidos)): ?>
                    <span class="pedido-count"><?= count($pedidos) ?> <?= count($pedidos) === 1 ? 'pedido' : 'pedidos' ?></span>
                <?php endif; ?>
            </div>
            <p class="barista-subtitle">Acompanhe e finalize os pedidos que estão sendo preparados.</p>

            <!-- Stats -->
            <?php
                $totalItens = 0;
                $valorTotal = 0;
                foreach ($pedidos as $p) {
                    $storedItems = $p['items'] ?? '[]';
                    $items = json_decode($storedItems, true);
                    if (!is_array($items)) {
                        $items = array_filter(array_map('trim', explode(';', (string) $storedItems)));
                    }
                    $totalItens += count($items);
                    $valorTotal += (float) ($p['total_pedido'] ?? 0);
                }
            ?>
            <?php if(!empty($pedidos)): ?>
                <div class="barista-stats">
                    <div class="stat-card">
                        <div class="stat-icon">📋</div>
                        <div class="stat-info">
                            <span class="stat-value"><?= count($pedidos) ?></span>
                            <span class="stat-label">Pedidos</span>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">📦</div>
                        <div class="stat-info">
                            <span class="stat-value"><?= $totalItens ?></span>
                            <span class="stat-label">Itens</span>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">💰</div>
                        <div class="stat-info">
                            <span class="stat-value">R$ <?= number_format($valorTotal, 2, ',', '.') ?></span>
                            <span class="stat-label">Faturamento</span>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Tabela -->
            <div class="barista-card">
                <div class="barista-card-header">
                    <div class="card-title-area">
                        <div class="card-icon">⚙</div>
                        <h2>Fila de Pedidos</h2>
                    </div>
                    <?php if(!empty($pedidos)): ?>
                        <span class="header-badge">Em Preparo</span>
                    <?php endif; ?>
                </div>

                <?php if(empty($pedidos)): ?>
                    <div class="barista-empty">
                        <div class="icon-empty">✓</div>
                        <h3>Nenhum pedido em preparo</h3>
                        <p>Todos os pedidos foram finalizados. Aguarde novos pedidos chegarem.</p>
                    </div>
                <?php else: ?>
                    <div class="barista-table-wrap">
                        <table class="barista-table">
                            <thead>
                                <tr>
                                    <th>Pedido</th>
                                    <th>Cliente</th>
                                    <th>Itens</th>
                                    <th>Total</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pedidos as $p):
                                        $storedItems = $p['items'] ?? '[]';
                                        $items = json_decode($storedItems, true);
                                        if (!is_array($items)) {
                                            $items = array_filter(array_map('trim', explode(';', (string) $storedItems)));
                                        }
                                    $qtdItens = is_array($items) ? count($items) : 0;
                                    $status = $linha['STATUS'] ?? 'aprovado';
                                ?>
                                    <tr>
                                        <td data-label="Pedido">
                                            <span class="order-id">#<?= $p['id'] ?></span>
                                        </td>
                                        <td data-label="Cliente">
                                            <span class="client-name"><?= htmlspecialchars($p['cliente_nome']) ?></span>
                                        </td>
                                        <td data-label="Itens">
                                            <span class="items-count">
                                                <span class="count-badge"><?= $qtdItens ?></span>
                                                <?= $qtdItens === 1 ? 'item' : 'itens' ?>
                                            </span>
                                        </td>
                                        <td data-label="Total">
                                            <span class="pedido-total">R$ <?= number_format($p['total_pedido'], 2, ',', '.') ?></span>
                                        </td>
                                        <td data-label="Ações">
                                            <div class="func-item__col-acoes">
                                                <button class="btn-pronto" onclick="updateStatus(<?= $p['id'] ?>, 'pronto')">
                                                    <svg viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                    Marcar como Pronto
                                                </button>

                                                <button class="btn-cancelar" onclick="cancelarPedido(<?= $p['id'] ?>)">
                                                    Cancelar
                                                </button>

                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </main>

    <!-- TOAST -->
    <div class="toast-notification" id="toast"></div>

    <!-- RODAPÉ -->
    <?php include_once __DIR__ . '/../DIR_HOME/Rodape.php'; ?>

    <!-- AJAX -->
<script>
const employeeCsrfToken = <?= json_encode(payment_session_token(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        function showToast(msg, type) {
            const t = document.getElementById('toast');
            t.textContent = msg;
            t.style.borderLeftColor = type === 'success'
                ? 'rgb(56, 120, 60)'
                : 'rgb(242, 171, 59)';
            t.classList.add('show');
            setTimeout(() => t.classList.remove('show'), 3000);
        }

        async function updateStatus(id, action) {
            const mensagem = action === 'pronto' ? 'pronto' : 'cancelado';
            if (!confirm('Confirmar que o pedido #' + id + ' está ' + mensagem + '?')) return;

            const fd = new FormData();
            fd.append('pedido_id', id);
            fd.append('acao', action);
            fd.append('csrf_token', employeeCsrfToken);

            try {
                const res = await fetch('update_status.php', { method: 'POST', body: fd });
                const data = await res.json();
                if (data.ok) {
                    const msg = action === 'pronto'
                        ? 'Pedido #' + id + ' marcado como pronto!'
                        : 'Pedido #' + id + ' cancelado!';
                    showToast(msg, 'success');
                    setTimeout(() => location.reload(), 1200);
                } else {
                    showToast('Erro: ' + (data.error || 'Ação não realizada.'));
                }
            } catch (e) {
                showToast('Erro de conexão.');
            }
        }

        function cancelarPedido(id) {
            updateStatus(id, 'cancelar');
            return false;
        }

        function deletarPedido(id) {
            if (!confirm('Deseja excluir permanentemente o pedido #' + id + '?')) return false;

            const fd = new FormData();
            fd.append('pedido_id', id);
            fd.append('acao', 'delete');
            fd.append('csrf_token', employeeCsrfToken);

            fetch('update_status.php', { method: 'POST', body: fd })
                .then(res => res.json())
                .then(data => {
                    if (data.ok) {
                        showToast('Pedido #' + id + ' excluído!', 'success');
                        setTimeout(() => location.reload(), 1200);
                    } else {
                        showToast('Erro: ' + (data.error || 'Não foi possível excluir.'));
                    }
                })
                .catch(() => showToast('Erro de conexão.'));

            return false;
        }
</script>

</body>
</html>