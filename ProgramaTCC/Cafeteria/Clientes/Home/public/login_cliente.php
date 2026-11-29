<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prime Coffee — Entrar</title>
    <link rel="stylesheet" href="autofill.css">
    <style>
        :root {
            --cafe-profundo: rgb(74, 38, 12);
            --marrom-principal: rgb(143, 93, 32);
            --caramelo: rgb(242, 171, 59);
            --caramelo-glow: rgba(242, 171, 59, 0.25);
            --cream: #fdfaf6;
            --cream-dark: #e8e0d9;
            --text-muted: #8a7e75;
            --fundo-mais-escuro: rgb(50, 25, 8);
            --card-bg: #ffffff;
            --grain-opacity: 0.0;
            --checkout-night: #211107;
            --checkout-cream: #fdfaf6;
        }

        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, sans-serif;
            background: radial-gradient(ellipse at 50% -20%, #5b3518 0, var(--checkout-night) 55%) !important;
            color: var(--checkout-cream);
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
            transition: transform 0.4s cubic-bezier(0.22, 1, 0.36, 1);
            filter: drop-shadow(0 2px 6px rgba(0,0,0,0.3));
        }

        .menu-navegacao img:hover {
            transform: scale(1.08) rotate(-1deg);
        }

        .menu-botoes {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-link {
            color: var(--cream) !important;
            text-decoration: none;
            font-family: Arial, sans-serif;
            font-weight: 600;
            font-size: 14px;
            padding: 9px 18px;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link:hover {
            background-color: var(--marrom-principal);
            color: #ffffff !important;
            transform: translateY(-1px);
        }

        .nav-link--cadastro {
            background: var(--marrom-principal);
            color: #fff !important;
            box-shadow: 0 2px 10px rgba(143, 93, 32, 0.3);
        }

        .nav-link--cadastro:hover {
            background: var(--caramelo);
            color: #fff !important;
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
           MAIN — LOGIN PAGE
           ========================================= */
        .pagina {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 20px;
            position: relative;
            z-index: 1;
        }

        /* Decorative coffee beans SVG behind the card */

        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); }
            50%      { transform: translateY(-20px) scale(1.05); }
        }

        .login-cliente-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            animation: fadeUp 0.7s ease forwards;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .login-cliente-card {
            width: 100%;
            max-width: 440px;
            background: var(--card-bg);
            border-radius: 16px;
            padding: 48px 40px 40px;
            box-shadow:
                0 1px 3px rgba(74, 38, 12, 0.04),
                0 8px 30px rgba(74, 38, 12, 0.08),
                0 30px 60px rgba(74, 38, 12, 0.06);
            border-top: 5px solid var(--marrom-principal);
            text-align: center;
            position: relative;
            overflow: hidden;
            transition: transform 0.4s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.4s ease;

            background: linear-gradient(145deg, #392211, #261408) !important;
            color: var(--checkout-cream);
            border: 1px solid rgba(242, 171, 59, .28);
            border-top: 4px solid var(--checkout-amber);
            box-shadow: 0 18px 48px #10080077 !important;
            border-top: 4px solid rgb(242, 171, 59);   
        }

        .login-cliente-card:hover {
            transform: translateY(-4px);
            box-shadow:
                0 1px 3px rgba(74, 38, 12, 0.04),
                0 12px 40px rgba(74, 38, 12, 0.1),
                0 40px 80px rgba(74, 38, 12, 0.08);
        }

        /* Subtle decorative accent circle inside card */
        .login-cliente-card::before {
            content: '';
            position: absolute;
            top: -60px;
            right: -60px;
            width: 160px;
            height: 160px;
            background: radial-gradient(circle, rgba(242, 171, 59, 0.06) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        /* Coffee bean icon area */
        .login-cliente-card .icon-coffee {
            width: 56px;
            height: 56px;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, var(--marrom-principal), var(--caramelo));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px var(--caramelo-glow);
            animation: fadeUp 0.7s ease 0.15s both;
        }

        .icon-coffee svg {
            width: 28px;
            height: 28px;
            fill: white;
        }

        .login-cliente-card h2 {
            font-family: Arial, sans-serif;
            font-size: 28px;
            font-weight: 400;
            margin-bottom: 6px;
            animation: fadeUp 0.7s ease 0.2s both;
        }

        .login-cliente-card p.subtitulo {
            color: var(--text-muted);
            font-size: 14px;
            margin-bottom: 32px;
            line-height: 1.5;
            animation: fadeUp 0.7s ease 0.3s both;
        }

        /* ── Form ── */
        .login-cliente-form {
            text-align: left;
            animation: fadeUp 0.7s ease 0.35s both;
        }

        .login-cliente-form div {
            margin-bottom: 20px;
        }

        .login-cliente-form label {
            display: block;
            color: var(--marrom-principal);
            font-family: Arial, sans-serif;
            font-weight: 500;
            font-size: 12px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .login-cliente-form input {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid var(--cream-dark);
            border-radius: 10px;
            background: #1d1008 !important;
            border-color: #70451f !important;
            color: #fffaf3 !important;
            color: var(--cafe-profundo);
            font-family: Arial, sans-serif;
            font-size: 15px;
            transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
            resize: vertical;
        }

        
        .cadastro-form textarea {
            min-height: 90px;
            line-height: 1.6;
        }

        .cadastro-form input::placeholder,
        .cadastro-form textarea::placeholder {
           color: #a89078 !important;
        }

        .cadastro-form input:focus,
        .cadastro-form textarea:focus {
            outline: none;
            border-color: var(--caramelo);
            box-shadow: 0 0 0 4px var(--caramelo-glow);
            background-color: #ffffff;
        }
        .checkout-form input,
        .checkout-form textarea,
        .checkout-form select {
            background: #1d1008 !important;
            border-color: #70451f !important;
            color: #fffaf3 !important;
        }        

        .login-cliente-form input::placeholder {
            color: #c5bdb5;
            font-style: italic;
        }

        .login-cliente-form input:focus {
            outline: none;
            border-color: var(--caramelo);
            box-shadow: 0 0 0 4px var(--caramelo-glow);
            background-color: #ffffff;
        }

        .login-cliente-form input:hover:not(:focus) {
            border-color: #d5cdc5;
        }

        .error-box {
            background-color: rgba(255, 226, 226, 0.95);
            color: #8a1f1f;
            border: 1px solid #d19696;
            padding: 14px 16px;
            border-radius: 12px;
            margin-bottom: 22px;
            text-align: left;
            font-size: 14px;
            line-height: 1.4;
        }

        /* ── Submit Button ── */
        .login-cliente-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, var(--marrom-principal) 0%, rgb(160, 108, 40) 100%);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-family: Arial, sans-serif;
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 0.3px;
            cursor: pointer;
            transition: all 0.35s cubic-bezier(0.22, 1, 0.36, 1);
            margin-top: 8px;
            position: relative;
            overflow: hidden;
        }

        .login-cliente-btn::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, transparent 0%, rgba(255,255,255,0.1) 100%);
            opacity: 0;
            transition: opacity 0.35s ease;
        }

        .login-cliente-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(143, 93, 32, 0.35);
            background: linear-gradient(135deg, rgb(160, 108, 40) 0%, var(--caramelo) 100%);
        }

        .login-cliente-btn:hover::before {
            opacity: 1;
        }

        .login-cliente-btn:active {
            transform: translateY(0);
            box-shadow: 0 4px 12px rgba(143, 93, 32, 0.25);
        }

        /* ── Links below form ── */
        .login-cliente-links {
            margin-top: 28px;
            font-size: 14px;
            color: var(--text-muted);
            animation: fadeUp 0.7s ease 0.45s both;
        }

        .login-cliente-links a {
            color: var(--marrom-principal);
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s ease;
            position: relative;
        }

        .login-cliente-links a::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -2px;
            width: 0;
            height: 1.5px;
            background: var(--caramelo);
            transition: width 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .login-cliente-links a:hover {
            color: var(--caramelo);
        }

        .login-cliente-links a:hover::after {
            width: 100%;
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
            margin-bottom: 19px;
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

        .rodape-link {
            display: flex;
            flex-direction: column;
        }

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
            content: '→';
            font-size: 25px;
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
            font-family: Arial, sans-serif;
            font-size: 15px;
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

            .menu-navegacao img {
                height: 45px;
            }

            .menu-botoes {
                gap: 4px;
            }

            .nav-link,
            .menu-btn {
                font-size: 20px;
                padding: 7px 12px;
            }

            .pagina {
                padding: 40px 16px;
            }

            .login-cliente-card {
                padding: 36px 24px 32px;
                border-radius: 14px;
            }

            .login-cliente-card h2 {
                font-size: 24px;
            }

            .rodape-container {
                gap: 30px;
                padding: 40px 20px 30px;
            }
        }

        @media (max-width: 480px) {
            .menu-botoes {
                flex-wrap: wrap;
                justify-content: center;
            }

            .login-cliente-card {
                padding: 30px 20px 28px;
            }

            .login-cliente-card h2 {
                font-size: 22px;
            }

            .login-cliente-form input {
                padding: 12px 14px;
                font-size: 14px;
            }

            .login-cliente-btn {
                padding: 13px;
                font-size: 15px;
            }
        }
         #login-erro {
            margin-top: 12px;
            text-align: center;
            
        }
    </style>
    <link rel="stylesheet" href="/ProgramaTCC/css/page_animation.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/page_animation.css') ?>">
</head>
<body>
<?php
    $error = $_GET['error'] ?? '';
    $errorMessage = '';
    if ($error === 'missing') {
        $errorMessage = 'Preencha todos os campos.';
    } elseif ($error === 'invalid') {
        $errorMessage = 'E-mail ou senha inválidos.';
    } elseif ($error === 'unknown') {
        $errorMessage = 'Ocorreu um erro, tente novamente.';
    } else {
        $errorMessage = '';
    }
?>

    <?php include_once __DIR__ . '/../Cabecalho&UL/UL.php'; ?>

    <!-- =========================================
         CONTEÚDO — LOGIN
         ========================================= -->
    <main class="pagina">
        <div class="login-cliente-wrapper">
            <div class="login-cliente-card">

                <!-- Ícone de café -->
                <div class="icon-coffee">
                    <svg viewBox="0 0 24 24"><path d="M2 21h14v-2H2v2zm16-8c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2H4v14c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2v-2h4v-4h-4V13h6z"/></svg>
                </div>


                <h2>Bem-vindo de volta!</h2>
                <p class="subtitulo">Acesse sua conta para fazer novos pedidos.</p>

                <form action="../../Processos/process_login_cliente.php" method="POST" class="login-cliente-form">
                    <div>
                        <label for="gmail">E-mail</label>
                        <input type="gmail" name="gmail" id="gmail" placeholder="seu@gmail.com" required>
                    </div>

                    <div>
                        <label for="senha">Senha</label>
                        <input type="password" name="senha" id="senha" placeholder="••••••••" required>
                    </div>

                    <button class="login-cliente-btn" type="submit">Entrar na minha conta</button>
                </form>
                <div class="login-erro" id="login-erro">
                <?php if ($errorMessage): ?>
                    <div class="error-box"><?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
                </div>

                <div class="login-cliente-links">
                    Ainda não tem uma conta? <a href="cadastro_cliente.php">Cadastre-se aqui</a>
                </div>

            </div>
        </div>
    </main>

    <?php include_once __DIR__ . '/../Cabecalho&UL/Rodape.php'; ?>

</body>
</html>