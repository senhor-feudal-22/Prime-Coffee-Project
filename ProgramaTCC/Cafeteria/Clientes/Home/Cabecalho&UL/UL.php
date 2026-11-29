<?php
$cartCount = isset($_SESSION['carrinho'])
    ? array_sum(array_column($_SESSION['carrinho'], 'qty'))
    : 0;
?>
<style>
    .cabecalho {
        position: sticky !important;
        top: 0;
        z-index: 1000;
        width: 100%;
        background: rgba(33, 17, 7, .96) !important;
        border-bottom: 1px solid rgba(242, 171, 59, .42);
        box-shadow: 0 8px 26px #10080088 !important;
    }

    .cabecalho nav {
        max-width: 1200px;
        margin: 0 auto;
        padding: 12px 24px;
    }

    .cabecalho .menu-navegacao {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 20px;
        margin: 0;
        padding: 0;
        list-style: none;
        color: #fff;
    }

    .cabecalho .menu-logo img {
        width: auto;
        height: 55px;
        object-fit: contain;
        filter: drop-shadow(0 2px 6px rgba(0, 0, 0, .3));
        transition: transform .3s ease;
    }

    .cabecalho .menu-logo a,
    .cabecalho .menu-logo a:hover,
    .cabecalho .menu-logo a:focus-visible {
        padding: 0;
        background: transparent !important;
    }

    .cabecalho .menu-logo img:hover { transform: scale(1.05); }

    .cabecalho .menu-botoes {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .cabecalho .menu-btn,
    .cabecalho .nav-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 16px;
        border-radius: 8px;
        color: #fdfaf6;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        transition: background-color .2s ease, color .2s ease, transform .2s ease;
    }

    .cabecalho .menu-btn:hover,
    .cabecalho .nav-link:hover {
        color: #f2ab3b;
        background: rgba(255, 255, 255, .08);
        transform: translateY(-1px);
    }

    .cabecalho .menu-btn::after { content: none !important; }

    .cabecalho .nav-link--cadastro {
        background: #8f5d20;
        color: #fff;
    }

    .cabecalho .nav-link--cadastro:hover {
        background: #f2ab3b;
        color: #4a260c;
    }

    .cabecalho .cart-count {
        min-width: 25px;
        padding: 2px 7px;
        border-radius: 20px;
        background: #4a260c;
        color: #f2ab3b;
        text-align: center;
        font-size: 12px;
    }

    @media (max-width: 600px) {
        .cabecalho nav { padding: 10px 16px; }
        .cabecalho .menu-navegacao {
            align-items: center;
            flex-direction: column;
        }
        .cabecalho .menu-botoes { justify-content: center; }
    }

    @keyframes clienteHeaderEntrada {
        from { opacity: 0; transform: translateY(-12px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes clienteConteudoEntrada {
        from { opacity: 0; transform: translateY(16px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media (prefers-reduced-motion: no-preference) {
        .cabecalho { animation: clienteHeaderEntrada .45s ease-out both; }

        .cabecalho ~ main,
        .page-shell > main,
        body.pagina {
            animation: clienteConteudoEntrada .6s cubic-bezier(.2, .7, .2, 1) .06s both;
        }

        .cabecalho .menu-logo,
        .cabecalho .menu-botoes > * {
            animation: clienteConteudoEntrada .4s ease-out both;
        }

        .cabecalho .menu-botoes > :nth-child(1) { animation-delay: .04s; }
        .cabecalho .menu-botoes > :nth-child(2) { animation-delay: .08s; }
        .cabecalho .menu-botoes > :nth-child(3) { animation-delay: .12s; }
        .cabecalho .menu-botoes > :nth-child(4) { animation-delay: .16s; }
        .cabecalho .menu-botoes > :nth-child(5) { animation-delay: .2s; }
    }
</style>
<header class="cabecalho">
    <nav aria-label="Navegação principal">
        <ul class="menu-navegacao">
            <li class="menu-logo">
                <a href="index.php" aria-label="Prime Coffee - Vitrine">
                    <img src="../../../img/LogoCafeteria.png" alt="Prime Coffee">
                </a>
            </li>
            <li class="menu-botoes">
                <a href="boas_vindas.php" class="menu-btn">Home</a>
                <a href="index.php" class="menu-btn">Vitrine</a>
                <a class="nav-link" href="cart.php">Carrinho <span class="cart-count" id="cart-count"><?= (int) $cartCount ?></span></a>
                <?php if (!empty($_SESSION['cliente_nome'])): ?>
                    <a class="nav-link" href="meus_pedidos.php">Seus Pedidos</a>
                    <a class="nav-link" href="minha_conta.php">Olá, <?= htmlspecialchars((string) $_SESSION['cliente_nome'], ENT_QUOTES, 'UTF-8') ?></a>
                    <a class="nav-link" href="logout.php">Sair</a>
                <?php else: ?>
                    <a class="nav-link" href="rastrear_pedido.php">Rastrear pedido</a>
                    <a class="nav-link" href="login_cliente.php">Entrar</a>
                    <a class="nav-link nav-link--cadastro" href="cadastro_cliente.php">Cadastrar</a>
                <?php endif; ?>
            </li>
        </ul>
    </nav>
</header>