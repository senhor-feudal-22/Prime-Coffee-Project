<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$paginaAtual = basename($_SERVER['PHP_SELF'] ?? '');
$scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$cafeteriaPosicao = strpos($scriptPath, '/Cafeteria');
$cafeteriaUrl = $cafeteriaPosicao === false ? '' : substr($scriptPath, 0, $cafeteriaPosicao + strlen('/Cafeteria'));
$cargo = strtolower(trim($_SESSION['cargo'] ?? ''));
$seta = '<svg class="navbar-seta" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>';
$ehFuncionario = in_array($cargo, ['gerente', 'caixa', 'entregador', 'barista', 'suporte'], true);
$ehGerente = $cargo === 'gerente';
$ehSuporte = in_array($cargo, ['suporte', 'gerente'], true);
$ehEntregador = $cargo === 'entregador';
$ehBarista = $cargo === 'barista';
$ehProduto = in_array($paginaAtual, ['create.php', 'edit.php', 'index.php', 'save.php'], true);
?>

<style>
    <?php if ($paginaAtual === 'LoginFuncionario.php'): ?>
        body { padding-top: 72px; font-family: Arial, sans-serif; }
    <?php endif; ?>
    
    <?php if ($paginaAtual === 'HomeFuncionario.php'): ?>
        body { padding-top: 0; font-family: Arial, sans-serif; }
    <?php endif; ?>
    
    .grafico-navbar {
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1000;
        width: 100%;
        min-height: 72px;
        background: var(--fundo-mais-escuro, rgb(50, 25, 8));
        box-shadow: 0 4px 12px rgba(0, 0, 0, .2);
    }

    .grafico-navbar::after {
        content: "";
        position: absolute;
        right: 0;
        bottom: -2px;
        left: 0;
        height: 2px;
        background: var(--caramelo, rgb(242, 171, 59));
        opacity: .7;
    }

    .grafico-navbar__inner {
        width: min(1200px, 100%);
        min-height: 72px;
        margin: 0 auto;
        padding: 8px 20px;
        display: flex;
        align-items: center;
        gap: 28px;
    }

    .grafico-navbar__logo {
        display: block;
        flex: 0 0 auto;
        width: 132px;
        height: 56px;
        object-fit: contain;
    }

    .grafico-navbar__links {
        display: flex;
        flex: 1;
        align-items: center;
        justify-content: center;
        gap: 15px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .grafico-navbar__links li { margin: 0; padding: 0; }

    .grafico-navbar__link {
        display: inline-flex;
        align-items: center;
        gap: 15px;
        padding: 8px 12px;
        border-radius: 6px;
        color: var(--cream, #fdfaf6);
        font: 600 14px/1.2 Arial, sans-serif;
        text-decoration: none;
        white-space: nowrap;
        transition: background-color .2s ease, color .2s ease;
    }

    .grafico-navbar__link:hover,
    .grafico-navbar__link:focus-visible {
        color: var(--checkout-night, #211107);
        background: var(--caramelo, rgb(242, 171, 59));
        outline: none;
    }

    .navbar-seta {
        width: 17px;
        height: 17px;
        fill: none;
        stroke: currentColor;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
        transform: rotate(-45deg);
        transition: transform .2s ease;
    }

    .grafico-navbar__link:hover .navbar-seta,
    .grafico-navbar__link:focus-visible .navbar-seta {
        transform: rotate(-25deg) translateX(3px);
    }

    @media (max-width: 760px) {
        body { padding-top: 104px; font-family: Arial, sans-serif; }
        .grafico-navbar__inner { gap: 10px; padding: 8px 12px; }
        .grafico-navbar__logo { width: 96px; height: 48px; }
        .grafico-navbar__links { justify-content: flex-end; gap: 2px; flex-wrap: wrap; }
        .grafico-navbar__link { align-items: center; min-height: 40px; padding: 8px 12px; font-size: 12px; }
        .navbar-seta { width: 14px; height: 14px; }
    }
</style>

<header class="grafico-navbar">
    <nav class="grafico-navbar__inner" aria-label="Navegação principal">
        <a href="<?= htmlspecialchars($cafeteriaUrl) ?>/Funcionarios/Home/HomeFuncionario.php" aria-label="Prime Coffee - Início">
            <img class="grafico-navbar__logo" src="<?= htmlspecialchars($cafeteriaUrl) ?>/img/LogoCafeteria.png" alt="Prime Coffee">
        </a>

        <ul class="grafico-navbar__links">
            <?php if ($ehFuncionario && $paginaAtual !== 'HomeFuncionario.php'): ?>
                <li><a class="grafico-navbar__link" href="<?= htmlspecialchars($cafeteriaUrl) ?>/Funcionarios/Home/HomeFuncionario.php"><span>Home</span><?= $seta ?></a></li>
            <?php endif; ?>

            <?php if ($ehGerente && $paginaAtual !== 'listar_funcionario.php'): ?>
                <li><a class="grafico-navbar__link" href="<?= htmlspecialchars($cafeteriaUrl) ?>/Funcionarios/Home/listar_funcionario.php"><span>Listar Funcionários</span><?= $seta ?></a></li>
            <?php endif; ?>

            <?php if ($ehGerente && $paginaAtual !== 'RegistreFunci.php'): ?>
                <li><a class="grafico-navbar__link" href="<?= htmlspecialchars($cafeteriaUrl) ?>/Funcionarios/Home/RegistreFunci.php"><span>Registrar Funcionário</span><?= $seta ?></a></li>
            <?php endif; ?>

            <?php if ($ehGerente && $paginaAtual !== 'gerente_pedidos.php'): ?>
                <li><a class="grafico-navbar__link" href="<?= htmlspecialchars($cafeteriaUrl) ?>/Funcionarios/AbaFuncionarios/gerente_pedidos.php"><span>Gestão de pedidos</span><?= $seta ?></a></li>
            <?php endif; ?>

            <?php if ($ehSuporte && $paginaAtual !== 'solicitacoes_suporte.php'): ?>
                <li><a class="grafico-navbar__link" href="<?= htmlspecialchars($cafeteriaUrl) ?>/Funcionarios/AbaFuncionarios/solicitacoes_suporte.php"><span>Solicitações de suporte</span><?= $seta ?></a></li>
            <?php endif; ?>

            <?php if ($ehGerente): ?>
                <li><a class="grafico-navbar__link" href="<?= htmlspecialchars($cafeteriaUrl) ?>/produto/index.php"><span>Produtos e estoque</span><?= $seta ?></a></li>
            <?php endif; ?>

            <?php if ($ehEntregador && $paginaAtual !== 'entregador.php'): ?>
                <li><a class="grafico-navbar__link" href="<?= htmlspecialchars($cafeteriaUrl) ?>/Funcionarios/staff/entregador.php"><span>Entregas</span><?= $seta ?></a></li>
            <?php endif; ?>

            <?php if ($ehBarista && $paginaAtual !== 'barista.php'): ?>
                <li><a class="grafico-navbar__link" href="<?= htmlspecialchars($cafeteriaUrl) ?>/Funcionarios/staff/barista.php"><span>Pedidos em Preparo</span><?= $seta ?></a></li>
            <?php endif; ?>

            <?php if ($ehBarista && $paginaAtual !== 'GraficoPizza.php'): ?>
                <li><a class="grafico-navbar__link" href="<?= htmlspecialchars($cafeteriaUrl) ?>/produto/GraficoPizza.php"><span>Histórico</span><?= $seta ?></a></li>
            <?php endif; ?>

            <?php if ($ehProduto): ?>
                <?php if ($paginaAtual !== 'index.php'): ?>
                    <li><a class="grafico-navbar__link" href="<?= htmlspecialchars($cafeteriaUrl) ?>/produto/index.php"><span>Listar Produtos</span><?= $seta ?></a></li>
                <?php endif; ?>
                <li><a class="grafico-navbar__link" href="<?= htmlspecialchars($cafeteriaUrl) ?>/produto/GraficoPizza.php"><span>Grafico</span><?= $seta ?></a></li>
            <?php endif; ?>

            <?php if ($cargo === ''): ?>
                <li><a class="grafico-navbar__link" style="margin: -105px;" href="<?= htmlspecialchars($cafeteriaUrl) ?>/Funcionarios/Home/LoginFuncionario.php"><span>Login</span><?= $seta ?></a></li>
            <?php else: ?>
                <li><a class="grafico-navbar__link" href="<?= htmlspecialchars($cafeteriaUrl) ?>/Funcionarios/Logins/RedefinirLogin.php"><span>Sair</span><?= $seta ?></a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>
