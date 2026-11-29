    <?php 
    $paginaAtual = basename($_SERVER['PHP_SELF'] ?? '');
    $ehProduto = in_array($paginaAtual, ['create.php', 'edit.php', 'index.php', 'save.php'], true);
    ?>

    <?php if ($paginaAtual != 'LoginFuncionario.php'): ?>
    <?php
    $rodapeScriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $rodapeCafeteriaPosicao = strpos($rodapeScriptPath, '/Cafeteria');
    $rodapeCafeteriaUrl = $rodapeCafeteriaPosicao === false
        ? ''
        : substr($rodapeScriptPath, 0, $rodapeCafeteriaPosicao + strlen('/Cafeteria'));
    ?>
    <!-- RODAPÉ -->
    <footer class="rodape">
        <div class="rodape-container">
            <div class="rodape-div">
                <h2>Sobre Nós</h2>
                <p>Prime Coffee — Sistema de Gerenciamento de Funcionários e E-commerce.</p>
            </div>
            <div class="rodape-div">
                <h2>Localização</h2>
                <p>R. Júlio Boppré, 1280<br>Tubarão — SC<br>CEP: 88701-510</p>
            </div>
            <div class="rodape-link">
                <h2>Links Rápidos</h2>
                <a href="<?= htmlspecialchars($rodapeCafeteriaUrl) ?>/Funcionarios/Home/LoginFuncionario.php" class="rodape-link-item">Login Funcionário</a>
                <a href="<?= htmlspecialchars($rodapeCafeteriaUrl) ?>/Funcionarios/Logins/RedefinirLogin.php" class="rodape-link-item">Sair do Sistema</a>
            </div>
        </div>
        <div class="rodape-bottom">
            &copy; <?= date('Y') ?> Prime Coffee. Todos os direitos reservados. Desenvolvido para TCC.
        </div>
    </footer>

<style>
        :root {
            --cafe-profundo: rgb(74, 38, 12);
            --marrom-principal: rgb(74, 38, 12);
            --marrom-escuro: rgb(120, 74, 25);
            --caramelo: rgb(242, 171, 59);
            --caramelo-medio: rgb(216, 149, 52);
            --caramelo-glow: rgba(242, 171, 59, 0.25);
            --cream: #fdfaf6;
            --cream-dark: #e8e0d9;
            --fundo-mais-escuro: rgb(50, 25, 8);
            --card-bg: #ffffff;
            --grain-opacity: 0.0;
            --marrom-borda-rodape: rgb(143, 93, 32);
            --texto-rodape: #c9bfb5;
            --fundo-rodape-bottom: rgba(0, 0, 0, 0.25);
            --texto-rodape-bottom: #8a7e75;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .rodape {
            background: var(--fundo-mais-escuro);
            color: var(--cream);
            border-top: 4px solid var(--marrom-borda-rodape);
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
            background-color: var(--fundo-rodape-bottom);
            text-align: center;
            padding: 16px 20px;
            font-family: Arial, sans-serif;
            font-size: 17px;
            color: var(--texto-rodape-bottom);
            letter-spacing: 0.3px;
        }

.termos-page {
    display: flex;
    min-height: 100vh;
    flex-direction: column;
    background: #f5f1eb;
    color: rgb(74, 38, 12);
    font-family: Arial, sans-serif;
}

.termos-main {
    width: min(900px, calc(100% - 32px));
    flex: 1;
    margin: 40px auto;
}

.termos-card {
    padding: clamp(22px, 5vw, 44px);
    border-top: 5px solid rgb(143, 93, 32);
    background: #fff;
    box-shadow: 0 12px 32px rgba(74, 38, 12, 0.1);
}

.termos-topo {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 28px;
}

.termos-topo h1 {
    margin: 0 0 8px;
    color: rgb(74, 38, 12);
    font-size: clamp(26px, 5vw, 36px);
    line-height: 1.2;
}

.termos-data {
    margin: 0;
    color: #725f4d;
    font-size: 14px;
}

.termos-voltar {
    flex: 0 0 auto;
    padding: 10px 14px;
    border: 1px solid rgb(143, 93, 32);
    color: rgb(96, 56, 19);
    font-weight: 700;
    text-decoration: none;
}

.termos-voltar:hover,
.termos-voltar:focus-visible {
    background: rgb(143, 93, 32);
    color: #fff;
}

.termos-conteudo h2 {
    margin: 28px 0 10px;
    color: rgb(120, 74, 25);
    font-size: 20px;
}

.termos-conteudo p,
.termos-conteudo li {
    color: #3f372f;
    font-size: 16px;
    line-height: 1.75;
}

.termos-conteudo ul {
    padding-left: 24px;
}

.cadastro-termos {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin: 20px 0;
    color: #3f372f;
    font-size: 14px;
    line-height: 1.55;
}

.cadastro-termos input[type="checkbox"] {
    width: 18px;
    height: 18px;
    flex: 0 0 18px;
    margin: 2px 0 0;
    accent-color: rgb(143, 93, 32);
}

.cadastro-termos label {
    margin: 0;
    color: inherit;
    font: inherit;
    letter-spacing: 0;
    text-transform: none;
}

.cadastro-termos a {
    color: rgb(120, 74, 25);
    font-weight: 700;
    text-decoration: underline;
    text-underline-offset: 3px;
}

.cadastro-termos a:hover,
.cadastro-termos a:focus-visible {
    color: rgb(74, 38, 12);
}

.cadastro-termos-erro {
    margin: 0 0 16px;
    padding: 12px 14px;
    border-left: 4px solid #b43232;
    background: #fff0ed;
    color: #7b211b;
    font-size: 14px;
}

@media (max-width: 600px) {
    .rodape-container {
        grid-template-columns: 1fr;
        gap: 24px;
        padding: 32px 20px;
    }

    .termos-main {
        margin: 20px auto;
    }

    .termos-topo {
        flex-direction: column;
    }
}
</style>
<?php endif?>


<?php if ($paginaAtual === 'LoginFuncionario.php'): ?>
        <?php
    $rodapeScriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $rodapeCafeteriaPosicao = strpos($rodapeScriptPath, '/Cafeteria');
    $rodapeCafeteriaUrl = $rodapeCafeteriaPosicao === false
        ? ''
        : substr($rodapeScriptPath, 0, $rodapeCafeteriaPosicao + strlen('/Cafeteria'));
    ?>
    <!-- RODAPÉ -->
    <footer class="rodape">
        <div class="rodape-container">
            <div class="rodape-div">
                <h2>Sobre Nós</h2>
                <p>Prime Coffee — Sistema de Gerenciamento de Funcionários e E-commerce.</p>
            </div>
            <div class="rodape-div">
                <h2>Localização</h2>
                <p>R. Júlio Boppré, 1280<br>Tubarão — SC<br>CEP: 88701-510</p>
            </div>
            <div class="rodape-link">
                <h2>Links Rápidos</h2>
                <a href="<?= htmlspecialchars($rodapeCafeteriaUrl) ?>/Funcionarios/Home/LoginFuncionario.php" class="rodape-link-item">Login Funcionário</a>
                <a href="<?= htmlspecialchars($rodapeCafeteriaUrl) ?>/Funcionarios/Logins/RedefinirLogin.php" class="rodape-link-item">Sair do Sistema</a>
            </div>
        </div>
        <div class="rodape-bottom">
            &copy; <?= date('Y') ?> Prime Coffee. Todos os direitos reservados. Desenvolvido para TCC.
        </div>
    </footer>

<style>
        :root {
            --cafe-profundo: rgb(74, 38, 12);
            --marrom-principal: rgb(74, 38, 12);
            --marrom-escuro: rgb(120, 74, 25);
            --caramelo: rgb(242, 171, 59);
            --caramelo-medio: rgb(216, 149, 52);
            --caramelo-glow: rgba(242, 171, 59, 0.25);
            --cream: #fdfaf6;
            --cream-dark: #e8e0d9;
            --fundo-mais-escuro: rgb(50, 25, 8);
            --card-bg: #ffffff;
            --grain-opacity: 0.0;
            --marrom-borda-rodape: rgb(143, 93, 32);
            --texto-rodape: #c9bfb5;
            --fundo-rodape-bottom: rgba(0, 0, 0, 0.25);
            --texto-rodape-bottom: #8a7e75;
        }

        body {
        flex-direction: column;
        }

        .rodape {
            background: var(--fundo-mais-escuro);
            color: var(--cream);
            border-top: 4px solid var(--marrom-borda-rodape);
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
            background-color: var(--fundo-rodape-bottom);
            text-align: center;
            padding: 16px 20px;
            font-family: Arial, sans-serif;
            font-size: 17px;
            color: var(--texto-rodape-bottom);
            letter-spacing: 0.3px;
        }

.termos-page {
    display: flex;
    min-height: 100vh;
    flex-direction: column;
    background: #f5f1eb;
    color: rgb(74, 38, 12);
    font-family: Arial, sans-serif;
}

.termos-main {
    width: min(900px, calc(100% - 32px));
    flex: 1;
    margin: 40px auto;
}

.termos-card {
    padding: clamp(22px, 5vw, 44px);
    border-top: 5px solid rgb(143, 93, 32);
    background: #fff;
    box-shadow: 0 12px 32px rgba(74, 38, 12, 0.1);
}

.termos-topo {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 28px;
}

.termos-topo h1 {
    margin: 0 0 8px;
    color: rgb(74, 38, 12);
    font-size: clamp(26px, 5vw, 36px);
    line-height: 1.2;
}

.termos-data {
    margin: 0;
    color: #725f4d;
    font-size: 14px;
}

.termos-voltar {
    flex: 0 0 auto;
    padding: 10px 14px;
    border: 1px solid rgb(143, 93, 32);
    color: rgb(96, 56, 19);
    font-weight: 700;
    text-decoration: none;
}

.termos-voltar:hover,
.termos-voltar:focus-visible {
    background: rgb(143, 93, 32);
    color: #fff;
}

.termos-conteudo h2 {
    margin: 28px 0 10px;
    color: rgb(120, 74, 25);
    font-size: 20px;
}

.termos-conteudo p,
.termos-conteudo li {
    color: #3f372f;
    font-size: 16px;
    line-height: 1.75;
}

.termos-conteudo ul {
    padding-left: 24px;
}

.cadastro-termos {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin: 20px 0;
    color: #3f372f;
    font-size: 14px;
    line-height: 1.55;
}

.cadastro-termos input[type="checkbox"] {
    width: 18px;
    height: 18px;
    flex: 0 0 18px;
    margin: 2px 0 0;
    accent-color: rgb(143, 93, 32);
}

.cadastro-termos label {
    margin: 0;
    color: inherit;
    font: inherit;
    letter-spacing: 0;
    text-transform: none;
}

.cadastro-termos a {
    color: rgb(120, 74, 25);
    font-weight: 700;
    text-decoration: underline;
    text-underline-offset: 3px;
}

.cadastro-termos a:hover,
.cadastro-termos a:focus-visible {
    color: rgb(74, 38, 12);
}

.cadastro-termos-erro {
    margin: 0 0 16px;
    padding: 12px 14px;
    border-left: 4px solid #b43232;
    background: #fff0ed;
    color: #7b211b;
    font-size: 14px;
}

@media (max-width: 600px) {
    .rodape-container {
        grid-template-columns: 1fr;
        gap: 24px;
        padding: 32px 20px;
    }

    .termos-main {
        margin: 20px auto;
    }

    .termos-topo {
        flex-direction: column;
    }
}
</style>
<?php endif; ?>