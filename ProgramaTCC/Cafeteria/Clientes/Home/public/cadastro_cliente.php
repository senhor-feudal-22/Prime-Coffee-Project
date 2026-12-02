<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$erroCadastro = ($_GET['erro'] ?? '') === 'termos';
$errosCadastro = $_SESSION['cadastro_erros'] ?? [];
$dadosCadastro = $_SESSION['cadastro_old'] ?? [];
unset($_SESSION['cadastro_erros'], $_SESSION['cadastro_old']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prime Coffee — Cadastro</title>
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

        html { scroll-behavior: smooth; }

        body {
            font-family: Arial, sans-serif;
            background: #321b0d;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            position: relative;
            background: radial-gradient(ellipse at 50% -20%, #5b3518 0, var(--checkout-night) 55%) !important;
            color: var(--checkout-cream);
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
            color: var(--cream);
            font-size: 14px;
            font-weight: 700;
            border-radius: 8px;
            text-decoration: none;
            transition: background-color .2s ease, color .2s ease, transform .2s ease;
        }

        .menu-btn:hover, .nav-link:hover {
            color: var(--caramelo);
            background: rgba(255, 255, 255, .08);
            transform: translateY(-1px);
        }

        /* =========================================
           MAIN — CADASTRO PAGE
           ========================================= */
        .pagina {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 50px 20px 60px;
            position: relative;
            z-index: 1;
            min-height: calc(100vh - 160px);
            background: rgb(74, 38, 12);
        }

        /* Decorative orb top-right */

        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); }
            50%      { transform: translateY(-18px) scale(1.04); }
        }

        /* ── Card wrapper ── */

        .pagina, .cadastro-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            background: transparent !important;
            color: var(--checkout-cream) !important;
            
        }
        .cadastro-wrapper {
            width: 100%;
            max-width: 560px;
            animation: fadeUp 0.7s ease forwards;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .cadastro-card {
            width: 100%;
            background: var(--card-bg);
            border-radius: 16px;
            padding: 44px 40px 40px;
            box-shadow:
                0 1px 3px rgba(74, 38, 12, 0.04),
                0 8px 30px rgba(74, 38, 12, 0.08),
                0 30px 60px rgba(74, 38, 12, 0.06);
            border-top: 5px solid var(--marrom-principal);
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

        .cadastro-card:hover {
            transform: translateY(-4px);
            box-shadow:
                0 1px 3px rgba(74, 38, 12, 0.04),
                0 12px 40px rgba(74, 38, 12, 0.1),
                0 40px 80px rgba(74, 38, 12, 0.08);
        }

        /* Decorative accent circle */
        .cadastro-card::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 140px;
            height: 140px;
            background: radial-gradient(circle, rgba(242, 171, 59, 0.06) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        /* ── Icon ── */
        .icon-user {
            width: 56px;
            height: 56px;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, var(--marrom-principal), var(--caramelo));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px var(--caramelo-glow);
            animation: fadeUp 0.7s ease 0.1s both;
        }

        .icon-user svg {
            width: 26px;
            height: 26px;
            fill: white;
        }

        /* ── Header text ── */
        .cadastro-card h2 {
            text-align: center;
            font-family: Arial, sans-serif;
            font-size: 28px;
            font-weight: 400;
            margin-bottom: 6px;
            animation: fadeUp 0.7s ease 0.15s both;
        }

        .cadastro-card .subtitulo {
            text-align: center;
            color: var(--text-muted);
            font-size: 14px;
            margin-bottom: 32px;
            line-height: 1.5;
            animation: fadeUp 0.7s ease 0.2s both;
        }

        .cadastro-erros {
            margin: 0 0 20px;
            padding: 12px 16px 12px 36px;
            border: 1px solid #e4aaa4;
            border-radius: 8px;
            background: #fbe9e7;
            color: #812c25;
            line-height: 1.5;
        }

        /* ── Form ── */
        .cadastro-form {
            animation: fadeUp 0.7s ease 0.25s both;
        }

        .cadastro-form .campo {
            margin-bottom: 20px;
        }

        .cadastro-form label {
            display: block;
            color: var(--marrom-principal);
            font-family: Arial, sans-serif;
            font-weight: 500;
            font-size: 12px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .cadastro-form input,
        .cadastro-form textarea {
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

        .cadastro-form input:hover:not(:focus),
        .cadastro-form textarea:hover:not(:focus) {
            border-color: #d5cdc5;
        }

        /* ── Row for side-by-side fields ── */
        .campo-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        /* ── Submit Button ── */
        .cadastro-btn {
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

        .cadastro-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(143, 93, 32, 0.35);
            background: linear-gradient(135deg, rgb(160, 108, 40) 0%, var(--caramelo) 100%);
        }

        .cadastro-btn:hover::before { opacity: 1; }

        .cadastro-btn:active {
            transform: translateY(0);
            box-shadow: 0 4px 12px rgba(143, 93, 32, 0.25);
        }

        /* ── Link below form ── */
        .cadastro-links {
            text-align: center;
            margin-top: 24px;
            font-size: 14px;
            color: var(--text-muted);
            animation: fadeUp 0.7s ease 0.35s both;
        }

        .cadastro-links a {
            color: var(--marrom-principal);
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s ease;
            position: relative;
        }

        .cadastro-links a::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -2px;
            width: 0;
            height: 1.5px;
            background: var(--caramelo);
            transition: width 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .cadastro-links a:hover { color: var(--caramelo); }
        .cadastro-links a:hover::after { width: 100%; }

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
           Termos de uso
           ========================================= */

           .cadastro-termos {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin: 14px 0 18px;
            text-align: left;
        }

        .cadastro-termos input[type="checkbox"] {
            flex: 0 0 auto;
            width: 18px;
            height: 18px;
            margin-top: 2px;
            accent-color: #c88a32; /* Tom dourado/caramelo alinhado ao botão */
            cursor: pointer;
        }

        .cadastro-termos label {
            font-size: 0.9rem;
            line-height: 1.45;
            color: #e5d8c5;
            cursor: pointer;
        }

        .cadastro-termos a {
            color: #e2a84b;
            font-weight: 600;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .cadastro-termos a:hover {
            color: #f3c26b;
        }

        .cadastro-termos input[type="checkbox"]:focus-visible,
        .cadastro-termos a:focus-visible {
            outline: 2px solid #f3c26b;
            outline-offset: 2px;
            border-radius: 3px;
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

            .pagina { padding: 40px 16px; }

            .cadastro-card {
                padding: 36px 24px 32px;
                border-radius: 14px;
            }

            .cadastro-card h2 { font-size: 24px; }

            .campo-row {
                grid-template-columns: 1fr;
                gap: 0;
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

            .cadastro-card {
                padding: 30px 20px 28px;
            }

            .cadastro-card h2 { font-size: 22px; }

            .cadastro-form input,
            .cadastro-form textarea {
                padding: 12px 14px;
                font-size: 14px;
            }

            .cadastro-btn {
                padding: 13px;
                font-size: 15px;
            }
        }
    </style>
    <link rel="stylesheet" href="/ProgramaTCC/css/page_animation.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/page_animation.css') ?>">
</head>
<body>

    <?php include_once __DIR__ . '/../Cabecalho&UL/UL.php'; ?>

       <!-- CONTEÚDO — CADASTRO -->
    <main class="pagina">
        <div class="cadastro-wrapper">
            <div class="cadastro-card">

                <div class="icon-user">
                    <svg viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
                </div>

                <h2>Crie sua conta</h2>
                <p class="subtitulo">Preencha os dados abaixo para se cadastrar.</p>
                <?php if ($erroCadastro): ?>
                    <p class="cadastro-termos-erro" role="alert">Para criar sua conta, leia e aceite os Termos de Uso.</p>
                <?php endif; ?>
                <?php if (is_array($errosCadastro) && $errosCadastro): ?>
                    <ul class="cadastro-erros" role="alert">
                        <?php foreach ($errosCadastro as $erro): ?>
                            <li><?= htmlspecialchars((string) $erro, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <form action="../../Processos/process_register.php" method="POST" enctype="multipart/form-data" class="cadastro-form">

                    <div class="campo">
                        <label for="foto_perfil">Foto de perfil</label>
                        <input type="file" name="foto_perfil" id="foto_perfil" accept="image/png,image/jpeg,image/webp,image/gif" class="cadastro-upload">
                        <span class="campo-hint">Opcional. JPG, PNG, WEBP ou GIF.</span>
                    </div>

                    <!-- NOME -->
                    <div class="campo">
                        <label for="nome">Nome completo</label>
                        <input type="text" name="nome" id="nome" placeholder="Seu nome completo" maxlength="100" value="<?= htmlspecialchars((string) ($dadosCadastro['nome'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <!-- GMAIL -->
                    <div class="campo">
                        <label for="gmail">Gmail</label>
                        <input type="gmail" name="gmail" id="gmail" placeholder="seu@gmail.com" maxlength="100" value="<?= htmlspecialchars((string) ($dadosCadastro['gmail'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <!-- CPF + TELEFONE lado a lado -->
                    <div class="campo-row">
                        <div class="campo">
                            <label for="cpf">CPF</label>
                            <input type="text" name="cpf" id="cpf" placeholder="000.000.000-00" maxlength="14" value="<?= htmlspecialchars((string) ($dadosCadastro['cpf'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
                            <span class="campo-hint">Apenas números ou 000.000.000-00</span>
                        </div>
                        <div class="campo">
                            <label for="telefone">Telefone</label>
                            <input type="tel" name="telefone" id="telefone" placeholder="(48) 99999-0000" maxlength="16" value="<?= htmlspecialchars((string) ($dadosCadastro['telefone'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
                        </div>
                    </div>

                    <!-- SENHA -->
                    <div class="campo">
                        <label for="senha">Senha</label>
                        <input type="password" name="senha" id="senha" placeholder="••••••••" minlength="8" maxlength="255" required>
                    </div>

                    <!-- ENDEREÇO -->
                    <div class="campo">
                        <label for="endereco">Endereço de entrega</label>
                        <textarea name="endereco" id="endereco" placeholder="Rua, número, bairro, cidade..." maxlength="90" required><?= htmlspecialchars((string) ($dadosCadastro['endereco'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
                        <span class="campo-hint">Máximo 90 caracteres</span>
                    </div>

                    <div class="cadastro-termos">
                        <label for="aceita_termos">Li e aceito os <a href="/ProgramaTCC/Cafeteria/Clientes/Termos/termos_clientes.php" target="_blank" rel="noopener noreferrer">Termos de Uso - Clientes</a>.</label>
                        <input type="checkbox" id="aceita_termos" name="aceita_termos" value="1" required>
                    </div>

                    <button class="cadastro-btn" type="submit">Criar minha conta</button>
                </form>

                <div class="cadastro-links">
                    Já tem uma conta? <a href="login_cliente.php">Entrar agora</a>
                </div>

            </div>
        </div>
    </main>

    <?php include_once __DIR__ . '/../Cabecalho&UL/Rodape.php'; ?>

    <!-- Máscara de CPF -->
    <script>
        const cpfInput = document.getElementById('cpf');
        cpfInput.addEventListener('input', function() {
            let v = this.value.replace(/\D/g, '').substring(0, 11);
            if (v.length > 9)      v = v.replace(/(\d{3})(\d{3})(\d{3})(\d{1,2})/, '$1.$2.$3-$4');
            else if (v.length > 6) v = v.replace(/(\d{3})(\d{3})(\d{1,3})/, '$1.$2.$3');
            else if (v.length > 3) v = v.replace(/(\d{3})(\d{1,3})/, '$1.$2');
            this.value = v;
        });

            const inputTelefone = document.getElementById('telefone');

    inputTelefone.addEventListener('input', (e) => {
      // 1. Remove tudo o que não for número
      let valor = e.target.value.replace(/\D/g, '');
      
      // 2. Limita a no máximo 11 dígitos (DDD + 9 números)
      valor = valor.substring(0, 11);

      // 3. Aplica a formatação de acordo com a quantidade de números digitados
      if (valor.length > 10) {
        // Celular com 9 dígitos: (XX) XXXXX-XXXX
        valor = valor.replace(/^(\d{2})(\d{5})(\d{4}).*/, '($1) $2-$3');
      } else if (valor.length > 6) {
        // Telefone fixo ou celular sendo digitado: (XX) XXXX-XXXX
        valor = valor.replace(/^(\d{2})(\d{4})(\d{0,4}).*/, '($1) $2-$3');
      } else if (valor.length > 2) {
        // Apenas DDD e os primeiros números: (XX) XXXX
        valor = valor.replace(/^(\d{2})(\d{0,5})/, '($1) $2');
      } else if (valor.length > 0) {
        // Digitando o DDD: (XX
        valor = valor.replace(/^(\d*)/, '($1');
      }

      // 4. Atualiza o valor no campo
      e.target.value = valor;
    });
  </script>
    </script>

</body>
</html>