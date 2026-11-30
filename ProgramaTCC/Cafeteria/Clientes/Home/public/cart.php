<?php
session_start();
require_once __DIR__ . '/../../../../sql/conecta.php';

if($_SERVER['REQUEST_METHOD']==='POST'){
    if(isset($_POST['update']) && isset($_POST['qty']) && is_array($_POST['qty'])){
        foreach($_POST['qty'] as $id=>$q){
            $id=(int)$id; $q=max(0,(int)$q);
            if($q===0) unset($_SESSION['carrinho'][$id]);
            elseif(isset($_SESSION['carrinho'][$id])) {
                $stockStmt = $conn->prepare('SELECT estoque FROM produtos WHERE id=?');
                $stockStmt->execute([$id]);
                $stockValue = $stockStmt->fetchColumn();
                $stock = $stockValue === null ? null : max(0, (int) $stockValue);
                $_SESSION['carrinho'][$id]['qty'] = $stock === null ? $q : min($q, $stock);
                $_SESSION['carrinho'][$id]['stock'] = $stock;
                if ($_SESSION['carrinho'][$id]['qty'] === 0) unset($_SESSION['carrinho'][$id]);
            }
        }
    }
    if(isset($_POST['clear'])){ unset($_SESSION['carrinho']); }
    header('Location: cart.php'); exit;
}
$cart = $_SESSION['carrinho'] ?? [];
$total = 0;
foreach($cart as $it) $total += $it['price'] * $it['qty'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prime Coffee — Carrinho</title>
    <link rel="stylesheet" href="autofill.css">
<style>
        :root {
            --cafe-profundo: rgb(74, 38, 12);
            --marrom-principal: rgb(143, 93, 32);
            --marrom-escuro: rgb(74, 38, 12);
            --caramelo: rgb(242, 171, 59);
            --caramelo-glow: rgba(242, 171, 59, 0.25);
            --cream: #fdfaf6;
            --cream-dark: #85400c;
            --text-muted: #85400c;
            --fundo-mais-escuro: rgb(50, 25, 8);
            --card-bg: #ffffff;
            --grain-opacity: 0.0;
            --checkout-cream: #fdfaf6;
            --checkout-night: #211107;
        }

        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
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

           .pagina,
            .cart-container {
                background: transparent !important;
                color: var(--checkout-cream) !important;
            }
        .cabecalho {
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
            transition: transform 0.4s cubic-bezier(0.22,1,0.36,1);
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
           MAIN — CARRINHO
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

        .cart-container {
            max-width: 960px;
            margin: 0 auto;
            padding: 48px 24px 0;
            position: relative;
            z-index: 1;
            animation: fadeUp 0.7s ease forwards;
        }

        /* ── Page header ── */
        .cart-header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 32px;
        }

        .cart-header-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--marrom-principal), var(--caramelo));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px var(--caramelo-glow);
        }

        .cart-header-icon svg {
            width: 24px;
            height: 24px;
            fill: white;
        }

        .cart-header h1 {
            font-family: Arial, sans-serif;
            font-size: 30px;
            font-weight: 400;
            color: #fff;
        }

        .cart-header .item-count {
            font-family: Arial, sans-serif;
            font-size: 16px;
            color: #ffff;
            background: var(--cream-dark);
            padding: 4px 12px;
            border-radius: 20px;
            margin-left: auto;
        }

        /* ── Cart Card ── */
        .cart-card {
            background: var(--card-bg);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: none;
            border-top: none;
            margin-bottom: 24px;
        }

        /* ── Table ── */
        .cart-table-wrap {
            overflow-x: auto;
        }

        .cart-table {
            width: 100%;
            border-collapse: collapse;
        }

        .cart-table thead th {
            font-family: Arial, sans-serif;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--text-muted);
            padding: 20px 24px 14px;
            border-bottom: none;
            text-align: left;
            white-space: nowrap;
        }

        .cart-table thead th:last-child {
            text-align: right;
        }

        .cart-table tbody tr {
            transition: background 0.2s ease;
        }

        .cart-table tbody tr:hover {
            background: rgba(242,171,59,0.03);
        }

        .cart-table tbody td {
            padding: 18px 24px;
            border-bottom: none;
            vertical-align: middle;
            font-size: 15px;
            color: var(--cafe-profundo);
        }

        .cart-table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Product cell */
        .cart-product-cell {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .cart-product-img {
            width: 64px;
            height: 64px;
            border-radius: 10px;
            object-fit: cover;
            border: 2px solid var(--cream-dark);
            transition: transform 0.3s ease;
        }

        .cart-product-img:hover {
            transform: scale(1.05);
        }

        .cart-product-name {
            font-weight: 600;
            font-size: 15px;
            line-height: 1.3;
        }

        /* Price cells */
        .cart-price {
            font-family: Arial, sans-serif;
            font-size: 22px;
            color: var(--marrom-principal);
            font-weight: 500;
            white-space: nowrap;
        }

        .cart-subtotal {
            font-family: Arial, sans-serif;
            font-size: 22px;
            color: var(--cafe-profundo);
            text-align: right;
            white-space: nowrap;
        }

        /* Qty input */
        .cart-qty-input {
            width: 72px;
            text-align: center;
            font-family: Arial, sans-serif;
            font-size: 22   px;
            font-weight: 500;
            color: var(--cafe-profundo);
            border: 2px solid var(--cream-dark);
            border-radius: 10px;
            background: #E6D4B0;
            padding: 10px 6px;
            transition: all 0.3s ease;
        }

        .cart-qty-input::-webkit-inner-spin-button,
        .cart-qty-input::-webkit-outer-spin-button { -webkit-appearance: none; }

        .cart-qty-input:focus {
            outline: none;
            border-color: var(--caramelo);
            box-shadow: 0 0 0 4px var(--caramelo-glow);
            background: #fff;
        }

        /* ── Cart footer (total + buttons) ── */
        .cart-footer {
            padding: 24px;
            background: #E6D4B0;
            border-top: none;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
        }

        .cart-actions {
            display: flex;
            gap: 10px;
        }

        .btn-update {
            padding: 12px 28px;
            background: linear-gradient(135deg, var(--marrom-principal) 0%, rgb(160,108,40) 100%);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-family: Arial, sans-serif;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.35s cubic-bezier(0.22,1,0.36,1);
            position: relative;
            overflow: hidden;
        }

        .btn-update:hover {
            background: linear-gradient(135deg, rgb(160,108,40) 0%, var(--caramelo) 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(143,93,32,0.3);
        }

        .btn-update:hover::before { opacity: 1; }
        .btn-update:active { transform: translateY(0); }

        .btn-clear {
            padding: 12px 28px;
            background: transparent;
            color: var(--text-muted);
            border: 2px solid var(--cream-dark);
            border-radius: 10px;
            font-family: Arial, sans-serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-clear:hover {
            border-color: #c9a0a0;
            color: #a05050;
            background: rgba(160,80,80,0.04);
        }

        /* Total */
        .cart-total-area {
            text-align: right;
        }

        .cart-total-label {
            font-family: Arial, sans-serif;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--text-muted);
            margin-bottom: 4px;
        }

        .cart-total-value {
            font-family: Arial, sans-serif;
            font-size: 32px;
            color: var(--cafe-profundo);
        }

        /* ── Checkout button ── */
        .cart-FinalizarCompra-wrap {
            text-align: right;
            animation: fadeUp 0.7s ease 0.15s both;
        }

        .btn-FinalizarCompra {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 16px 40px;
            background: linear-gradient(135deg, var(--marrom-principal) 0%, var(--caramelo) 100%);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-family: Arial, sans-serif;
            font-size: 17px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.35s cubic-bezier(0.22,1,0.36,1);
            box-shadow: 0 6px 25px rgba(143,93,32,0.25);
            text-decoration: none;
            position: relative;
            overflow: hidden;
        }

        .btn-FinalizarCompra:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 35px rgba(143,93,32,0.35);
            color: #fff;
        }

        .btn-FinalizarCompra:hover::before { opacity: 1; }
        .btn-FinalizarCompra:active { transform: translateY(0); }
        .btn-FinalizarCompra svg { width: 20px; height: 20px; }

        /* ── Empty state ── */
        .cart-empty {
            text-align: center;
            padding: 80px 24px;
            animation: fadeUp 0.7s ease forwards;
        }

        .cart-empty .icon-empty {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, var(--cream-dark), #f5efe8);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cart-empty .icon-empty svg {
            width: 36px;
            height: 36px;
            stroke: var(--text-muted);
            fill: none;
        }

        .cart-empty h2 {
            font-family: Arial, sans-serif;
            font-size: 24px;
            color: #fff;
            margin-bottom: 8px;
        }

        .cart-empty p {
            color: #fff;
            font-size: 15px;
            margin-bottom: 28px;
        }

        .cart-empty-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 28px;
            color: #fff;
            text-decoration: none;
            border-radius: 10px;
            font-family: Arial, sans-serif;
            font-weight: 700;
            font-size: 20px;
            transition: all 0.35s cubic-bezier(0.22,1,0.36,1);
        }

        .cart-empty-link:hover {
            background: var(--caramelo);
            color: var(--cafe-profundo);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px var(--caramelo-glow);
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
            letter-spacing: 0.0px;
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

            .cart-container { padding: 32px 16px 0; }

            .cart-header h1 { font-size: 24px; }

            .cart-table thead th {
                padding: 16px 14px 12px;
                font-size: 10px;
            }

            .cart-table tbody td {
                padding: 14px;
                font-size: 13px;
            }

            .cart-product-img { width: 48px; height: 48px; }

            .cart-product-name { font-size: 13px; }

            .cart-footer {
                flex-direction: column;
                align-items: stretch;
                text-align: center;
            }

            .cart-actions { justify-content: center; }

            .cart-total-area { text-align: center; }
            .cart-total-value { font-size: 26px; }

            .cart-FinalizarCompra-wrap { text-align: center; }

            .rodape-container {
                gap: 30px;
                padding: 40px 20px 30px;
            }
        }

        @media (max-width: 540px) {
            .cart-product-cell {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }

            .cart-table thead { display: none; }

            .cart-table tbody tr {
                display: block;
                padding: 20px 16px;
                border-bottom: none;
            }

            .cart-table tbody tr:last-child { border-bottom: none; }

            .cart-table tbody td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 6px 0;
                border-bottom: none;
            }

            .cart-subtotal { text-align: left; }

            .cart-actions { flex-direction: column; }

            .btn-update,
            .btn-clear { width: 100%; }

            .btn-FinalizarCompra { width: 100%; justify-content: center; }
        }
</style>

    <link rel="stylesheet" href="/ProgramaTCC/css/page_animation.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/page_animation.css') ?>">
</head>
<body>

    <?php include_once __DIR__ . '/../Cabecalho&UL/UL.php'; ?>

    <!-- CONTEÚDO -->
    <main class="pagina">
        <div class="cart-container">

            <div class="cart-header">
                <div class="cart-header-icon">
                    <svg viewBox="0 0 24 24"><path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                </div>
                <h1>Meu Carrinho</h1>
                <?php if(!empty($cart)): ?>
                    <span class="item-count"><?= count($cart) ?> <?= count($cart) === 1 ? 'item' : 'itens' ?></span>
                <?php endif; ?>
            </div>

            <form method="post">
                <?php if(empty($cart)): ?>

                    <!-- EMPTY STATE -->
                    <div class="cart-empty">
                        <div class="icon-empty">
                            <svg viewBox="0 0 24 24" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/>
                            </svg>
                        </div>
                        <h2>Seu carrinho está vazio</h2>
                        <p>Explore nossos produtos e encontre o café perfeito para você.</p>
                        <a href="index.php" class="cart-empty-link">
                            <svg viewBox="0 0 24 24" fill="none" width="18" height="18"><path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Voltar à Vitrine
                        </a>
                    </div>

                <?php else: ?>

                    <!-- CART TABLE -->
                    <div class="cart-card">
                        <div class="cart-table-wrap" style="background: #E6D4B0;">
                            <table class="cart-table">
                                <thead>
                                    <tr>
                                        <th>Produto</th>
                                        <th>Preço</th>
                                        <th>Quantidade</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($cart as $id => $it):
                                        $sub = $it['price'] * $it['qty'];
                                    ?>
                                        <tr>
                                            <td data-label="Produto">
                                                <div class="cart-product-cell">
                                                    <?php
                                                      $imgSrc = 'https://images.unsplash.com/photo-1511920170033-f8396924c348?auto=format&fit=crop&w=200&q=60';
                                                      if (!empty($it['imagem'])) {
                                                          $imagem = str_replace('\\', '/', trim($it['imagem']));
                                                          if (preg_match('/^https?:\\/\\//i', $imagem)) {
                                                              $imgSrc = $imagem;
                                                          } else {
                                                              $imagemRelativa = ltrim($imagem, '/');
                                                              $imagemLocal = __DIR__ . '/../../../' . $imagemRelativa;
                                                              if (is_file($imagemLocal)) {
                                                                  $imgSrc = '../../../' . $imagemRelativa;
                                                              }
                                                          }
                                                      }
                                                      ?>
                                                      <img src="<?= htmlspecialchars($imgSrc) ?>" width="80" height="80" class="cart-product-img" 
                                                      alt="<?= htmlspecialchars($it['nome']) ?>">
                                                    <span class="cart-product-name"><?= htmlspecialchars($it['nome']) ?></span>
                                                </div>
                                            </td>
                                            <td data-label="Preço" >
                                                <span class="cart-price">R$ <?= number_format($it['price'], 2, ',', '.') ?>
                                            </td>
                                            <td data-label="Quantidade">
                                                <input type="number" name="qty[<?= $id ?>]" value="<?= $it['qty'] ?>" min="0" class="cart-qty-input">
                                            </td>
                                            <td data-label="Subtotal">
                                                <span class="cart-subtotal">R$ <?= number_format($sub, 2, ',', '.') ?></span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- FOOTER -->
                        <div class="cart-footer">
                            <div class="cart-actions">
                                <button name="update" class="btn-update">Atualizar Carrinho</button>
                                <button name="clear" class="btn-clear" onclick="return confirm('Tem certeza que deseja limpar o carrinho?')">Limpar</button>
                            </div>
                            <div class="cart-total-area">
                                <div class="cart-total-label">Total</div>
                                <div class="cart-total-value">R$ <?= number_format($total, 2, ',', '.') ?></div>
                            </div>
                        </div>
                    </div>

                    <!-- CHECKOUT -->
                    <div class="cart-FinalizarCompra-wrap">
                        <a href="FinalizarCompra.php" class="btn-FinalizarCompra">
                            Finalizar Pedido
                            <svg viewBox="0 0 24 24" fill="none">
                              <path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>

                <?php endif; ?>
            </form>

        </div>
    </main>

    <?php include_once __DIR__ . '/../Cabecalho&UL/Rodape.php'; ?>

</body>
</html>