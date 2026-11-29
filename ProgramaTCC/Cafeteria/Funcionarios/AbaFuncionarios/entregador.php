<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['cargo'])) {
    header("Location: ../Home/LoginFuncionario.php");
    exit;
}
require_once __DIR__ . '/../../../sql/conecta.php';
require_once __DIR__ . '/../../Clientes/Processos/payment_security.php';
$stmt = $conn->query("SELECT * FROM pedidos WHERE status = 'A Caminho' ORDER BY data_pedido DESC");
$pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);
$valorTotal = 0;
foreach ($pedidos as $p) $valorTotal += $p['total_pedido'];
$qtd = count($pedidos);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prime Coffee — Entregador</title>
<style>
        /* ═══════════════════════════════════════════
           VARIÁVEIS
           ═══════════════════════════════════════════ */
        :root {
            --cafe-profundo: rgb(74, 38, 12);
            --marrom-principal: rgb(143, 93, 32);
            --caramelo: rgb(242, 171, 59);
            --caramelo-glow: rgba(242, 171, 59, 0.25);
            --cream: #fdfaf6;
            --cream-dark: #e8e0d9;
            --text-muted: #8a7e75;
            --fundo-escuro: rgb(50, 25, 8);
            --card-bg: #ffffff;
            --entrega: rgb(40, 100, 160);
            --entrega-light: rgb(60, 130, 190);
            --entrega-glow: rgba(40, 100, 160, 0.2);
            --entrega-sutil: rgba(40, 100, 160, 0.06);
            --borda-fina: #f0ebe5;
        }

        /* ═══════════════════════════════════════════
           RESET
           ═══════════════════════════════════════════ */
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }

        body {
            background-color: var(--cream);
            color: var(--cafe-profundo);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            position: relative;
        }

        /* grain */
        body::before {
            content: '';
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='1'/%3E%3C/svg%3E");
        }

        /* ═══════════════════════════════════════════
           ANIMAÇÕES
           ═══════════════════════════════════════════ */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(28px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @keyframes scaleCheck {
            from { opacity: 0; transform: scale(0.4) rotate(-10deg); }
            to   { opacity: 1; transform: scale(1) rotate(0deg); }
        }

        @keyframes slideDown {
            from { transform: translateY(-100%); opacity: 0; }
            to   { transform: translateY(0); opacity: 1; }
        }

        @keyframes pulse {
            0%, 100% { box-shadow: 0 4px 15px var(--entrega-glow); }
            50%      { box-shadow: 0 4px 25px rgba(40, 100, 160, 0.35); }
        }

        @keyframes shimmer {
            0%   { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        /* ═══════════════════════════════════════════
           HEADER
           ═══════════════════════════════════════════ */
        .cabecalho {
            background: linear-gradient(135deg, var(--cafe-profundo) 0%, rgb(90, 50, 18) 100%);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.25);
            position: sticky;
            top: 0;
            z-index: 1000;
            width: 100%;
            animation: slideDown 0.57s ease forwards;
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
        }

        .menu-navegacao img {
            height: 55px;
            object-fit: contain;
            transition: transform 0.4s cubic-bezier(0.22, 1, 0.36, 1);
            filter: drop-shadow(0 2px 6px rgba(0, 0, 0, 0.3));
        }

        .menu-navegacao img:hover {
            transform: scale(1.08) rotate(-1deg);
        }

        .menu-botoes { display: flex; align-items: center; gap: 8px; }

        .nav-link {
            color: var(--cream) !important;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            padding: 9px 18px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            background-color: var(--marrom-principal);
            color: #fff !important;
            transform: translateY(-1px);
        }

        .nav-link--cadastro {
            background: var(--marrom-principal);
            color: #fff !important;
            box-shadow: 0 2px 10px rgba(143, 93, 32, 0.3);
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
            width: 0;
            height: 2px;
            background: var(--caramelo);
            border-radius: 2px;
            transition: width 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .menu-btn:hover::after { width: calc(100% - 36px); }

        .menu-btn svg {
            width: 16px;
            height: 16px;
            transform: rotate(-45deg);
            transition: all 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .menu-btn:hover svg { transform: rotate(-25deg) translateX(4px); }
        .menu-btn:hover { color: var(--caramelo); }

        /* ═══════════════════════════════════════════
           PÁGINA
           ═══════════════════════════════════════════ */
        .pagina {
            flex: 1;
            position: relative;
            z-index: 1;
            padding-bottom: 60px;
            background: #836135;
        }

        .entregador-container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 48px 24px 0;
            position: relative;
            z-index: 1;
        }

        /* blob decorativo */
        .entregador-container::before {
            content: '';
            position: absolute;
            top: -60px;
            right: -8%;
            width: 360px;
            height: 360px;
            background: radial-gradient(ellipse, rgba(40, 100, 160, 0.045) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
            animation: float 10s ease-in-out infinite;
            z-index: 0;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); }
            50%      { transform: translateY(-20px) scale(1.05); }
        }

        /* ═══════════════════════════════════════════
           PAGE HEADER
           ═══════════════════════════════════════════ */
        .page-header {
            display: flex;
            align-items: flex-start;
            gap: 18px;
            margin-bottom: 8px;
            animation: fadeUp 0.6s ease forwards;
            position: relative;
            z-index: 1;
        }

        .page-header-icon {
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, var(--entrega) 0%, var(--entrega-light) 100%);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 20px var(--entrega-glow);
            flex-shrink: 0;
            animation: pulse 3s ease-in-out infinite;
        }

        .page-header-icon svg {
            width: 28px;
            height: 28px;
            fill: none;
            stroke: #fff;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .page-header-text h1 {
            font-size: 32px;
            font-weight: 400;
            line-height: 1.15;
            color: #fff;
        }

        .page-header-text p {
            font-size: 15px;
            color: var(--text-muted);
            margin-top: 4px;
            line-height: 1.5;
            color: #fff;
        }

        .page-header-text .pedido-count {
            font-size: 13px;
            color: var(--text-muted);
            background: var(--cream-dark);
            padding: 4px 14px;
            border-radius: 20px;
            margin-left: auto;
        }

        /* ═══════════════════════════════════════════
           STATS
           ═══════════════════════════════════════════ */
        .stats-row {
            display: flex;
            gap: 16px;
            margin: 28px 0;
            animation: fadeUp 0.6s ease 0.1s both;
            position: relative;
            z-index: 1;
        }

        .stat-card {
            flex: 1;
            background: var(--card-bg);
            border-radius: 14px;
            padding: 22px 24px;
            box-shadow:
                0 1px 3px rgba(74, 38, 12, 0.04),
                0 6px 20px rgba(74, 38, 12, 0.05);
            display: flex;
            align-items: center;
            gap: 16px;
            border-top: 3px solid var(--entrega);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow:
                0 4px 8px rgba(74, 38, 12, 0.06),
                0 12px 30px rgba(74, 38, 12, 0.08);
        }

        .stat-card__icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .stat-card__icon--entrega {
            background: var(--entrega-glow);
        }

        .stat-card__icon--caramelo {
            background: rgba(242, 171, 59, 0.12);
        }

        .stat-card__icon svg {
            width: 22px;
            height: 22px;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .stat-card__icon--entrega svg { stroke: var(--entrega); }
        .stat-card__icon--caramelo svg { stroke: var(--caramelo); }

        .stat-card__info {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .stat-card__value {
            font-size: 28px;
            color: var(--cafe-profundo);
            line-height: 1;
        }

        .stat-card__label {
            font-size: 11px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1.2px;
        }

        /* ═══════════════════════════════════════════
           CARD PRINCIPAL
           ═══════════════════════════════════════════ */
        .entregas-card {
            background: var(--card-bg);
            border-radius: 16px;
            overflow: hidden;
            box-shadow:
                0 1px 3px rgba(74, 38, 12, 0.04),
                0 8px 30px rgba(74, 38, 12, 0.06);
            border-top: 5px solid var(--entrega);
            animation: fadeUp 0.6s ease 0.2s both;
            position: relative;
            z-index: 1;
        }

        .entregas-card__header {
            padding: 24px 28px 18px;
            border-bottom: 2px solid var(--cream-dark);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .entregas-card__header-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .entregas-card__icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--entrega-glow);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .entregas-card__icon svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: var(--entrega);
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .entregas-card__title {
            font-size: 20px;
            font-weight: 400;
            color: var(--cafe-profundo);
        }

        .header-badge {
            font-size: 11px;
            color: #fff;
            background: var(--entrega);
            padding: 5px 16px;
            border-radius: 20px;
            font-weight: 500;
            letter-spacing: 0.3px;
        }

        /* ═══════════════════════════════════════════
           TABELA
           ═══════════════════════════════════════════ */
        .table-wrap {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .tabela-entregas {
            width: 100%;
            border-collapse: collapse;
        }

        .tabela-entregas thead th {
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

        .tabela-entregas tbody tr {
            transition: background 0.2s ease;
        }

        .tabela-entregas tbody tr:hover {
            background: var(--entrega-sutil);
        }

        .tabela-entregas tbody td {
            padding: 18px 24px;
            border-bottom: 1px solid var(--borda-fina);
            vertical-align: middle;
            font-size: 15px;
            color: var(--cafe-profundo);
        }

        .tabela-entregas tbody tr:last-child td {
            border-bottom: none;
        }

        /* Células */
        .cell-pedido {
            font-size: 13px;
            font-weight: 500;
            color: var(--entrega);
            background: var(--entrega-sutil);
            padding: 5px 14px;
            border-radius: 8px;
            display: inline-block;
        }

        .cell-cliente {
            font-weight: 600;
            font-size: 15px;
        }

        .cell-endereco {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.5;
            max-width: 300px;
        }

        .cell-endereco svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
            margin-top: 2px;
            stroke: var(--entrega);
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .cell-total {
            font-size: 18px;
            color: var(--cafe-profundo);
            white-space: nowrap;
        }

        /* ═══════════════════════════════════════════
           BOTÃO CONFIRMAR
           ═══════════════════════════════════════════ */
        .btn-entregue {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 22px;
            background: linear-gradient(135deg, var(--entrega) 0%, var(--entrega-light) 100%);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
            position: relative;
            overflow: hidden;
            transition: all 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .btn-entregue::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, transparent 0%, rgba(255, 255, 255, 0.12) 100%);
            opacity: 0;
            transition: opacity 0.35s ease;
        }

        .btn-entregue:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px var(--entrega-glow);
            background: linear-gradient(135deg, var(--entrega-light) 0%, rgb(80, 150, 210) 100%);
        }

        .btn-entregue:hover::before { opacity: 1; }
        .btn-entregue:active { transform: translateY(0); }

        .btn-entregue svg {
            width: 16px;
            height: 16px;
            fill: none;
            stroke: #fff;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .btn-cancelar-entrega {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 18px;
            background: linear-gradient(135deg, #a33d2e 0%, #c9644d 100%);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
            margin-left: 10px;
            transition: all 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .btn-cancelar-entrega:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(163, 61, 46, 0.25);
        }

        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(26, 16, 8, 0.7);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            padding: 20px;
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal-box {
            width: min(100%, 420px);
            background: #fff;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
            color: var(--cafe-profundo);
        }

        .modal-box h3 {
            margin: 0 0 12px;
            font-size: 24px;
        }

        .modal-box textarea {
            width: 100%;
            min-height: 110px;
            border: 1px solid var(--borda-fina);
            border-radius: 10px;
            padding: 12px;
            resize: vertical;
            font-size: 14px;
            margin: 12px 0;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 12px;
        }

        .modal-actions button {
            border: none;
            border-radius: 8px;
            padding: 10px 16px;
            cursor: pointer;
            font-weight: 700;
        }

        .modal-actions .secondary {
            background: #e9dfd0;
            color: var(--cafe-profundo);
        }

        .modal-actions .primary {
            background: #a33d2e;
            color: white;
        }

        /* ═══════════════════════════════════════════
           EMPTY STATE
           ═══════════════════════════════════════════ */
        .empty-state {
            text-align: center;
            padding: 72px 24px;
        }

        .empty-state__icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 24px;
            background: linear-gradient(135deg, rgba(40, 100, 160, 0.08), rgba(40, 100, 160, 0.03));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: scaleCheck 0.6s cubic-bezier(0.22, 1, 0.36, 1) 0.1s both;
        }

        .empty-state__icon svg {
            width: 36px;
            height: 36px;
            fill: none;
            stroke: var(--entrega);
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .empty-state h3 {
            font-size: 22px;
            color: var(--cafe-profundo);
            margin-bottom: 8px;
        }

        .empty-state p {
            color: var(--text-muted);
            font-size: 15px;
            max-width: 380px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* ═══════════════════════════════════════════
           TOAST
           ═══════════════════════════════════════════ */
        .toast {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: var(--cafe-profundo);
            color: var(--cream);
            font-size: 15px;
            font-weight: 600;
            padding: 16px 28px 16px 20px;
            border-radius: 12px;
            border-left: 4px solid var(--caramelo);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
            z-index: 2000;
            transform: translateX(130%);
            opacity: 0;
            transition: all 0.5s cubic-bezier(0.22, 1, 0.36, 1);
            display: flex;
            align-items: center;
            gap: 10px;
            max-width: 380px;
        }

        .toast.show {
            transform: translateX(0);
            opacity: 1;
        }

        .toast svg {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        /* ═══════════════════════════════════════════
           RODAPÉ
           ═══════════════════════════════════════════ */
        .rodape {
            background: linear-gradient(180deg, var(--cafe-profundo) 0%, var(--fundo-escuro) 100%);
            color: var(--cream);
            border-top: 4px solid var(--marrom-principal);
            margin-top: auto;
            width: 100%;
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
            font-size: 14px;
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
            font-size: 15px;
            line-height: 1.7;
            color: #c9bfb5;
        }

        .rodape-link { display: flex; flex-direction: column; }

        .rodape-link-item {
            color: #c9bfb5;
            text-decoration: none;
            font-size: 15px;
            margin-bottom: 14px;
            transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .rodape-link-item::before {
            content: '\2192';
            font-size: 12px;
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
            background-color: rgba(0, 0, 0, 0.25);
            text-align: center;
            padding: 16px 20px;
            font-size: 12px;
            color: #8a7e75;
            letter-spacing: 0.3px;
        }

        /* ═══════════════════════════════════════════
           RESPONSIVE
           ═══════════════════════════════════════════ */
        @media (max-width: 860px) {
            .stats-row { flex-direction: column; }
        }

        @media (max-width: 768px) {
            .menu-navegacao {
                flex-wrap: wrap;
                justify-content: center;
                gap: 10px;
            }
            .menu-navegacao img { height: 45px; }
            .menu-botoes { gap: 4px; }
            .nav-link, .menu-btn { font-size: 13px; padding: 7px 12px; }

            .entregador-container { padding: 32px 16px 0; }
            .page-header-text h1 { font-size: 26px; }

            .entregas-card__header { padding: 18px 20px 14px; }

            .tabela-entregas thead th { padding: 14px; font-size: 10px; }
            .tabela-entregas tbody td { padding: 14px; font-size: 13px; }
            .cell-endereco { max-width: 220px; }

            .toast { left: 16px; right: 16px; bottom: 16px; max-width: none; }

            .rodape-container { gap: 30px; padding: 40px 20px 30px; }
        }

        @media (max-width: 640px) {
            .tabela-entregas thead { display: none; }

            .tabela-entregas tbody tr {
                display: block;
                padding: 20px 16px;
                border-bottom: 2px solid var(--cream-dark);
            }

            .tabela-entregas tbody tr:last-child { border-bottom: none; }

            .tabela-entregas tbody td {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                padding: 7px 0;
                border-bottom: none;
            }

            .tabela-entregas tbody td::before {
                content: attr(data-label);
                    font-size: 10px;
                text-transform: uppercase;
                letter-spacing: 1px;
                color: var(--text-muted);
                font-weight: 500;
                flex-shrink: 0;
                margin-right: 12px;
            }

            .cell-endereco { max-width: none; text-align: right; }

            .tabela-entregas tbody td[data-label="Ações"] { display: block; padding-top: 14px; }
            .tabela-entregas tbody td[data-label="Ações"]::before { display: none; }
            .btn-entregue { width: 100%; justify-content: center; }
        }
</style>

<link rel="stylesheet" href="/ProgramaTCC/css/rodape_termos.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/rodape_termos.css') ?>">
    <link rel="stylesheet" href="/ProgramaTCC/css/page_animation.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/page_animation.css') ?>">
    <link rel="stylesheet" href="/ProgramaTCC/css/employee_product_links.css">
</head>
<body>

<div style="margin: 30px;"></div>
<?php include_once __DIR__ . '/../DIR_HOME/UL_GRAFICO.php'; ?>

    <!-- ═══════════════ PRODUTO ═══════════════ -->
    <main class="pagina" style="background: rgb(74, 38, 12);">
        <div class="entregador-container">

            <!-- Page header -->
            <div class="page-header">
                <div class="page-header-icon">
                    <!-- truck icon -->
                    <svg viewBox="0 0 24 24"><path d="M1 3h15v13H1zM16 8h4l3 4v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                </div>
                <div class="page-header-text">
                    <h1>Pedidos a Caminho</h1>
                    <p>Confirme a entrega dos pedidos que já foram despachados.</p><br>
                    <?php if ($qtd > 0): ?>
                        <span class="pedido-count"><?= $qtd ?> <?= $qtd === 1 ? 'pedido' : 'pedidos' ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($qtd > 0): ?>
            <!-- Stats -->
            <div class="stats-row">
                <div class="stat-card">
                    <div class="stat-card__icon stat-card__icon--entrega">
                        <!-- package icon -->
                        <svg viewBox="0 0 24 24"><path d="M16.5 9.4l-9-5.19M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"/><path d="M3.27 6.96L12 12.01l8.73-5.05M12 22.08V12"/></svg>
                    </div>
                    <div class="stat-card__info">
                        <span class="stat-card__value"><?= $qtd ?></span>
                        <span class="stat-card__label">Para Entregar</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-card__icon stat-card__icon--caramelo">
                        <!-- dollar icon -->
                        <svg viewBox="0 0 24 24"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
                    </div>
                    <div class="stat-card__info">
                        <span class="stat-card__value">R$ <?= number_format($valorTotal, 2, ',', '.') ?></span>
                        <span class="stat-card__label">Valor Total</span>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Card entregas -->
            <div class="entregas-card">
                <div class="entregas-card__header">
                    <div class="entregas-card__header-left">
                        <div class="entregas-card__icon">
                            <svg viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h2 class="entregas-card__title">Entregas Pendentes</h2>
                    </div>
                    <?php if ($qtd > 0): ?>
                        <span class="header-badge">A Caminho</span>
                    <?php endif; ?>
                </div>

                <?php if (empty($pedidos)): ?>
                    <div class="empty-state">
                        <div class="empty-state__icon">
                            <svg viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"/></svg>
                        </div>
                        <h3>Nenhum pedido para entregar</h3>
                        <p>Todas as entregas foram concluídas. Aguarde novos pedidos serem despachados.</p>
                    </div>
                <?php else: ?>
                    <div class="table-wrap">
                        <table class="tabela-entregas">
                            <thead>
                                <tr>
                                    <th>Pedido</th>
                                    <th>Cliente</th>
                                    <th>Endereço</th>
                                    <th>Total</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pedidos as $p): ?>
                                <tr>
                                    <td data-label="Pedido">
                                        <span class="cell-pedido">#<?= $p['id'] ?></span>
                                    </td>
                                    <td data-label="Cliente">
                                        <span class="cell-cliente"><?= htmlspecialchars($p['cliente_nome']) ?></span>
                                    </td>
                                    <td data-label="Endereço">
                                        <span class="cell-endereco">
                                            <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                            <?= htmlspecialchars($p['endereco']) ?>
                                        </span>
                                    </td>
                                    <td data-label="Total">
                                        <span class="cell-total">R$ <?= number_format($p['total_pedido'], 2, ',', '.') ?></span>
                                    </td>
                                    <td data-label="Ações">
                                        <button class="btn-entregue" onclick="confirmarEntrega(<?= $p['id'] ?>)">
                                            <svg viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            Confirmar Entrega
                                        </button>
                                        <button class="btn-cancelar-entrega" onclick="openCancelModal(<?= $p['id'] ?>)">
                                            Solicitar Cancelamento
                                        </button>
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

    <div class="modal-overlay" id="cancelModal">
        <div class="modal-box">
            <h3>Solicitar cancelamento</h3>
            <p>Informe o motivo para encaminhar a solicitação ao caixa.</p>
            <textarea id="motivoCancelamento" placeholder="Ex.: Cliente ausente no endereço informado."></textarea>
            <div class="modal-actions">
                <button class="secondary" type="button" onclick="closeCancelModal()">Cancelar</button>
                <button class="primary" type="button" id="confirmCancelBtn">Enviar Solicitação</button>
            </div>
        </div>
    </div>

    <!-- ═══════════════ TOAST ═══════════════ -->
    <div class="toast" id="toast"></div>

    <?php include_once __DIR__ . '/../DIR_HOME/Rodape.php'; ?>

    <!-- ═══════════════ JAVASCRIPT ═══════════════ -->
    <script>
        const employeeCsrfToken = <?= json_encode(payment_session_token(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    (function () {
        const toastEl = document.getElementById('toast');

        const ICONS = {
            success: '<svg viewBox="0 0 24 24" fill="none" stroke="rgb(40,100,160)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>',
            error:   '<svg viewBox="0 0 24 24" fill="none" stroke="rgb(242,171,59)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>'
        };

        let toastTimer = null;
        let pedidoCancelId = null;

        function showToast(message, type = 'success') {
            clearTimeout(toastTimer);
            toastEl.innerHTML = (ICONS[type] || ICONS.success) + '<span>' + message + '</span>';
            toastEl.style.borderLeftColor = type === 'success'
                ? 'rgb(40, 100, 160)'
                : 'rgb(242, 171, 59)';
            toastEl.classList.add('show');
            toastTimer = setTimeout(() => toastEl.classList.remove('show'), 3500);
        }

        window.openCancelModal = function (id) {
            pedidoCancelId = id;
            const modal = document.getElementById('cancelModal');
            modal.classList.add('show');
            const textarea = document.getElementById('motivoCancelamento');
            textarea.value = '';
            textarea.focus();
        };

        window.closeCancelModal = function () {
            pedidoCancelId = null;
            document.getElementById('cancelModal').classList.remove('show');
        };

        document.getElementById('confirmCancelBtn').addEventListener('click', async () => {
            if (!pedidoCancelId) return;
            const motivo = document.getElementById('motivoCancelamento').value.trim();
            if (!motivo) {
                showToast('Informe o motivo do cancelamento.', 'error');
                return;
            }

            const fd = new FormData();
            fd.append('pedido_id', pedidoCancelId);
            fd.append('acao', 'solicitar_cancelamento');
            fd.append('motivo', motivo);
            fd.append('csrf_token', employeeCsrfToken);

            try {
                const res = await fetch('update_status.php', { method: 'POST', body: fd });
                const data = await res.json();

                if (data.ok) {
                    closeCancelModal();
                    showToast('Solicitação enviada com sucesso!', 'success');
                    setTimeout(() => location.reload(), 1400);
                } else {
                    showToast('Erro: ' + (data.error || 'Não foi possível solicitar o cancelamento.'), 'error');
                }
            } catch (e) {
                showToast('Erro de conexão. Tente novamente.', 'error');
            }
        });

        window.confirmarEntrega = async function (id) {
            if (!confirm('Confirmar entrega do pedido #' + id + '?')) return;

            const btn = document.querySelector('[onclick="confirmarEntrega(' + id + ')"]');
            if (btn) {
                btn.disabled = true;
                btn.style.opacity = '0.6';
                btn.style.pointerEvents = 'none';
            }

            const fd = new FormData();
            fd.append('pedido_id', id);
            fd.append('acao', 'entregue');
            fd.append('csrf_token', employeeCsrfToken);

            try {
                const res = await fetch('update_status.php', { method: 'POST', body: fd });
                const data = await res.json();

                if (data.ok) {
                    showToast('Pedido #' + id + ' — entrega confirmada!', 'success');
                    setTimeout(() => location.reload(), 1400);
                } else {
                    showToast('Erro: ' + (data.error || 'Ação não realizada.'), 'error');
                    if (btn) {
                        btn.disabled = false;
                        btn.style.opacity = '1';
                        btn.style.pointerEvents = 'auto';
                    }
                }
            } catch (e) {
                showToast('Erro de conexão. Tente novamente.', 'error');
                if (btn) {
                    btn.disabled = false;
                    btn.style.opacity = '1';
                    btn.style.pointerEvents = 'auto';
                }
            }
        };
    })();
    </script>
</body>
</html>