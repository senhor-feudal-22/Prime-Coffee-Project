<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../../../../sql/conecta.php';
require_once __DIR__ . '/../../Processos/payment_security.php';
require_once __DIR__ . '/../../Processos/pix_manual_config.php';
$trackingCode = is_string($_GET['codigo'] ?? null) ? trim($_GET['codigo']) : '';
$claims = decode_order_tracking_code($trackingCode);
if ($claims === null) {
    http_response_code(404);
    exit('Código de recibo inválido.');
}
$stmt = $conn->prepare('SELECT * FROM pedidos WHERE id = ? LIMIT 1');
$stmt->execute([$claims['order_id']]);
$order = $stmt->fetch();
if (!$order || !tracking_code_matches_order($trackingCode, $order)) {
    http_response_code(404);
    exit('Pedido não encontrado.');
}
$items = json_decode((string) $order['items'], true);
if (!is_array($items)) {
    $itemsStmt = $conn->prepare(
        'SELECT ip.ID_PRODUTO AS id, p.nome, ip.QUANTIDADE AS qty, ip.SUBTOTAL AS subtotal
         FROM ITEM_PEDIDO ip
         LEFT JOIN produtos p ON p.id = ip.ID_PRODUTO
         WHERE ip.ID_PEDIDO = ?
         ORDER BY ip.ID_ITEM_PEDIDO'
    );
    $itemsStmt->execute([$order['id']]);
    $items = array_map(static function (array $item): array {
        $quantity = (int) $item['qty'];
        return [
            'nome' => $item['nome'] ?? 'Produto #' . (int) $item['id'],
            'qty' => $quantity,
            'price' => $quantity > 0 ? (float) $item['subtotal'] / $quantity : 0.0,
        ];
    }, $itemsStmt->fetchAll(PDO::FETCH_ASSOC));
}
$totalItens = 0;
foreach ($items as $it) $totalItens += (int) ($it['qty'] ?? 0);
$isPixManual = ((string) ($order['forma_pagamento'] ?? '')) === PIX_MANUAL_METHOD;
$isHyperswitchOnline = ((string) ($order['forma_pagamento'] ?? '')) === 'Online';
$isOnlinePayment = $isHyperswitchOnline;
$isPaymentConfirmed = $order['status_pagamento'] === 'pago';
$isAwaitingPayment = ((string) ($order['status'] ?? '')) === 'Aguardando Pagamento';
$canAdvanceOrder = !$isAwaitingPayment;
$hyperswitchPublishableKey = getenv('HYPERSWITCH_PUBLISHABLE_KEY') ?: '';
$pixManualCopyPaste = $isPixManual
    ? pix_manual_payload((float) $order['total_pedido'], (int) $order['id'])
    : '';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prime Coffee — Pedido Recebido</title>
    <link rel="stylesheet" href="autofill.css">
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
            --grain-opacity: 0.0;
            --sucesso: rgb(56, 120, 60);
            --sucesso-light: rgb(72, 150, 76);
            --sucesso-glow: rgba(56, 120, 60, 0.2);
        }

        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }

        body {
            font-family: Arial, sans-serif;
            background-color: var(--cream);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            position: relative;
        }


        body::after {
            content: '';
            position: fixed;
            top: 10%;
            left: -5%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(56,120,60,0.04) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        /* =========================================
           CABEÇALHO
           ========================================= */
        
        .cabecalho {
            position: sticky;
            top: 0;
            z-index: 1000;
            width: 100%;
            background: linear-gradient(135deg, var(--cafe-profundo), #5a3212);
            border-bottom: 4px solid #8f5d20;
            box-shadow: 0 4px 20px rgba(0, 0, 0, .25);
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
            font-size: 14px;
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
            font-size: 14px;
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
           MAIN — PEDIDO RECEBIDO
           ========================================= */
        .pagina {
            flex: 1;
            position: relative;
            z-index: 1;
            padding-bottom: 60px;
            background: rgb(74, 38, 12);
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); }
            50%      { transform: translateY(-18px) scale(1.04); }
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(25px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.5); }
            to   { opacity: 1; transform: scale(1); }
        }

        .confirmacao-container {
            max-width: 700px;
            margin: 0 auto;
            padding: 48px 24px 0;
            position: relative;
            z-index: 1;
            animation: fadeUp 0.7s ease forwards;
        }

        /* ── Success Banner ── */
        .success-banner {
            text-align: center;
            margin-bottom: 32px;
        }

        .success-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, var(--sucesso) 0%, var(--sucesso-light) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 25px var(--sucesso-glow);
            animation: scaleIn 0.6s cubic-bezier(0.22,1,0.36,1) 0.2s both;
        }

        .success-icon svg {
            width: 40px;
            height: 40px;
            fill: none;
            stroke: white;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .success-banner h1 {
            font-family: Arial, sans-serif;
            font-size: 30px;
            font-weight: 400;
            color: #fff;
            margin-bottom: 8px;
            animation: fadeUp 0.7s ease 0.3s both;
        }

        .success-banner .pedido-resumo {
            font-size: 20px;
            color: #fff;
            line-height: 1.6;
            animation: fadeUp 0.7s ease 0.35s both;
        }

        .success-banner .pedido-resumo strong {
            font-family: Arial, sans-serif;
            font-size: 17px;
            color: rgb(72, 150, 76);
            font-weight: 500;
        }

        .success-banner .pedido-resumo .total-destaque {
            font-family: Arial, sans-serif;
            font-size: 22px;
            color: #fff;
            display: block;
            margin-top: 6px;
        }

        /* ── Steps indicator ── */
        .checkout-steps {
            display: flex;
            align-items: center;
            gap: 0;
            margin-bottom: 32px;
            animation: fadeUp 0.7s ease 0.15s both;
        }

        .checkout-step {
            display: flex;
            align-items: center;
            gap: 10px;
            font-family: Arial, sans-serif;
            font-size: 17px;
            font-weight: 500;
            letter-spacing: 0.5px;
            color: var(--text-muted);
        }

        .checkout-step .step-num {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 500;
            background: var(--cream-dark);
            color: var(--text-muted);
        }

        .checkout-step.done .step-num {
            background: var(--sucesso);
            color: #fff;
        }

        .checkout-step.done {
            color: var(--sucesso);
        }

        .checkout-step.active .step-num {
            background: var(--marrom-principal);
            color: #fff;
        }

        .checkout-step.active {
            color: #fff;
            font-weight: 500;
        }

        .checkout-step-line {
            flex: 1;
            height: 1px;
            background: var(--cream-dark);
            margin: 0 16px;
            min-width: 30px;
        }

        .checkout-step-line.done {
            background: var(--sucesso);
        }

        /* ── Cards ── */
        .confirmacao-card {
            background: var(--card-bg);
            border-radius: 16px;
            overflow: hidden;
            box-shadow:
                0 1px 3px rgba(74,38,12,0.04),
                0 8px 30px rgba(74,38,12,0.06);
            border-top: 5px solid var(--marrom-principal);
            margin-bottom: 24px;
            animation: fadeUp 0.7s ease 0.4s both;
        }

        .confirmacao-card-header {
            padding: 22px 28px 16px;
            border-bottom: 2px solid var(--cream-dark);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .confirmacao-card-header .card-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .confirmacao-card-header .card-icon svg {
            width: 18px;
            height: 18px;
        }

        .card-icon--itens {
            background: rgba(242,171,59,0.12);
        }

        .card-icon--itens svg { fill: var(--caramelo); }

        .card-icon--entrega {
            background: rgba(143,93,32,0.1);
        }

        .card-icon--entrega svg { fill: var(--marrom-principal); }

        .confirmacao-card-header h2 {
            font-family: Arial, sans-serif;
            font-size: 20px;
            font-weight: 400;
            color: var(--cafe-profundo);
        }

        .confirmacao-card-header .header-badge {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: var(--cafe-profundo);
            background: var(--cream-dark);
            padding: 4px 12px;
            border-radius: 20px;
            margin-left: auto;
        }

        .confirmacao-card-body {
            padding: 24px 28px 28px;
        }

        /* ── Items list ── */
        .item-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 0;
            border-bottom: 1px solid #f0ebe5;
        }

        .item-row:last-of-type {
            border-bottom: none;
        }

        .item-info {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .item-nome {
            font-weight: 600;
            font-size: 15px;
            color: var(--cafe-profundo);
            line-height: 1.3;
        }

        .item-qty {
            font-family: Arial, sans-serif;
            font-size: 11px;
            font-weight: 500;
            color: var(--text-muted);
            letter-spacing: 0.5px;
        }

        .item-subtotal {
            font-family: Arial, sans-serif;
            font-size: 14px;
            font-weight: 500;
            color: #fff;
            white-space: nowrap;
        }

        /* Divider */
        .order-divider {
            height: 2px;
            background: var(--cream-dark);
            margin: 8px 0 0;
            border: none;
        }

        /* Total */
        .order-total {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 0 4px;
        }

        .order-total-label {
            font-family: Arial, sans-serif;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--text-muted);
            font-weight: 500;
        }

        .order-total-value {
            font-family: Arial, sans-serif;
            font-size: 28px;
            color: var(--cafe-profundo);
        }

        /* ── Delivery info ── */
        .entrega-info {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .entrega-bloco {
            display: flex;
            gap: 14px;
        }

        .entrega-bloco-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: rgba(143,93,32,0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .entrega-bloco-icon svg {
            width: 18px;
            height: 18px;
            fill: var(--marrom-principal);
        }

        .entrega-bloco-texto {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .entrega-bloco-label {
            font-family: Arial, sans-serif;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--text-muted);
            font-weight: 500;
        }

        .entrega-bloco-valor {
            font-size: 15px;
            color: #fff;
            line-height: 1.6;
        }

        .entrega-bloco-valor .pagamento-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            background: rgba(242,171,59,0.08);
            border: 2px solid rgba(242,171,59,0.15);
            border-radius: 8px;
            font-family: Arial, sans-serif;
            font-size: 13px;
            font-weight: 500;
            color: var(--marrom-principal);
            margin-top: 4px;
        }

        /* ── Action buttons ── */
        .confirmacao-botoes {
            display: flex;
            gap: 12px;
            margin-top: 8px;
            animation: fadeUp 0.7s ease 0.5s both;
        }

        .btn-voltar {
            flex: 1;
            padding: 14px 24px;
            background: transparent;
            color: #fff;
            border: 2px solid var(--cream-dark);
            border-radius: 10px;
            font-family: Arial, sans-serif;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .btn-voltar:hover {
            border-color: var(--marrom-principal);
            color: var(--marrom-principal);
            background: rgba(143,93,32,0.03);
        }

        .btn-voltar svg {
            width: 16px;
            height: 16px;
        }

        .btn-novo {
            flex: 1;
            padding: 14px 24px;
            background: linear-gradient(135deg, var(--marrom-principal) 0%, rgb(160,108,40) 100%);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-family: Arial, sans-serif;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.35s cubic-bezier(0.22,1,0.36,1);
            position: relative;
            overflow: hidden;
        }

        .btn-novo:hover {
            background: linear-gradient(135deg, rgb(160,108,40) 0%, var(--caramelo) 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(143,93,32,0.3);
            color: #fff;
        }

        .btn-novo:active { transform: translateY(0); }
        .btn-novo svg { width: 16px; height: 16px; }

        /* =========================================
           RODAPÉ
           ========================================= */
        .rodape {
            background: rgb(50, 25, 8);
            color: var(--cream);
            border-top: 4px solid var(--marrom-principal);
            margin-top: auto;
            width: 100%;
            position: relative;
            z-index: 1;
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
            font-size: 20px;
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
            font-size: 20px;    
            line-height: 1.7;
            color: #c9bfb5;
        }

        .rodape-link { display: flex; flex-direction: column; }

        .rodape-link-item {
            color: #c9bfb5;
            text-decoration: none;
            font-size: 20px;    
            margin-bottom: 14px;
            transition: all 0.3s cubic-bezier(0.22,1,0.36,1);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .rodape-link-item:hover {
            color: var(--caramelo);
            transform: translateX(4px);
        }

        .rodape-bottom {
            background-color: rgba(0,0,0,0.25);
            text-align: center;
            padding: 16px 20px;
            font-family: Arial, sans-serif;
            font-size: 17px;
            color: #8a7e75;
            letter-spacing: 0.3px;
        }

        /* =========================================
           RESPONSIVE
           ========================================= */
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
                font-size: 13px;
                padding: 7px 12px;
            }

            .confirmacao-container { padding: 32px 16px 0; }
            .success-banner h1 { font-size: 24px; }

            .confirmacao-card-header { padding: 18px 20px 14px; }
            .confirmacao-card-body { padding: 20px; }

            .order-total-value { font-size: 24px; }

            .confirmacao-botoes { flex-direction: column; }

            .rodape-container {
                gap: 30px;
                padding: 40px 20px 30px;
            }
        }

        @media (max-width: 480px) {
            .success-icon { width: 64px; height: 64px; }
            .success-icon svg { width: 32px; height: 32px; }
            .success-banner h1 { font-size: 22px; }

            .entrega-bloco { flex-direction: column; gap: 8px; }

            .btn-voltar, .btn-novo { font-size: 14px; padding: 12px 20px; }
        }
            .pix-manual-box { margin-top: 14px; text-align: left; display: grid; gap: 14px; }
        .pix-manual-amount { font-size: 16px; color: var(--cafe-profundo); }
        .pix-manual-field, .pix-manual-qr-wrap { background: #fdfaf6; border-radius: 10px; padding: 12px; display: grid; gap: 8px; }
        .pix-manual-label { font-size: 13px; font-weight: 700; color: var(--marrom-principal); text-transform: uppercase; letter-spacing: .4px; }
        .pix-manual-field code, .pix-manual-field textarea { width: 100%; background: #fff; border: 1px solid #e8e0d9; border-radius: 8px; padding: 10px; color: #3b2412; font-size: 14px; }
        .pix-manual-field textarea { resize: vertical; min-height: 92px; font-family: Consolas, monospace; }
        .pix-manual-field code { word-break: break-all; font-family: Consolas, monospace; }
        .copy-action { justify-self: start; border: 1px solid var(--marrom-principal); background: #fff; color: var(--marrom-principal); border-radius: 8px; padding: 8px 12px; font-weight: 700; cursor: pointer; transition: .2s ease; }
        .copy-action:hover { background: var(--marrom-principal); color: #fff; }
        .copy-action.copied { background: var(--sucesso); border-color: var(--sucesso); color: #fff; }
        #pix-qrcode { width: 220px; height: 220px; padding: 8px; background: #fff; border: 1px solid #e8e0d9; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; }
        #pix-qrcode img, #pix-qrcode canvas { max-width: 100%; height: auto; }
        .pix-manual-qr-wrap small { color: var(--text-muted); }
        .pix-manual-guidance { background: rgba(242,171,59,.15); border-left: 4px solid var(--caramelo); padding: 10px 12px; border-radius: 8px; color: #4a260c; }
        .advance-warning { margin: 0 0 14px; background: rgba(242,171,59,.2); border: 1px solid rgba(242,171,59,.55); border-left: 4px solid var(--caramelo); color: #ffffff; padding: 12px 14px; border-radius: 10px; line-height: 1.5; }
        .advance-blocked-note { margin-top: 10px; color: #6b4a2b; font-size: 14px; }
        .track-submit[disabled], .track-submit.is-disabled { opacity: .55; cursor: not-allowed; pointer-events: none; }
</style>
    <link rel="stylesheet" href="../../../../css/checkout-prime.css">
    <link rel="stylesheet" href="../../../../css/payment-prime.css">
    <link rel="stylesheet" href="/ProgramaTCC/css/page_animation.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/page_animation.css') ?>">
</head>
<body>

    <?php include_once __DIR__ . '/../Cabecalho&UL/UL.php'; ?>

    <!-- CONTEÚDO -->
    <main class="pagina">
        <div class="confirmacao-container">

            <!-- Success Banner -->
            <div class="success-banner">
                <div class="success-icon">
                    <svg viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"/></svg>
                </div>
                <h1><?= $isOnlinePayment && !$isPaymentConfirmed ? 'Pedido recebido' : 'Obrigado pela sua compra!' ?></h1>
                <p class="pedido-resumo">
                    Pedido <strong>#<?= (int) $order['id'] ?></strong>
                    <?php if ($isPixManual && !$isPaymentConfirmed): ?>aguardando pagamento via PIX Manual.<?php else: ?><?= $isPaymentConfirmed || !$isHyperswitchOnline ? 'recebido com sucesso.' : 'aguardando confirmação do pagamento.' ?><?php endif; ?>
                    <span class="total-destaque">R$ <?= number_format((float) $order['total_pedido'], 2, ',', '.') ?></span>
                </p>
            </div>

            <section class="payment-panel" id="payment-panel"
                data-code="<?= htmlspecialchars($trackingCode, ENT_QUOTES, 'UTF-8') ?>"
                data-csrf="<?= htmlspecialchars(payment_session_token(), ENT_QUOTES, 'UTF-8') ?>"
                data-online="<?= $isHyperswitchOnline ? '1' : '0' ?>"
                data-hyperswitch="<?= $isHyperswitchOnline ? '1' : '0' ?>"
                data-pix-manual="<?= $isPixManual ? '1' : '0' ?>"
                data-paid="<?= $isPaymentConfirmed ? '1' : '0' ?>"
                data-awaiting-payment="<?= $isAwaitingPayment ? '1' : '0' ?>"
                data-publishable-key="<?= htmlspecialchars($hyperswitchPublishableKey, ENT_QUOTES, 'UTF-8') ?>">
                <?php if ($isAwaitingPayment): ?>
                <div class="advance-warning" role="alert">
                    <strong>Pagamento pendente.</strong> Você não poderá avançar para as próximas etapas do pedido enquanto o status for <strong>Aguardando Pagamento</strong>. O avanço será liberado automaticamente após a confirmação do pagamento (pelo gateway ou pela confirmação manual da equipe).
                </div>
                <?php endif; ?>
                <?php if ($isHyperswitchOnline && !$isPaymentConfirmed): ?>
                    <h2>Pagamento seguro</h2>
                    <p>Conclua o pagamento no formulário protegido do Hyperswitch. Os dados do cartão não passam pelo servidor da cafeteria.</p>
                    <div id="payment-message" role="status" aria-live="polite"></div>
                    <div id="unified-checkout"></div>
                    <button class="payment-submit" id="payment-submit" type="button" disabled>Preparando pagamento…</button>
                <?php elseif ($isPixManual && !$isPaymentConfirmed): ?>
                    <h2>Pagamento via PIX Manual</h2>
                    <p>Use a chave ou o código Copia e Cola abaixo para pagar o valor exato do pedido. Após o pagamento, envie o comprovante para a cafeteria e aguarde a conferência/confirmação manual pela equipe.</p>
                    <div id="payment-message" role="status" aria-live="polite"></div>
                    <div class="pix-manual-box">
                        <p class="pix-manual-amount"><strong>Valor do pedido:</strong> R$ <?= number_format((float) $order['total_pedido'], 2, ',', '.') ?></p>
                        <div class="pix-manual-field">
                            <span class="pix-manual-label">Chave PIX</span>
                            <code id="pix-key"><?= htmlspecialchars(PIX_MANUAL_KEY, ENT_QUOTES, 'UTF-8') ?></code>
                            <button type="button" class="copy-action" data-copy-target="pix-key" data-copy-default="Copiar Chave">Copiar Chave</button>
                        </div>
                        <div class="pix-manual-qr-wrap">
                            <span class="pix-manual-label">QR Code PIX</span>
                            <div id="pix-qrcode" aria-label="QR Code do PIX">
                            </div>
                            <div class="pix-manual-field">
                            <textarea id="pix-copy-paste" readonly rows="4"><?= htmlspecialchars($pixManualCopyPaste, ENT_QUOTES, 'UTF-8') ?></textarea>
                            <button type="button" class="copy-action" data-copy-target="pix-copy-paste" data-copy-default="Copiar Código PIX">Copiar Código PIX</button>
                            </div>

                            <small>Escaneie o QR Code no app do seu banco usando o código Copia e Cola acima ou copie e cole o codigo.</small>
                            
                        </div>
                        <p class="pix-manual-guidance"><strong>Importante:</strong> envie o comprovante para a cafeteria e aguarde a conferência. Seu pedido será preparado após a confirmação manual do pagamento pela equipe.</p>
                    </div>
                <?php elseif ($isPixManual && $isPaymentConfirmed): ?>
                    <h2>Pagamento PIX confirmado</h2>
                    <p>O pagamento via PIX Manual foi confirmado pela equipe. Seu pedido foi enviado para a fila de aprovação/preparo da cafeteria.</p>
                <?php else: ?>
                    <h2><?= $isPaymentConfirmed ? 'Pagamento confirmado' : 'Pagamento na entrega' ?></h2>
                    <p><?= $isPaymentConfirmed ? 'Seu pedido foi enviado para a fila de aprovação da cafeteria.' : 'Seu pedido foi recebido e será pago na entrega.' ?></p>
                <?php endif; ?>
                <p class="payment-status">Status do pedido: <strong id="live-order-status"><?= htmlspecialchars(order_status_label((string) $order['status']), ENT_QUOTES, 'UTF-8') ?></p>
                <div class="receipt-code">
                    <span>Código do recibo para rastreamento</span>
                    <code id="receipt-code"><?= htmlspecialchars($trackingCode, ENT_QUOTES, 'UTF-8') ?></code>
                    <button type="button" id="copy-code">Copiar código</button>
                </div>
                <?php if ($canAdvanceOrder): ?>
                <form action="rastrear_pedido.php" method="post" id="track-order-form">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(payment_session_token(), ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="codigo" value="<?= htmlspecialchars($trackingCode, ENT_QUOTES, 'UTF-8') ?>">
                    <button class="track-submit" id="track-order-button" type="submit">Acompanhar pedido</button>
                </form>
                <?php else: ?>
                <div id="track-order-blocked" class="advance-blocked-note" role="status" aria-live="polite">
                    <button class="track-submit is-disabled" id="track-order-button" type="button" disabled aria-disabled="true">Acompanhar pedido</button>
                    <p>O acompanhamento/avanço será liberado automaticamente após a confirmação do pagamento.</p>
                </div>
                <?php endif; ?>
            </section>

            <!-- Steps -->
            <div class="checkout-steps">
                <div class="checkout-step done">
                    <span class="step-num">&#10003;</span>
                    <span>Carrinho</span>
                </div>
                <div class="checkout-step-line done"></div>
                <div class="checkout-step done">
                    <span class="step-num">&#10003;</span>
                    <span>Checkout</span>
                </div>
                <div class="checkout-step-line done"></div>
                <div class="checkout-step active">
                    <span class="step-num">3</span>
                    <span>Confirmação</span>
                </div>
            </div>

            <!-- Card: Itens do Pedido -->
            <div class="confirmacao-card">
                <div class="confirmacao-card-header">
                    <div class="card-icon card-icon--itens">
                        <svg viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                    <h2>Itens do Pedido</h2>
                    <span class="header-badge"><?= $totalItens ?> <?= $totalItens === 1 ? 'item' : 'itens' ?></span>
                </div>
                <div class="confirmacao-card-body">
                    <?php foreach($items as $it): ?>
                        <div class="item-row">
                            <div class="item-info">
                                <span class="item-nome"><?= htmlspecialchars((string) ($it['nome'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
                                <span class="item-qty">Qtd: <?= (int) ($it['qty'] ?? 0) ?></span>
                            </div>
                            <span class="item-subtotal">R$ <?= number_format((float) ($it['price'] ?? 0) * (int) ($it['qty'] ?? 0), 2, ',', '.') ?></span>
                        </div>
                    <?php endforeach; ?>

                    <div class="order-total">
                        <span class="order-total-label">Total</span>
                        <span class="order-total-value">R$ <?= number_format((float) $order['total_pedido'], 2, ',', '.') ?></span>
                    </div>
                </div>
            </div>

            <!-- Card: Entrega -->
            <div class="confirmacao-card">
                <div class="confirmacao-card-header">
                    <div class="card-icon card-icon--entrega">
                        <svg viewBox="0 0 24 24"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h2>Informações de Entrega</h2>
                </div>
                <div class="confirmacao-card-body">
                    <div class="entrega-info">
                        <div class="entrega-bloco">
                            <div class="entrega-bloco-icon">
                                <svg viewBox="0 0 24 24"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div class="entrega-bloco-texto">
                                <span class="entrega-bloco-label">Endereço de Entrega</span>
                                <span class="entrega-bloco-valor"><?= nl2br(htmlspecialchars($order['endereco'])) ?></span>
                            </div>
                        </div>
                        <div class="entrega-bloco">
                            <div class="entrega-bloco-icon">
                                <svg viewBox="0 0 24 24"><path d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </div>
                            <div class="entrega-bloco-texto">
                                <span class="entrega-bloco-label">Forma de Pagamento</span>
                                <span class="pagamento-tag"><?= htmlspecialchars($order['forma_pagamento']) ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Botões -->
            <div class="confirmacao-botoes">
                <a href="index.php" class="btn-voltar">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Voltar à Vitrine
                </a>
                <a href="index.php" class="btn-novo">
                    Fazer Novo Pedido
                    <svg viewBox="0 0 24 24" fill="none"><path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            </div>

        </div>
    </main>

    <?php include_once __DIR__ . '/../Cabecalho&UL/Rodape.php'; ?>

    <?php if ($isHyperswitchOnline && !$isPaymentConfirmed): ?>
    <script src="https://beta.hyperswitch.io/v1/HyperLoader.js"></script>
    <?php endif; ?>
    <?php if ($isPixManual && !$isPaymentConfirmed): ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <?php endif; ?>
    <script>
    (() => {
        const panel = document.getElementById('payment-panel');
        if (!panel) return;
        const code = panel.dataset.code;
        const statusText = document.getElementById('live-order-status');
        const paymentText = document.getElementById('live-payment-status');
        const message = document.getElementById('payment-message');

        async function refreshStatus() {
            try {
                const response = await fetch('../../Processos/order_status.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({codigo: code})
                });
                if (!response.ok) return;
                const data = await response.json();
                if (statusText && data.status_label) statusText.textContent = data.status_label;
                if (paymentText && data.payment_label) paymentText.textContent = data.payment_label;
                if (data.status && data.status !== 'Aguardando Pagamento') {
                    if (message) message.textContent = 'Pagamento/status confirmado. Avançando para a próxima etapa...';
                    window.location.reload();
                    return;
                }
                if (data.status_pagamento === 'pago') {
                    if (message) message.textContent = 'Pagamento confirmado. Seu pedido será preparado após aprovação.';
                    window.location.reload();
                }
            } catch (error) {
                console.error('Falha ao atualizar o pedido/pagamento.', error);
            }
        }

        async function copyText(text, button, successText) {
            const original = button.dataset.copyDefault || button.textContent;
            try {
                await navigator.clipboard.writeText(text);
                button.textContent = successText;
                button.classList.add('copied');
                setTimeout(() => {
                    button.textContent = original;
                    button.classList.remove('copied');
                }, 2000);
            } catch (error) {
                const area = document.createElement('textarea');
                area.value = text;
                area.setAttribute('readonly', '');
                area.style.position = 'absolute';
                area.style.left = '-9999px';
                document.body.appendChild(area);
                area.select();
                try { document.execCommand('copy'); } catch (e) {}
                document.body.removeChild(area);
                button.textContent = successText;
                button.classList.add('copied');
                setTimeout(() => {
                    button.textContent = original;
                    button.classList.remove('copied');
                }, 2000);
            }
        }

        const copyButton = document.getElementById('copy-code');
        if (copyButton) {
            copyButton.dataset.copyDefault = 'Copiar código';
            copyButton.addEventListener('click', () => copyText(code, copyButton, 'Código copiado'));
        }

        document.querySelectorAll('.copy-action[data-copy-target]').forEach((button) => {
            const target = document.getElementById(button.dataset.copyTarget);
            if (!target) return;
            button.dataset.copyDefault = button.dataset.copyDefault || button.textContent;
            button.addEventListener('click', () => {
                const value = 'value' in target ? target.value : target.textContent;
                copyText(value || '', button, 'Copiado!');
            });
        });

        const pixQrElement = document.getElementById('pix-qrcode');
        if (pixQrElement && !pixQrElement.dataset.ready) {
            const pixCodeElement = document.getElementById('pix-copy-paste');
            const pixCode = pixCodeElement ? pixCodeElement.value : '';
            if (pixCode && typeof QRCode === 'function') {
                new QRCode(pixQrElement, {
                    text: pixCode,
                    width: 204,
                    height: 204,
                    correctLevel: QRCode.CorrectLevel.M
                });
                pixQrElement.dataset.ready = '1';
            } else if (pixCode) {
                pixQrElement.textContent = 'QR Code indisponível no momento. Use o código Copia e Cola.';
            }
        }

        if (panel.dataset.hyperswitch !== '1' || panel.dataset.paid === '1') {
            if (panel.dataset.awaitingPayment === '1') {
                window.setInterval(refreshStatus, 8000);
                refreshStatus();
            }
            return;
        }

        if (panel.dataset.awaitingPayment === '1') {
            window.setInterval(refreshStatus, 8000);
        }
        const submitButton = document.getElementById('payment-submit');
        let widgets;
        let hyper;

        async function initializePayment() {
            submitButton.disabled = true;
            submitButton.textContent = 'Preparando pagamento…';
            message.textContent = '';
            try {
                const response = await fetch('../../Processos/create_payment.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({codigo: code, csrf_token: panel.dataset.csrf})
                });
                const data = await response.json();
                if (!response.ok) throw new Error(data.error || 'Não foi possível iniciar o pagamento.');
                if (typeof Hyper !== 'function') throw new Error('O componente seguro de pagamento não carregou. Atualize a página.');

                hyper = Hyper(data.publishable_key, {customBackendUrl: data.api_base_url});
                widgets = hyper.widgets({
                    appearance: {theme: 'midnight'},
                    clientSecret: data.client_secret
                });
                const checkout = widgets.create('payment', {
                    layout: 'tabs',
                    wallets: {walletReturnUrl: window.location.href}
                });
                checkout.mount('#unified-checkout');
                submitButton.disabled = false;
                submitButton.textContent = 'Pagar pedido';
            } catch (error) {
                message.textContent = error.message || 'Falha inesperada ao preparar o pagamento.';
                submitButton.disabled = false;
                submitButton.textContent = 'Tentar novamente';
                submitButton.onclick = initializePayment;
            }
        }

        submitButton.addEventListener('click', async () => {
            if (!widgets) {
                initializePayment();
                return;
            }
            submitButton.disabled = true;
            message.textContent = '';
            try {
                const result = await hyper.confirmPayment({
                    widgets,
                    confirmParams: {return_url: window.location.href},
                    redirect: 'always'
                });
                if (result.error) {
                    message.textContent = result.error.message || 'O pagamento não foi autorizado. Confira os dados e tente novamente.';
                    submitButton.disabled = false;
                }
                if (result.status) {
                    message.textContent = 'Pagamento enviado. Aguardando confirmação segura do gateway…';
                    refreshStatus();
                }
            } catch (error) {
                message.textContent = error.message || 'O pagamento não pôde ser confirmado. Tente novamente.';
                submitButton.disabled = false;
            }
        });

        initializePayment();
        window.setInterval(refreshStatus, 8000);
    })();
    </script>
</body>
</html>