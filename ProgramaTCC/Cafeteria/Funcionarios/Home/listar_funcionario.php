<?php
session_start();
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header("Location: HomeFuncionario.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prime Coffee — Lista de Funcionários</title>
    
<style>
        /* ═══════════════════════════════════════════
           VARIÁVEIS
           ═══════════════════════════════════════════ */
        :root {
            --cafe-profundo: rgb(74, 38, 12);
            --marrom-principal: rgb(143, 93, 32);
            --caramelo: rgb(242, 171, 59);
            --caramelo-glow: rgba(242, 171, 59, 0.25);
            --fundo: #836135;
            --cream-dark: #e8e0d9;
            --text-muted: #49260c;
            --fundo-escuro: rgb(50, 25, 8);
            --card-bg: #ffffff;
            --borda-fina: #f0ebe5;
            --erro: rgb(180, 50, 50);
            --erro-glow: rgba(180, 50, 50, 0.15);
            --sucesso: rgb(56, 120, 60);
            --sucesso-light: rgb(72, 150, 76);
            --sucesso-glow: rgba(56, 120, 60, 0.15);
            --status-pendente: rgb(200, 140, 30);
            --status-pendente-bg: rgba(200, 140, 30, 0.1);
            --status-aprovado: rgb(56, 120, 60);
            --status-aprovado-bg: rgba(56, 120, 60, 0.08);
            --status-inativo: rgb(160, 60, 60);
            --status-inativo-bg: rgba(160, 60, 60, 0.08);
        }

        /* ═══════════════════════════════════════════
           RESET
           ═══════════════════════════════════════════ */
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }

        body {
            font-family: Arial, sans-serif;
            background-color: var(--fundo);
            color: var(--cafe-profundo);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            opacity: 0.035;
            pointer-events: none;
            z-index: 9999;
        }

        /* ═══════════════════════════════════════════
           ANIMAÇÕES
           ═══════════════════════════════════════════ */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(28px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideDown {
            from { transform: translateY(-100%); opacity: 0; }
            to   { transform: translateY(0); opacity: 1; }
        }

        @keyframes pulse {
            0%, 100% { box-shadow: 0 4px 15px rgba(143, 93, 32, 0.2); }
            50%      { box-shadow: 0 4px 25px rgba(143, 93, 32, 0.35); }
        }

        @keyframes cardSlide {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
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

        .menu-navegacao img:hover { transform: scale(1.08) rotate(-1deg); }

        .menu-botoes { display: flex; align-items: center; gap: 8px; }

        .nav-link {
            color: var(--cream) !important;
            text-decoration: none;
            font-weight: 600;
            font-size: 20px;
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
        }

        .lista-container {
            max-width: 1300px;
            margin: 0 auto;
            padding: 100px 24px 0;
            position: relative;
            z-index: 1;
            animation: fadeUp 0.6s ease forwards;
        }

        .lista-container::before {
            content: '';
            position: absolute;
            top: -80px;
            right: -6%;
            width: 400px;
            height: 400px;
            background: radial-gradient(ellipse, rgba(143, 93, 32, 0.04) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
        }

        /* ═══════════════════════════════════════════
           PAGE HEADER
           ═══════════════════════════════════════════ */
        .page-header {
            display: flex;
            align-items: flex-start;
            gap: 18px;
            margin-bottom: 28px;
            position: relative;
            z-index: 1;
        }

        .page-header-icon {
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, var(--marrom-principal) 0%, var(--caramelo) 100%);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 20px rgba(143, 93, 32, 0.25);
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
            color: #fff;
            line-height: 1.15;
        }

        .page-header-text p {
            font-size: 15px;
            color: #fff;
            margin-top: 4px;
            line-height: 1.5;
        }

        /* ═══════════════════════════════════════════
           STATS
           ═══════════════════════════════════════════ */
        .stats-row {
            display: flex;
            gap: 16px;
            margin-bottom: 28px;
            animation: fadeUp 0.6s ease 0.1s both;
            position: relative;
            z-index: 1;
        }

        .stat-card {
            flex: 1;
            background: var(--card-bg);
            border-radius: 14px;
            padding: 22px 24px;
            box-shadow: 0 1px 3px rgba(74, 38, 12, 0.04), 0 6px 20px rgba(74, 38, 12, 0.05);
            display: flex;
            align-items: center;
            gap: 16px;
            border-top: 3px solid var(--marrom-principal);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 8px rgba(74, 38, 12, 0.06), 0 12px 30px rgba(74, 38, 12, 0.08);
        }

        .stat-card--caramelo { border-top-color: var(--caramelo); }
        .stat-card--verde { border-top-color: var(--sucesso); }
        .stat-card--pendente { border-top-color: var(--status-pendente); }

        .stat-card__icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .stat-card__icon--marrom { background: rgba(143, 93, 32, 0.1); }
        .stat-card__icon--caramelo { background: rgba(242, 171, 59, 0.12); }
        .stat-card__icon--verde { background: var(--sucesso-glow); }
        .stat-card__icon--pendente { background: var(--status-pendente-bg); }

        .stat-card__icon svg {
            width: 22px;
            height: 22px;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .stat-card__icon--marrom svg { stroke: var(--marrom-principal); }
        .stat-card__icon--caramelo svg { stroke: var(--caramelo); }
        .stat-card__icon--verde svg { stroke: var(--sucesso); }
        .stat-card__icon--pendente svg { stroke: var(--status-pendente); }

        .stat-card__info { display: flex; flex-direction: column; gap: 2px; }

        .stat-card__value {
            font-size: 28px;
            color: var(--cafe-profundo);
            line-height: 1;
        }

        .stat-card__label {
            font-size: 15px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1.2px;
        }

        /* ═══════════════════════════════════════════
           CARD DA LISTA
           ═══════════════════════════════════════════ */
        .func-card {
            background: var(--card-bg);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(74, 38, 12, 0.04), 0 8px 30px rgba(74, 38, 12, 0.06);
            border-top: 5px solid var(--marrom-principal);
            animation: fadeUp 0.6s ease 0.2s both;
            position: relative;
            z-index: 1;
        }

        .func-card__header {
            padding: 24px 28px 18px;
            border-bottom: 2px solid var(--cream-dark);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .func-card__header-left { display: flex; align-items: center; gap: 14px; }

        .func-card__icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: rgba(143, 93, 32, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .func-card__icon svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: var(--marrom-principal);
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .func-card__title {
            font-size: 15px;
            font-weight: 400;
            color: var(--cafe-profundo);
        }

        .header-badge {
            font-size: 15px;
            color: #fff;
            background: var(--marrom-principal);
            padding: 5px 16px;
            border-radius: 20px;
            font-weight: 500;
            letter-spacing: 0.3px;
        }

        /* ═══════════════════════════════════════════
           FUNCIONÁRIO — CARD LAYOUT (padrão)
           Sem scroll horizontal, cada funcionário
           vira um card com todas as infos visíveis.
           ═══════════════════════════════════════════ */
        .func-lista {
            padding: 8px;
        }

        .func-item {
            display: grid;
            grid-template-columns: auto 1fr auto;
            gap: 0 20px;
            align-items: center;
            padding: 20px 24px;
            margin: 4px 0;
            border-radius: 12px;
            transition: background 0.2s ease;
            animation: cardSlide 0.4s ease both;
        }

        .func-item:nth-child(1)  { animation-delay: 0.03s; }
        .func-item:nth-child(2)  { animation-delay: 0.06s; }
        .func-item:nth-child(3)  { animation-delay: 0.09s; }
        .func-item:nth-child(4)  { animation-delay: 0.12s; }
        .func-item:nth-child(5)  { animation-delay: 0.15s; }
        .func-item:nth-child(6)  { animation-delay: 0.18s; }
        .func-item:nth-child(7)  { animation-delay: 0.21s; }
        .func-item:nth-child(8)  { animation-delay: 0.24s; }
        .func-item:nth-child(9)  { animation-delay: 0.27s; }
        .func-item:nth-child(10) { animation-delay: 0.30s; }

        .func-item:hover {
            background: rgba(242, 171, 59, 0.04);
        }

        /* Coluna 1 — ID + Status */
        .func-item__col-id {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            min-width: 60px;
        }

        .cell-id {
            font-size: 15px;
            font-weight: 500;
            color: var(--marrom-principal);
            background: rgba(143, 93, 32, 0.06);
            padding: 4px 12px;
            border-radius: 8px;
            display: inline-block;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 20px;
            font-weight: 500;
            padding: 4px 10px;
            border-radius: 20px;
            letter-spacing: 0.3px;
            text-transform: capitalize;
            white-space: nowrap;
        }

        .status-badge::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .status-badge--aprovado { color: var(--status-aprovado); background: var(--status-aprovado-bg); }
        .status-badge--aprovado::before { background: var(--status-aprovado); box-shadow: 0 0 6px rgba(56, 120, 60, 0.4); }
        .status-badge--pendente { color: var(--status-pendente); background: var(--status-pendente-bg); }
        .status-badge--pendente::before { background: var(--status-pendente); box-shadow: 0 0 6px rgba(200, 140, 30, 0.4); }
        .status-badge--inativo { color: var(--status-inativo); background: var(--status-inativo-bg); }
        .status-badge--inativo::before { background: var(--status-inativo); }

        /* Coluna 2 — Info principal */
        .func-item__col-info {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 0;
        }

        .func-item__nome {
            font-weight: 700;
            font-size: 20px;
            color: var(--cafe-profundo);
            line-height: 1.2;
        }

        .func-item__meta {
            display: flex;
            flex-wrap: wrap;
            gap: 6px 16px;
        }

        .func-item__meta-item {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 20px;
            color: var(--text-muted);
            white-space: nowrap;
        }

        .func-item__meta-item svg {
            width: 14px;
            height: 14px;
            flex-shrink: 0;
            fill: none;
            stroke: var(--marrom-principal);
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
            opacity: 0.6;
        }

        .func-item__meta-item--cargo {
            font-size: 15px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--marrom-principal);
            background: rgba(143, 93, 32, 0.06);
            padding: 2px 10px;
            border-radius: 6px;
        }

        .func-item__hec {
            font-size: 19px;
            color: var(--text-muted);
            line-height: 1.5;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-top: 2px;
            opacity: 0.7;
        }

        /* Coluna 3 — Ações */
        .func-item__col-acoes {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* ═══════════════════════════════════════════
           BOTÕES DE AÇÃO
           ═══════════════════════════════════════════ */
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

        /* Tooltip */
        .btn-acao[data-tooltip]::after {
            content: attr(data-tooltip);
            position: absolute;
            bottom: calc(100% + 8px);
            left: 50%;
            transform: translateX(-50%) translateY(4px);
            background: var(--cafe-profundo);
            color: var(--cream);
            font-size: 20px;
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

        .btn-acao--editar {
            background: linear-gradient(135deg, var(--caramelo) 0%, rgb(255, 190, 80) 100%);
            color: var(--cafe-profundo);
        }

        .btn-acao--editar:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 14px var(--caramelo-glow);
        }

        .btn-acao--excluir {
            background: linear-gradient(135deg, var(--erro) 0%, rgb(200, 70, 70) 100%);
        }

        .btn-acao--excluir:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 14px var(--erro-glow);
        }

        .btn-acao--aprovar {
            background: linear-gradient(135deg, var(--sucesso) 0%, var(--sucesso-light) 100%);
        }

        .btn-acao--aprovar:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 14px var(--sucesso-glow);
        }

        .btn-acao--disabled {
            background: rgba(140, 140, 140, 0.15);
            color: rgba(140, 140, 140, 0.5);
            cursor: not-allowed;
            pointer-events: none;
        }

        .btn-acao--disabled::before { display: none; }
        .btn-acao--disabled[data-tooltip]::after { display: none; }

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
            background: linear-gradient(135deg, rgba(143, 93, 32, 0.08), rgba(143, 93, 32, 0.03));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .empty-state__icon svg {
            width: 36px;
            height: 36px;
            fill: none;
            stroke: var(--marrom-principal);
            stroke-width: 1.5;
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
            font-size: 20px;
            max-width: 380px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* ═══════════════════════════════════════════
           RODAPÉ
           ═══════════════════════════════════════════ */
        .rodape {
            background: linear-gradient(180deg, var(--cafe-profundo) 0%);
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
            transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .rodape-link-item::before {
            content: '\2192';
            font-size: 20px;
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
            font-size: 15px;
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
            .nav-link, .menu-btn { font-size: 20px; padding: 7px 12px; }

            .lista-container { padding: 32px 16px 0; }
            .page-header-text h1 { font-size: 26px;}

            .func-card__header { padding: 18px 20px 14px; }

            .func-item {
                grid-template-columns: 1fr;
                gap: 12px;
                padding: 18px 16px;
            }

            .func-item__col-id {
                flex-direction: row;
                justify-content: space-between;
                width: 100%;
            }

            .func-item__col-acoes {
                justify-content: flex-end;
                padding-top: 8px;
                border-top: 1px solid var(--borda-fina);
            }

            .rodape-container { gap: 30px; padding: 40px 20px 30px; }
        }
</style>
<link rel="stylesheet" href="/DIR_HOME/rodape.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/DIR_HOME/rodape.css') ?>">
    <link rel="stylesheet" href="/ProgramaTCC/css/page_animation.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/page_animation.css') ?>">
    <link rel="stylesheet" href="/ProgramaTCC/css/employee_product_links.css">
</head>
<body>

    <?php include_once __DIR__ . '/../DIR_HOME/UL_GRAFICO.php'; ?>

    <!-- CONTEÚDO -->
    <main class="pagina" style="background: rgb(74, 38, 12);">
        <div class="lista-container">

            <?php
            require_once __DIR__ . '/../../../sql/conecta.php';
            $sql = "SELECT * FROM FUNCIONARIOS";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll();

            $total = count($result);
            $aprovados = 0;
            $pendentes = 0;
            foreach ($result as $r) {
                if (($r['STATUS'] ?? '') === 'pendente') $pendentes++;
                else $aprovados++;
            }
            ?>

            <!-- Page header -->
            <div class="page-header">
                <div class="page-header-icon">
                    <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
                </div>
                <div class="page-header-text">
                    <h1>Lista de Funcionários</h1>
                    <p>Gerencie todos os membros da equipe Prime Coffee.</p>
                </div>
            </div>

            <!-- Stats -->
            <div class="stats-row">
                <div class="stat-card stat-card--caramelo">
                    <div class="stat-card__icon stat-card__icon--caramelo">
                        <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                    </div>
                    <div class="stat-card__info">
                        <span class="stat-card__value"><?= $total ?></span>
                        <span class="stat-card__label">Total</span>
                    </div>
                </div>
                <div class="stat-card stat-card--verde">
                    <div class="stat-card__icon stat-card__icon--verde">
                        <svg viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"/></svg>
                    </div>
                    <div class="stat-card__info">
                        <span class="stat-card__value"><?= $aprovados ?></span>
                        <span class="stat-card__label">Aprovados</span>
                    </div>
                </div>
                <div class="stat-card stat-card--pendente">
                    <div class="stat-card__icon stat-card__icon--pendente">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    </div>
                    <div class="stat-card__info">
                        <span class="stat-card__value"><?= $pendentes ?></span>
                        <span class="stat-card__label">Pendentes</span>
                    </div>
                </div>
            </div>

            <!-- Card da lista -->
            <div class="func-card">
                <div class="func-card__header">
                    <div class="func-card__header-left">
                        <div class="func-card__icon">
                            <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><path d="M10 9H8"/></svg>
                        </div>
                        <h2 class="func-card__title">Equipe</h2>
                    </div>
                    <?php if ($total > 0): ?>
                        <span class="header-badge"><?= $total ?> <?= $total === 1 ? 'funcionário' : 'funcionários' ?></span>
                    <?php endif; ?>
                </div>

                <?php if (empty($result)): ?>
                    <div class="empty-state">
                        <div class="empty-state__icon">
                            <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
                        </div>
                        <h3>Nenhum funcionário cadastrado</h3>
                        <p>Comece cadastrando o primeiro membro da equipe.</p>
                    </div>
                <?php else: ?>
                    <div class="func-lista">
                        <?php foreach ($result as $linha): ?>
                        <?php
                            $status = $linha['STATUS'] ?? 'aprovado';
                            $badgeClass = 'status-badge--aprovado';
                            if ($status === 'pendente') $badgeClass = 'status-badge--pendente';
                            elseif ($status === 'inativo') $badgeClass = 'status-badge--inativo';
                        ?>
                        <div class="func-item">
                            <!-- Coluna 1: ID + Status -->
                            <div class="func-item__col-id">
                                <span class="cell-id">#<?= $linha['ID_FUNCIONARIO'] ?></span>
                                <span class="status-badge <?= $badgeClass ?>"><?= htmlspecialchars($status) ?></span>
                            </div>

                            <!-- Coluna 2: Informações -->
                            <div class="func-item__col-info">
                                <span class="func-item__nome"><?= htmlspecialchars($linha['NOME_FUNCIONARIO']) ?></span>
                                <div class="func-item__meta">
                                    <span class="func-item__meta-item func-item__meta-item--cargo"><?= htmlspecialchars($linha['CARGO']) ?></span>
                                    <span class="func-item__meta-item">
                                        <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6A19.79 19.79 0 012.12 4.18 2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                                        <?= htmlspecialchars($linha['TELEFONE_FUNCIONARIO']) ?>
                                    </span>
                                    <span class="func-item__meta-item">
                                        <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><path d="M22 6l-10 7L2 6"/></svg>
                                        <?= htmlspecialchars($linha['EMAIL_FUNCIONARIO']) ?>
                                    </span>
                                    <span class="func-item__meta-item">
                                        <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                        <?= htmlspecialchars($linha['data_registro']) ?>
                                    </span>
                                </div>
                                <?php if (!empty($linha['HEC'])): ?>
                                    <span class="func-item__hec"><?= htmlspecialchars($linha['HEC']) ?></span>
                                <?php endif; ?>
                            </div>

                            <!-- Coluna 3: Ações -->
                            <div class="func-item__col-acoes">
                                <a href="editarFuncionario.php?ID_FUNCIONARIO=<?= $linha['ID_FUNCIONARIO'] ?>"
                                   class="btn-acao btn-acao--editar" data-tooltip="Editar">
                                    <svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                </a>

                                <a href="excluirFuncionario.php?id_funcionario=<?= $linha['ID_FUNCIONARIO'] ?>"
                                   onclick="return confirm('Excluir este funcionário?')"
                                   class="btn-acao btn-acao--excluir" data-tooltip="Excluir">
                                    <svg viewBox="0 0 24 24"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                                </a>

                                <?php if (in_array($_SESSION['cargo'] ?? '', ['gerente']) && $status === 'pendente'): ?>
                                    <a href="aprovarFuncionario.php?id_funcionario=<?= $linha['ID_FUNCIONARIO'] ?>"
                                       onclick="return confirm('Aprovar este funcionário?')"
                                       class="btn-acao btn-acao--aprovar" data-tooltip="Aprovar">
                                        <svg viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"/></svg>
                                    </a>
                                <?php else: ?>
                                    <span class="btn-acao btn-acao--disabled" data-tooltip="Aprovar">
                                        <svg viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"/></svg>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </main>

    <?php include_once __DIR__ . '/../DIR_HOME/Rodape.php'; ?>

</body>
</html>