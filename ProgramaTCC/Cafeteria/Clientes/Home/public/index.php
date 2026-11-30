<?php
// public/index.php - Vitrine com AJAX add-to-cart
session_start();
require_once __DIR__ . '/../../../../sql/conecta.php';
$stmt = $conn->query("SELECT id, nome, marca, modelo, cor, capacidade, estoque, preco_normal, preco_promocional, status_promocao, imagem_url, descricao FROM produtos ORDER BY id DESC");
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
$cartCount = isset($_SESSION['carrinho']) ? array_sum(array_column($_SESSION['carrinho'], 'qty')) : 0;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prime Coffee — Vitrine</title>
    <link rel="stylesheet" href="autofill.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --cafe-profundo: rgb(74, 38, 12);
            --marrom-principal: rgb(74, 38, 12);
            --marrom-escuro: rgb(120, 74, 25);
            --caramelo: rgb(242, 171, 59);
            --caramelo-medio: rgb(216, 149, 52);
            --caramelo-glow: rgba(242, 171, 59, .25);
            --cream: #fdfaf6;
            --cream-dark: #e8e0d9;
            --fundo-mais-escuro: rgb(50, 25, 8);
            --card-bg: #fff;
            --text-muted: #a99583;
            --checkout-night: #211107;
            --checkout-cream: #fdfaf6;
        }

        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            font-family: Arial, sans-serif;
            background: radial-gradient(ellipse at 50% -20%, #5b3518 0, var(--checkout-night) 55%) !important;
            color: var(--checkout-cream);
        }

        .page-shell {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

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
            color: #fff;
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

        .cart-count {
            min-width: 25px;
            padding: 2px 7px;
            border-radius: 20px;
            background: var(--cafe-profundo);
            color: var(--caramelo);
            text-align: center;
            font-size: 12px;
        }

        .vitrine-hero {
            position: relative;
            overflow: hidden;
            padding: 50px 24px 45px;
            background: var(--marrom-principal);
            color: var(--cream);
        }

        .vitrine-hero-inner {
            position: relative;
            z-index: 1;
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .vitrine-hero h1 {
            margin: 0;
            font-size: clamp(24px, 4vw, 34px);
            font-weight: 400;
        }

        .cart-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 20px;
            border-radius: 10px;
            background: var(--caramelo);
            box-shadow: 0 4px 15px rgba(242, 171, 59, .25);
            color: var(--cafe-profundo);
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            transition: transform .2s ease, background-color .2s ease;
        }

        .cart-btn:hover {
            transform: translateY(-2px);
            background: rgba(255, 255, 255, .08);
            color: #fff;
        }

        .pagina {
            position: relative;
            z-index: 1;
            flex: 1;
            padding-bottom: 60px;
            background: rgb(74, 38, 12);
        }
           .pagina,
            .vitrine-container, .vitrine-hero {
                background: transparent !important;
                color: var(--checkout-cream) !important;
            }

        .vitrine-container {
            position: relative;
            z-index: 1;
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 24px 0;
        }

        .vitrine-section-label {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .vitrine-section-label::after {
            flex: 1;
            height: 1px;
            background: #fff;
            content: "";
        }

        .produtos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(min(100%, 300px), 1fr));
            gap: 28px;
        }

        .produto-card {
            position: relative;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid rgba(74, 38, 12, .07);
            border-radius: 16px;
            background: #E6D4B0;
            box-shadow: 0 6px 20px rgba(74, 38, 12, .08);
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .produto-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(74, 38, 12, .14);
        }

        .produto-img-wrap {
            position: relative;
            height: 240px;
            overflow: hidden;
            background: #f4eee7;
        }

        .produto-img-wrap img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
            transition: transform .35s ease;
        }

        .produto-card:hover .produto-img-wrap img { transform: scale(1.04); }

        .badge-discount {
            position: absolute;
            top: 14px;
            right: 14px;
            padding: 6px 10px;
            border-radius: 20px;
            background: #b3482d;
            color: #fff;
            font-size: 12px;
            font-weight: 700;
        }

        .produto-body {
            flex: 1;
            display: flex;
            flex-direction: column;
            padding: 20px;
        }

        .produto-nome {
            margin: 0 0 12px;
            color: var(--cafe-profundo);
            font-size: 21px;
            font-weight: 700;
        }

        .produto-specs {
            margin-bottom: 10px;
            color: #66564a;
            font-size: 22px;
            line-height: 1.8;
        }

        .produto-stock {
            margin: 0 0 10px;
            font-size: 16px;
            font-weight: 700;
        }

        .text-success { color: #28784a; }
        .text-danger { color: #a8342a; }

        .produto-desc {
            flex: 1;
            margin: 0 0 16px;
            color: #75685d;
            font-size: 22px;
            line-height: 1.6;
        }

        .produto-preco-area {
            display: flex;
            align-items: baseline;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 16px;
        }

        .preco-original {
            color: #8a8179;
            font-size: 17px;
            text-decoration: line-through;
        }

        .preco-atual {
            color: var(--cafe-profundo);
            font-size: 21px;
            font-weight: 700;
        }

        .preco-atual--promo { color: #a8342a; }

        .produto-actions {
            display: flex;
            gap: 10px;
        }

        .qty-input {
            width: 72px;
            text-align: center;
            font-family: Arial, sans-serif;
            font-size: 14px;
            font-weight: 500;
            color: var(--cafe-profundo);
            border: 2px solid #85400c;
            border-radius: 10px;
            background: #E6D4B0;
            padding: 10px 6px;
            transition: all 0.3s ease;
        }
        .qty-input::-webkit-inner-spin-button,
        .qty-input::-webkit-outer-spin-button { -webkit-appearance: none; }

        .qty-input:focus {
            outline: none;
            border-color: var(--caramelo);
            box-shadow: 0 0 0 4px var(--caramelo-glow);
            background: #fff;
        }

        .btn-comprar {
            flex: 1;
            min-height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 12px;
            border: 0;
            border-radius: 8px;
            background: #8f5d20;
            color: #fff;
            font-weight: 700;
            cursor: pointer;
            transition: background-color .2s ease;
        }

        .btn-comprar:hover { background: var(--cafe-profundo); }
        .btn-comprar:disabled { opacity: .55; cursor: not-allowed; }

        .vitrine-empty {
            padding: 60px 20px;
            border: 1px dashed #d8cabb;
            border-radius: 16px;
            background: #fff;
            text-align: center;
        }

        .icon-empty { margin-bottom: 12px; font-size: 40px; }
        .vitrine-empty h3 { margin: 0 0 8px; color: var(--cafe-profundo); }
        .vitrine-empty p { margin: 0; color: #75685d; }
        .rodape { margin-top: auto; }

        @media (max-width: 600px) {
            .cabecalho nav { padding: 10px 16px; }
            .menu-navegacao { align-items: flex-start; flex-direction: column; }
            .menu-botoes { justify-content: flex-start; }
            .vitrine-hero { padding: 36px 18px; }
            .vitrine-hero-inner { align-items: flex-start; flex-direction: column; }
            .vitrine-container { padding: 30px 16px 0; }
            .produtos-grid { grid-template-columns: 1fr; gap: 20px; }
            .produto-img-wrap { height: 210px; }
            .produto-actions { flex-direction: column; }
            .qty-input { width: 100%; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }

   
        .rodape {
            background: #321908;
            color: #fdfaf6;
            border-top: 4px solid #8f5d20;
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

        .rodape-link-item:hover {
            color: var(--caramelo);
            transform: translateX(4px);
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
    </style>
</head>
<body>
<div class="page-shell">
    <?php include_once __DIR__ . '/../Cabecalho&UL/UL.php'; ?>

    <section class="vitrine-hero" aria-labelledby="vitrine-title">
        <div class="vitrine-hero-inner">
            <h1 id="vitrine-title">☕ Vitrine de Produtos</h1>
            <a class="cart-btn" href="cart.php">
                <span aria-hidden="true">🛒</span>
                Carrinho
                <span class="cart-count" id="hero-cart-count"><?= (int)$cartCount ?></span>
            </a>
        </div>
    </section>

    <main class="pagina">
        <div class="vitrine-container">
            <?php if (isset($_GET['conta_excluida'])): ?>
                <p class="alert alert-success" role="status">Sua conta foi excluída com sucesso.</p>
            <?php endif; ?>
            <div class="vitrine-section-label">Nossos produtos</div>

            <?php if (empty($produtos)): ?>
                <div class="vitrine-empty">
                    <div class="icon-empty" aria-hidden="true">☕</div>
                    <h3>Nenhum produto encontrado</h3>
                    <p>Em breve novidades aqui na vitrine.</p>
                </div>
            <?php else: ?>
                <div class="produtos-grid">
                    <?php foreach ($produtos as $p):
                        $onSale = (bool)$p['status_promocao'] && $p['preco_promocional'] > 0;
                        $discount = $onSale && $p['preco_normal'] > 0
                            ? round(100 - ($p['preco_promocional'] / $p['preco_normal'] * 100))
                            : 0;
                        $estoque = max(0, (int)$p['estoque']);
                        $img = 'https://images.unsplash.com/photo-1511920170033-f8396924c348?auto=format&fit=crop&w=800&q=60';
                        $campoImagem = $p['imagem_url'] ?? $p['imagem'] ?? '';

                        if (!empty($campoImagem)) {
                            $imagemFormatada = str_replace('\\', '/', trim($campoImagem));
                            if (preg_match('/^https?:\/\//i', $imagemFormatada)) {
                                $img = $imagemFormatada;
                            } else {
                                $imagemRelativa = ltrim($imagemFormatada, '/');
                                $imagemLocal = __DIR__ . '/../../../' . $imagemRelativa;
                                if (is_file($imagemLocal)) {
                                    $img = '../../../' . $imagemRelativa;
                                }
                            }
                        }
                    ?>
                        <article class="produto-card">
                            <div class="produto-img-wrap">
                                <img src="<?= htmlspecialchars($img, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($p['nome'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
                                <?php if ($onSale): ?>
                                    <span class="badge-discount">-<?= (int)$discount ?>% OFF</span>
                                <?php endif; ?>
                            </div>
                            <div class="produto-body">
                                <h2 class="produto-nome"><?= htmlspecialchars($p['nome'], ENT_QUOTES, 'UTF-8') ?></h2>
                                <div class="produto-specs">
                                    <strong>Marca:</strong> <?= htmlspecialchars($p['marca'] ?: '-', ENT_QUOTES, 'UTF-8') ?><br>
                                    <strong>Modelo:</strong> <?= htmlspecialchars($p['modelo'] ?: '-', ENT_QUOTES, 'UTF-8') ?><br>
                                    <strong>Capacidade:</strong> <?= htmlspecialchars($p['capacidade'] ?: '-', ENT_QUOTES, 'UTF-8') ?><br>
                                    <strong>Cor/Tipo:</strong> <?= htmlspecialchars($p['cor'] ?: '-', ENT_QUOTES, 'UTF-8') ?>
                                </div>
                                <p class="produto-stock <?= $estoque > 0 ? 'text-success' : 'text-danger' ?>">
                                    <?= $estoque > 0 ? ($estoque === 1 ? 'Resta 1 unidade' : 'Restam ' . $estoque . ' unidades') : 'Produto esgotado' ?>
                                </p>
                                <p class="produto-desc"><?= htmlspecialchars($p['descricao'] ?: 'Sem descrição adicional.', ENT_QUOTES, 'UTF-8') ?></p>
                                <div class="produto-preco-area">
                                    <?php if ($onSale): ?>
                                        <span class="preco-original">R$ <?= number_format($p['preco_normal'], 2, ',', '.') ?></span>
                                        <span class="preco-atual preco-atual--promo">R$ <?= number_format($p['preco_promocional'], 2, ',', '.') ?></span>
                                    <?php else: ?>
                                        <span class="preco-atual">R$ <?= number_format($p['preco_normal'], 2, ',', '.') ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="produto-actions">
                                    <input type="number" id="qty-<?= (int)$p['id'] ?>" class="qty-input" value="1" min="1" max="<?= $estoque ?>" step="1" inputmode="numeric" aria-label="Quantidade de <?= htmlspecialchars($p['nome'], ENT_QUOTES, 'UTF-8') ?>" <?= $estoque === 0 ? 'disabled' : '' ?>>
                                    <button class="btn-comprar" type="button" onclick="addToCart(<?= (int)$p['id'] ?>)" <?= $estoque === 0 ? 'disabled' : '' ?>>
                                        Adicionar ao Carrinho
                                    </button>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>


</div>
<?php include_once __DIR__ . '/../Cabecalho&UL/Rodape.php'; ?>
<script>
async function addToCart(id) {
    const quantityInput = document.getElementById('qty-' + id);
    const quantity = Math.max(1, parseInt(quantityInput.value, 10) || 1);
    const form = new FormData();
    form.append('id', id);
    form.append('qty', quantity);

    try {
        const response = await fetch('../../Processos/add_to_cart_ajax.php', {
            method: 'POST',
            body: form
        });
        const data = await response.json();

        if (!response.ok || !data.ok) {
            alert(data.message || 'Não foi possível adicionar o produto ao carrinho.');
            return;
        }

        window.location.reload();
    } catch (error) {
        alert('Ocorreu um erro ao adicionar o produto. Tente novamente.');
    }
}
</script>
</body>
</html>
