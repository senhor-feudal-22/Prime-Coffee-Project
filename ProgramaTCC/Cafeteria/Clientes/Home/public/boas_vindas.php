<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#263b31">
    <title>Prime Coffee | Café feito para ficar</title>
    <link rel="stylesheet" href="autofill.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    :root {
        /* Nova Paleta de Cores (Index.php) */
        --cafe-profundo: rgb(74, 38, 12);
        --marrom-principal: rgb(143, 93, 32);
        --marrom-escuro: rgb(120, 74, 25);
        --caramelo: rgb(242, 171, 59);
        --caramelo-medio: rgb(216, 149, 52);
        --caramelo-glow: rgba(242, 171, 59, 0.25);
        --cream: #fdfaf6;
        --cream-dark: #e8e0d9;
        --fundo-mais-escuro: rgb(50, 25, 8);
        --card-bg: #ffffff;
        
        /* Variáveis do Rodapé */
        --marrom-borda-rodape: rgb(143, 93, 32);
        --texto-rodape: #c9bfb5;
        --fundo-rodape-bottom: rgba(0, 0, 0, 0.25);
        --texto-rodape-bottom: #8a7e75;
    }

    *, *::before, *::after { box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    
    body {
        min-height: 100vh;
        margin: 0;
        display: flex;
        flex-direction: column;
        background: var(--cream);
        color: var(--cafe-profundo);
        font-family: Arial, sans-serif;
    }
    
    .site-shell { min-height: 100vh; display: flex; flex-direction: column; }
    
    .cabecalho { position: relative; z-index: 2; }
    .cabecalho .navbar { background: var(--marrom-principal) !important; }
    .cabecalho .navbar-brand img { width: auto; object-fit: contain; }
    .cabecalho .nav-link { font-family: Arial, sans-serif; }

        .cabecalho {
            background: linear-gradient(135deg, var(--cafe-profundo) 0%, rgb(90, 50, 18) 100%);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.25);
            position: sticky;
            top: 0;
            z-index: 1000;
            width: 100%;
            animation: slideDown 0.57s ease forwards;
            box-shadow: 0 4px 0 0 rgb(143, 93, 32);
            background: rgba(33, 17, 7, .96) !important;
            border-bottom: 1px solid rgba(242, 171, 59, .42);
            box-shadow: 0 8px 26px #10080088 !important;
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
            gap: 20px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .menu-logo img {
            width: auto;
            height: 55px;
            object-fit: contain;
            filter: drop-shadow(0 2px 6px rgba(0, 0, 0, .3));
            transition: transform .3s ease;
        }

        .menu-logo img:hover { transform: scale(1.05); }

        .menu-botoes {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            flex-wrap: wrap;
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

        .nav-link--cadastro {
            background: #8f5d20;
            color: #fff;
        }

        .nav-link--cadastro:hover {
            background: var(--caramelo);
            color: var(--cafe-profundo);
        }

    /* --- SESSÃO HERO --- */
    .welcome-hero {
        position: relative;
        isolation: isolate;
        min-height: min(730px, 78vh);
        display: grid;
        align-items: center;
        overflow: hidden;
        color: var(--cream);
        /* Fundo atualizado para a cor café com a imagem */
        background: var(--cafe-profundo) url('https://images.unsplash.com/photo-1445116572660-236099ec97a0?auto=format&fit=crop&w=2200&q=85') center 54% / cover no-repeat;
    }
    .welcome-hero::before {
        position: absolute;
        z-index: -1;
        inset: 0;
        /* Gradiente atualizado de verde para tons de marrom escuro */
        background: linear-gradient(90deg, rgba(50, 25, 8, .88) 0%, rgba(50, 25, 8, .64) 48%, rgba(50, 25, 8, .12) 100%);
        content: '';
    }
    .hero-content {
        width: min(1120px, calc(100% - 48px));
        margin: 0 auto;
        padding: 88px 0 104px;
        animation: rise-in .75s ease-out both;
    }
    .eyebrow {
        margin: 0 0 20px;
        color: var(--caramelo);
        font: 700 12px/1.4 Arial, sans-serif;
        letter-spacing: 2px;
        text-transform: uppercase;
    }
    .hero-content h1 {
        max-width: 680px;
        margin: 0;
        font-size: clamp(46px, 7vw, 86px);
        font-weight: 400;
        line-height: 1.02;
    }
    .hero-content h1 em { color: var(--caramelo); font-weight: 400; }
    .hero-copy {
        max-width: 500px;
        margin: 24px 0 32px;
        color: rgba(253, 250, 246, .86);
        font: 17px/1.75 Arial, sans-serif;
    }
    .hero-cta {
        display: inline-flex;
        min-height: 58px;
        align-items: center;
        justify-content: center;
        gap: 18px;
        padding: 0 26px;
        border: 1px solid var(--marrom-escuro);
        border-radius: 20px;
        background: var(--marrom-escuro);
        color: #fff;
        font: 700 15px/1 Arial, sans-serif;
        text-decoration: none;
        transition: transform .2s ease, background-color .2s ease, box-shadow .2s ease;
    }
    .hero-cta:hover, .hero-cta:focus-visible {
        transform: translateY(-3px);
        background: var(--caramelo);
        box-shadow: 0 12px 30px rgba(0, 0, 0, .25);
        color: var(--cafe-profundo);
    }
    .hero-cta span { font-size: 20px; transition: transform .2s ease; }
    .hero-cta:hover span { transform: translateX(4px); }

    /* --- SESSÃO HOW IT WORKS --- */
    .how-it-works {
        padding: 76px 24px 88px;
        background: #E6D4B0; /* Fundo suave combinando com a página de termos */
    }
    .steps-inner { width: min(1120px, 100%); margin: 0 auto; }
    .steps-heading {
        display: flex;
        align-items: end;
        justify-content: space-between;
        gap: 24px;
        margin-bottom: 34px;
    }
    .steps-heading p {
        margin: 0 0 8px;
        color: var(--marrom-escuro);
        font: 700 11px/1.4 Arial, sans-serif;
        letter-spacing: 1.8px;
        text-transform: uppercase;
    }
    .steps-heading h2 { margin: 0; font-size: 38px; font-weight: 400; }
    .steps-heading .heading-note {
        max-width: 310px;
        margin: 0;
        color: #725f4d; /* Cor de texto mutada da sua paleta */
        font: 14px/1.65 Arial, sans-serif;
        letter-spacing: 0;
        text-transform: none;
    }
    .steps-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        border-top: 1px solid var(--cream-dark);
    }
    .step {
        min-height: 168px;
        padding: 25px 28px 10px 0;
    }
    .step + .step { padding-left: 28px; border-left: 1px solid var(--cream-dark); }
    .step-number { color: var(--marrom-escuro); font: 700 12px/1 Arial, sans-serif; }
    .step h3 { margin: 17px 0 8px; font-size: 25px; font-weight: 400; }
    .step p { max-width: 280px; margin: 0; color: #725f4d; font: 14px/1.65 Arial, sans-serif; }

    @keyframes rise-in {
        from { opacity: 0; transform: translateY(16px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* --- RODAPÉ CSS (Consolidado) --- */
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
        color: var(--texto-rodape);
    }

    .rodape-link { display: flex; flex-direction: column; }

    .rodape-link-item {
        color: var(--texto-rodape);
        text-decoration: none;
        font-size: 20px;    
        margin-bottom: 14px;
        transition: all 0.3s cubic-bezier(0.22,1,0.36,1);
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .rodape-link-item::before {
        content: '\2192';
        font-size: 17px;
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
        background-color: var(--fundo-rodape-bottom);
        text-align: center;
        padding: 16px 20px;
        font-family: Arial, sans-serif;
        font-size: 17px;
        color: var(--texto-rodape-bottom);
        letter-spacing: 0.3px;
    }

    /* --- RESPONSIVIDADE GERAL --- */
    @media (max-width: 700px) {
        .welcome-hero { min-height: 620px; background-position: 58% center; }
        .welcome-hero::before { background: linear-gradient(90deg, rgba(50, 25, 8, .88), rgba(50, 25, 8, .48)); }
        .hero-content { width: min(100% - 40px, 540px); padding: 72px 0; }
        .hero-content h1 { font-size: 54px; }
        .hero-copy { font-size: 15px; }
        .how-it-works { padding: 58px 22px 64px; }
        .steps-heading { align-items: start; flex-direction: column; gap: 12px; }
        .steps-heading h2 { font-size: 33px; }
        .steps-grid { grid-template-columns: 1fr; border-top: none; }
        .step, .step + .step { min-height: auto; padding: 22px 0; border-left: 0; border-bottom: 1px solid var(--cream-dark); }
        .step h3 { margin-top: 10px; }
    }

    @media (max-width: 600px) {
        .rodape-container {
            grid-template-columns: 1fr;
            gap: 24px;
            padding: 32px 20px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after { scroll-behavior: auto !important; animation-duration: .01ms !important; transition-duration: .01ms !important; }
    }
</style>

</head>
<body>
<div class="site-shell">
    <div class="page-shell">
    <?php include_once __DIR__ . '/../Cabecalho&UL/UL.php'; ?>

    <main>
        <section class="welcome-hero" aria-labelledby="hero-title">
            <div class="hero-content">
                <p class="eyebrow">Prime Coffee · Cafés especiais</p>
                <h1 id="hero-title">O melhor café,<br>feito para <em>ficar.</em></h1>
                <p class="hero-copy">Um bom café muda o ritmo do dia. Escolha seus favoritos, faça seu pedido e aproveite cada pausa com a gente.</p>
                <a class="hero-cta" href="index.php">Acessar Cafeteria <span aria-hidden="true">→</span></a>
            </div>
        </section>

        <section class="how-it-works" aria-labelledby="steps-title">
            <div class="steps-inner">
                <div class="steps-heading">
                    <div>
                        <p>Do seu jeito, sem complicação</p>
                        <h2 id="steps-title">Sua pausa em três passos</h2>
                    </div>
                    <p class="heading-note">Do primeiro olhar ao primeiro gole, cuidamos de cada detalhe.</p>
                </div>
                <div class="steps-grid">
                    <article class="step">
                        <span class="step-number">01</span>
                        <h3>Escolha</h3>
                        <p>Explore o catálogo e encontre seu próximo café favorito.</p>
                    </article>
                    <article class="step">
                        <span class="step-number">02</span>
                        <h3>Peça</h3>
                        <p>Monte seu pedido com praticidade direto pelo sistema.</p>
                    </article>
                    <article class="step">
                        <span class="step-number">03</span>
                        <h3>Aproveite</h3>
                        <p>Retire seu pedido e aproveite uma pausa feita para você.</p>
                    </article>
                </div>
            </div>
        </section>
    </main>
    </div>

    <?php include_once __DIR__ . '/../Cabecalho&UL/Rodape.php'; ?>
</div>
</body>
</html>