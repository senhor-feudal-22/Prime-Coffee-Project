<?php
session_start();
require_once __DIR__ . '/../../../../sql/conecta.php';
require_once __DIR__ . '/../../Processos/payment_security.php';
$cart = $_SESSION['carrinho'] ?? [];
if (empty($cart)) {
    header('Location: index.php');
    exit;
}

$total = 0;
foreach ($cart as $it) {
    $total += (float)($it['price'] ?? 0) * (int)($it['qty'] ?? 0);
}

$clienteLogado = null;
if (!empty($_SESSION['cliente_id'])) {
    $stmtCliente = $conn->prepare('SELECT nome, telefone, endereco FROM clientes WHERE id = ? LIMIT 1');
    $stmtCliente->execute([$_SESSION['cliente_id']]);
    $clienteLogado = $stmtCliente->fetch(PDO::FETCH_ASSOC) ?: null;
}

$clienteNomePadrao = $clienteLogado['nome'] ?? '';
$clienteTelefonePadrao = $clienteLogado['telefone'] ?? '';
$clienteEnderecoPadrao = $clienteLogado['endereco'] ?? '';
$_SESSION['checkout_nonce'] = bin2hex(random_bytes(24));

$errorCode = is_string($_GET['erro'] ?? null) ? $_GET['erro'] : '';
$errorMessage = '';

switch ($errorCode) {
    case 'estoque':
        $errorMessage = 'A quantidade solicitada excede o estoque disponível para um ou mais produtos.';
        break;
    case 'pedido':
        $errorMessage = 'Não foi possível concluir a compra. Verifique os dados e tente novamente.';
        break;
    case 'campos':
        $errorMessage = 'Preencha todos os dados de entrega antes de finalizar a compra.';
        break;
    case 'sessao':
        $errorMessage = 'Sua sessão de compra expirou. Revise os dados e tente novamente.';
        break;
    case 'configuracao':
        $errorMessage = 'A finalização está temporariamente indisponível. Informe a equipe da cafeteria.';
        break;
    default:
        $errorMessage = '';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prime Coffee — Finalizar Compra</title>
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
        }

        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }

        body {
            font-family: Arial, sans-serif;
            background-color: var(--cream);
            color: var(--cafe-profundo);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            position: relative;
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
            box-shadow: 0 4px 0 0 rgb(143, 93, 32);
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

        .menu-btn, .nav-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 16px;
            border-radius: 8px;
            color: var(--cream);
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: background-color .2s ease, color .2s ease, transform .2s ease;
        }

        .menu-btn:hover, .nav-link:hover {
            color: var(--caramelo);
            background: rgba(255, 255, 255, .08);
            transform: translateY(-1px);
        }

        /* =========================================
           MAIN — CHECKOUT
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

        .checkout-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 48px 24px 0;
            position: relative;
            z-index: 1;
            animation: fadeUp 0.7s ease forwards;
        }

        /* ── Page header ── */
        .checkout-header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 36px;
        }

        .checkout-header-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--sucesso), rgb(72,150,76));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(56,120,60,0.25);
        }

        .checkout-header-icon svg { width: 24px; height: 24px; fill: white; }

        .checkout-header h1 {
            font-family: Arial, sans-serif;
            font-size: 30px;
            font-weight: 400;
            color: #fff;
        }

        /* ── Steps indicator ── */
        .checkout-steps {
            display: flex;
            align-items: center;
            gap: 0;
            margin-bottom: 32px;
            animation: fadeUp 0.7s ease 0.1s both;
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
            font-size: 20px;
            font-weight: 500;
            background: var(--cream-dark);
            color: var(--text-muted);
            transition: all 0.3s ease;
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
        
        .checkout-step.done .step-num {
            background: var(--sucesso);
            color: #fff;
        }

        .checkout-step.done {
            color: rgb(56, 120, 60);
        }

        /* ── Two-column grid ── */
        .checkout-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 28px;
            align-items: start;
        }

        /* ── Card base ── */
        .checkout-card {
            background: var(--card-bg);
            border-radius: 16px;
            overflow: hidden;
            box-shadow:
                0 1px 3px rgba(74,38,12,0.04),
                0 8px 30px rgba(74,38,12,0.06);
            border-top: 5px solid var(--marrom-principal);
        }

        .checkout-card-header {
            padding: 22px 28px 16px;
            border-bottom: 2px solid var(--cream-dark);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .checkout-card-header .card-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .checkout-card-header .card-icon svg {
            width: 18px;
            height: 18px;
        }

        .checkout-card-header .card-icon--summary {
            background: rgba(242,171,59,0.12);
        }

        .checkout-card-header .card-icon--summary svg { fill: var(--caramelo); }

        .checkout-card-header .card-icon--form {
            background: rgba(143,93,32,0.1);
        }

        .checkout-card-header .card-icon--form svg { fill: var(--marrom-principal); }

        .checkout-card-header h2 {
            font-family: Arial, sans-serif;
            font-size: 20px;
            font-weight: 400;
            color: var(--cafe-profundo);
        }

        .checkout-card-body {
            padding: 24px 28px 28px;
        }

        /* =========================================
           ORDER SUMMARY
           ========================================= */
        .order-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 0;
            border-bottom: 1px solid #f0ebe5;
        }

        .order-item:last-of-type {
            border-bottom: none;
        }

        .order-item-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .order-item-name {
            font-weight: 600;
            font-size: 15px;
            color: var(--cafe-profundo);
            line-height: 1.3;
        }

        .order-item-qty {
            font-family: Arial, sans-serif;
            font-size: 11px;
            font-weight: 500;
            color: var(--text-muted);
            letter-spacing: 0.5px;
        }

        .order-item-price {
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

        /* Total row */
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

        /* =========================================
           DELIVERY FORM
           ========================================= */
        .checkout-form .campo {
            margin-bottom: 20px;
        }

        .checkout-form label {
            display: block;
            color: var(--marrom-principal);
            font-family: Arial, sans-serif;
            font-weight: 500;
            font-size: 12px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .checkout-form input,
        .checkout-form textarea,
        .checkout-form select {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid var(--cream-dark);
            border-radius: 10px;
            background-color: #fefdfb;
            color: var(--cafe-profundo);
            font-family: Arial, sans-serif;
            font-size: 15px;
            transition: all 0.3s cubic-bezier(0.22,1,0.36,1);
            appearance: none;
            -webkit-appearance: none;
        }

        .checkout-form textarea {
            min-height: 90px;
            line-height: 1.6;
            resize: vertical;
        }

        .checkout-form select {
            background-image: url("data:image/svg+xml,%3Csvg width='12' height='8' viewBox='0 0 12 8' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1 1.5L6 6.5L11 1.5' stroke='%238a7e75' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            padding-right: 44px;
            cursor: pointer;
        }

        .checkout-form input::placeholder,
        .checkout-form textarea::placeholder {
            color: #c5bdb5;
            font-style: italic;
        }

        .checkout-form input:focus,
        .checkout-form textarea:focus,
        .checkout-form select:focus {
            outline: none;
            border-color: var(--caramelo);
            box-shadow: 0 0 0 4px var(--caramelo-glow);
            background-color: #ffffff;
        }

        .checkout-form input:hover:not(:focus),
        .checkout-form textarea:hover:not(:focus),
        .checkout-form select:hover:not(:focus) {
            border-color: #d5cdc5;
        }

        /* Payment icons */
        .payment-options {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .payment-option {
            flex: 1;
            position: relative;
        }

        .payment-option input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .payment-option label {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            padding: 14px 8px;
            border: 2px solid var(--cream-dark);
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
        }

        .payment-option label span {
            font-family: Arial, sans-serif;
            font-size: 11px;
            font-weight: 500;
            color: var(--text-muted);
            letter-spacing: 0.3px;
        }

        .payment-option label .pay-icon {
            font-size: 22px;
            line-height: 1;
        }

        .payment-option input:checked + label {
            border-color: var(--caramelo);
            background: rgba(242,171,59,0.06);
            box-shadow: 0 0 0 4px var(--caramelo-glow);
        }

        .payment-option input:checked + label span {
            color: var(--marrom-principal);
            font-weight: 500;
        }

        .payment-option label:hover {
            border-color: #d5cdc5;
        }

        /* Submit button */
        .btn-finalizar {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, var(--sucesso) 0%, rgb(72,150,76) 100%);
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-family: Arial, sans-serif;
            font-size: 17px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.35s cubic-bezier(0.22,1,0.36,1);
            margin-top: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            position: relative;
            overflow: hidden;
        }

        .btn-finalizar:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(56,120,60,0.35);
            background: linear-gradient(135deg, rgb(72,150,76) 0%, rgb(90,170,94) 100%);
        }

        .btn-finalizar:active { transform: translateY(0); }
        .btn-finalizar svg { width: 20px; height: 20px; fill: white; }

        /* Secure badge */
        .secure-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-top: 14px;
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: var(--text-muted);
            letter-spacing: 0.3px;
        }

        .secure-badge svg {
            width: 14px;
            height: 14px;
            stroke: var(--text-muted);
            fill: none;
        }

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
        @media (max-width: 860px) {
            .checkout-grid {
                grid-template-columns: 1fr;
                gap: 24px;
            }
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
                font-size: 20px;
                padding: 7px 12px;
            }

            .checkout-container { padding: 32px 16px 0; }
            .checkout-header h1 { font-size: 24px; }

            .checkout-card-header { padding: 18px 20px 14px; }
            .checkout-card-body { padding: 20px; }

            .order-total-value { font-size: 24px; }

            .rodape-container {
                gap: 30px;
                padding: 40px 20px 30px;
            }
        }

        @media (max-width: 480px) {
            .checkout-steps {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }

            .checkout-step-line {
                width: 1px;
                height: 16px;
                margin: 0 0 0 14px;
            }

            .payment-options {
                flex-direction: column;
            }

            .btn-finalizar { font-size: 20px;    padding: 14px; }
        }
    </style>
    <link rel="stylesheet" href="/ProgramaTCC/css/page_animation.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/page_animation.css') ?>">
    <link rel="stylesheet" href="../../../../css/checkout-prime.css">
</head>
<body>

    <?php include_once __DIR__ . '/../Cabecalho&UL/UL.php'; ?>

    <aside class="sticky-checkout" id="sticky-checkout" aria-hidden="true">
        <div><span>Seu pedido</span><strong>R$ <?= number_format($total, 2, ',', '.') ?></strong></div>
        <button type="submit" form="checkout-form">Finalizar pedido</button>
    </aside>

    <!-- CONTEÚDO -->
    <main class="pagina">
        <div class="checkout-container">

            <?php if ($errorMessage !== ''): ?>
                <div class="checkout-alert" role="alert" style="background:#fff3f3;border:1px solid #d8a7a7;color:#7a2d2d;border-radius:12px;padding:14px 16px;margin-bottom:24px;font-weight:600;">
                    <?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>
            <p class="tracking-shortcut"><a href="rastrear_pedido.php">Já fez um pedido? Acompanhe com seu código de recibo.</a></p>

            <!-- Header -->
            <div class="checkout-header">
                <div class="checkout-header-icon">
                    <svg viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h1>Finalizar Compra</h1>
            </div>

            <!-- Steps -->
            <div class="checkout-steps">
                <div class="checkout-step">
                    <span class="step-num" style="background: rgb(56, 120, 60); color: #fff;">✓</span>
                    <span style="color: rgb(56, 120, 60);">Carrinho</span>
                </div>
                <div class="checkout-step-line"></div>
                <div class="checkout-step active">
                    <span class="step-num">2</span>
                    <span>Checkout</span>
                </div>
                <div class="checkout-step-line"></div>
                <div class="checkout-step">
                    <span class="step-num">3</span>
                    <span>Confirmação</span>
                </div>
            </div>

            <!-- Grid -->
            <div class="checkout-grid">

                <!-- COLUNA 1 — RESUMO -->
                <div class="checkout-card">
                    <div class="checkout-card-header">
                        <div class="card-icon card-icon--summary">
                            <svg viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        </div>
                        <h2>Resumo do Pedido</h2>
                    </div>
                    <div class="checkout-card-body">
                        <?php foreach($cart as $it): $sub = $it['price'] * $it['qty']; ?>
                            <div class="order-item">
                                <div class="order-item-info">
                                    <span class="order-item-name"><?= htmlspecialchars($it['nome']) ?></span>
                                    <span class="order-item-qty">Qtd: <?= $it['qty'] ?></span>
                                </div>
                                <span class="order-item-price">R$ <?= number_format($sub, 2, ',', '.') ?></span>
                            </div>
                        <?php endforeach; ?>

                        <div class="order-total">
                            <span class="order-total-label">Total</span>
                            <span class="order-total-value">R$ <?= number_format($total, 2, ',', '.') ?></span>
                        </div>
                    </div>
                </div>

                <!-- COLUNA 2 — FORMULÁRIO -->
                <div class="checkout-card">
                    <div class="checkout-card-header">
                        <div class="card-icon card-icon--form">
                            <svg viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        </div>
                        <h2>Informações de Entrega</h2>
                    </div>
                    <div class="checkout-card-body">
                        <form action="../../Processos/submit_order.php" method="post" id="checkout-form" class="checkout-form">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(payment_session_token(), ENT_QUOTES, 'UTF-8') ?>">
                            <input type="hidden" name="checkout_nonce" value="<?= htmlspecialchars($_SESSION['checkout_nonce'], ENT_QUOTES, 'UTF-8') ?>">

                            <div class="campo">
                                <label for="nome">Nome completo</label>
                                <input type="text" name="nome" id="nome" placeholder="Seu nome completo" value="<?= htmlspecialchars($clienteNomePadrao, ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>

<div class="campo">
                                <label for="telefone">Telefone</label>
                                <input type="tel" name="telefone" id="telefone" placeholder="(48) 99999-0000" maxlength="16" value="<?= htmlspecialchars($clienteTelefonePadrao, ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>

                            <div class="campo">
                                <label for="endereco">Endereço de entrega</label>
                                <textarea name="endereco" id="endereco" placeholder="Rua, número, bairro, cidade..." required><?= htmlspecialchars($clienteEnderecoPadrao, ENT_QUOTES, 'UTF-8') ?></textarea>
                            </div>

                            <div class="campo">
                                <label>Forma de Pagamento</label>
                                <div class="payment-options">
                                    <div class="payment-option">
                                        <input type="radio" name="forma_pagamento" id="pay-pix-manual" value="PIX Manual">
                                        <label for="pay-pix-manual">
                                            <span class="pay-icon">♦</span>
                                            <span>PIX Manual (chave e Copia e Cola)</span>
                                        </label>
                                    </div>
                                    <div class="payment-option">
                                        <input type="radio" name="forma_pagamento" id="pay-dinheiro" value="Dinheiro">
                                        <label for="pay-dinheiro">
                                            <span class="pay-icon">&#36;</span>
                                            <span>Dinheiro</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <input type="hidden" name="total" value="<?= number_format($total, 2, '.', '') ?>">

                            <button type="submit" class="btn-finalizar">
                                <svg viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                Finalizar Compra
                            </button>

                            <div class="secure-badge">
                                <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                    <path d="M7 11V7a5 5 0 0110 0v4"/>
                                </svg>
                                Pagamento seguro e criptografado
                            </div>

                        </form>
                    </div>
                </div>

            </div><!-- /checkout-grid -->
        </div><!-- /checkout-container -->
    </main>

    <?php include_once __DIR__ . '/../Cabecalho&UL/Rodape.php'; ?>

    <script>
        const stickyCheckout = document.getElementById('sticky-checkout');
        const primaryCheckoutButton = document.querySelector('#checkout-form .btn-finalizar');
        if (stickyCheckout && primaryCheckoutButton && 'IntersectionObserver' in window) {
            const checkoutObserver = new IntersectionObserver(([entry]) => {
                const visible = !entry.isIntersecting && window.scrollY > 160;
                stickyCheckout.classList.toggle('is-visible', visible);
                stickyCheckout.setAttribute('aria-hidden', String(!visible));
                stickyCheckout.inert = !visible;
            }, {threshold: 0.15});
            checkoutObserver.observe(primaryCheckoutButton);
        }

        function mascaraTelefone(valor) {
            // Remove tudo o que não for dígito
            let r = valor.replace(/\D/g, "");

            // Remove o zero inicial, se houver
            r = r.replace(/^0/, "");

        if (r.length > 10) {
            // Celular com 11 dígitos: (XX) 9XXXX-XXXX
            r = r.replace(/^(\d{2})(\d{5})(\d{4}).*/, "($1) $2-$3");
        } else if (r.length > 5) {
            // Telefone fixo ou digitando: (XX) XXXX-XXXX
            r = r.replace(/^(\d{2})(\d{4})(\d{0,4}).*/, "($1) $2-$3");
        } else if (r.length > 2) {
            // Apenas DDD e início: (XX) XXXX
            r = r.replace(/^(\d{2})(\d{0,5})/, "($1) $2");
        } else if (r.length > 0) {
            // Apenas DDD: (XX
            r = r.replace(/^(\d*)/, "($1");
        }

        return r;
        }

            // Exemplo de uso em um input do HTML:
            const inputTelefone = document.getElementById("telefone");

            inputTelefone.addEventListener("input", function (e) {
            e.target.value = mascaraTelefone(e.target.value);
        });
    </script>
</body>
</html>