<?php
require_once __DIR__ . '/../../sql/conecta.php';
$categories = $conn->query('SELECT id, nome, ativo FROM categorias ORDER BY ordem ASC, id ASC')->fetchAll(PDO::FETCH_ASSOC);
$id = (int)($_GET['id'] ?? 0);
if(!$id) die('ID faltando');
$stmt = $conn->prepare("SELECT * FROM produtos WHERE id=?");
$stmt->execute([$id]);
$r = $stmt->fetch();
if(!$r) die('Produto não encontrado');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prime Coffee — Editar Produto #<?= $r['id'] ?></title>
    <style>
        :root {
            --cafe-profundo: rgb(74, 38, 12);
            --marrom-principal: rgb(143, 93, 32);
            --marrom-escuro: rgb(120, 74, 25);
            --caramelo: rgb(242, 171, 59);
            --caramelo-glow: rgba(242, 171, 59, 0.25);
            --cream: #fdfaf6;
            --cream-dark: #e8e0d9;
            --text-muted: #8a7e75;
            --fundo-mais-escuro: rgb(50, 25, 8);
            --card-bg: #ffffff;
            --grain-opacity: 0.035;
        }

        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }

        body {
            font-family: Arial, sans-serif;
            background-color: rgb(120, 74, 25);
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
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='1'/%3E%3C/svg%3E");
            opacity: var(--grain-opacity);
            pointer-events: none;
            z-index: 9999;
        }

        body::after {
            content: '';
            position: fixed;
            top: 15%;
            left: -6%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(242,171,59,0.05) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        /* =========================================
           PAGE LAYOUT
           ========================================= */
        .pagina {
            flex: 1;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding: 48px 24px 60px;
            position: relative;
            z-index: 1;
        }

        .pagina::before {
            content: '';
            position: absolute;
            top: 60px;
            right: 2%;
            width: 240px;
            height: 240px;
            background: radial-gradient(ellipse, rgba(143,93,32,0.05) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
            animation: float 9s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); }
            50%      { transform: translateY(-16px) scale(1.04); }
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(25px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .editar-wrapper {
            width: 100%;
            max-width: 720px;
            animation: fadeUp 0.7s ease forwards;
        }

        /* ── Card ── */
        .editar-card {
            width: 100%;
            background: var(--card-bg);
            border-radius: 16px;
            overflow: hidden;
            box-shadow:
                0 1px 3px rgba(74,38,12,0.04),
                0 8px 30px rgba(74,38,12,0.08),
                0 30px 60px rgba(74,38,12,0.05);
            transition: transform 0.4s cubic-bezier(0.22,1,0.36,1), box-shadow 0.4s ease;
        }

        .editar-card:hover {
            transform: translateY(-3px);
            box-shadow:
                0 1px 3px rgba(74,38,12,0.04),
                0 12px 40px rgba(74,38,12,0.1),
                0 40px 80px rgba(74,38,12,0.07);
        }

        /* ── Card Header ── */
        .editar-header {
            background: #603813;
            padding: 28px 32px;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .editar-header-icon {
            width: 44px;
            height: 44px;
            background: linear-gradient(135deg, var(--marrom-principal), var(--caramelo));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(242,171,59,0.25);
            flex-shrink: 0;
        }

        .editar-header-icon svg {
            width: 22px;
            height: 22px;
            fill: white;
        }

        .editar-header h1 {
            font-family: Arial, sans-serif;
            font-size: 22px;
            font-weight: 400;
            color: var(--cream);
        }

        .editar-header .produto-id {
            font-family: Arial, sans-serif;
            font-size: 13px;
            color: var(--caramelo);
            margin-left: auto;
            background: rgba(242,171,59,0.12);
            padding: 4px 12px;
            border-radius: 20px;
        }

        /* ── Card Body ── */
        .editar-body {
            padding: 36px 32px 32px;
        }

        /* ── Section titles ── */
        .section-title {
            font-family: Arial, sans-serif;
            font-size: 11px;
            font-weight: 500;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--cream-dark);
        }

        /* ── Form fields ── */
        .campo {
            margin-bottom: 20px;
        }

        .campo label {
            display: block;
            color: var(--marrom-principal);
            font-family: Arial, sans-serif;
            font-weight: 500;
            font-size: 12px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .campo input[type="text"],
        .campo input[type="number"],
        .campo textarea {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid var(--cream-dark);
            border-radius: 10px;
            background-color: #fefdfb;
            color: var(--cafe-profundo);
            font-family: Arial, sans-serif;
            font-size: 15px;
            transition: all 0.3s cubic-bezier(0.22,1,0.36,1);
            resize: vertical;
        }

        .campo textarea {
            min-height: 100px;
            line-height: 1.6;
        }

        .campo input:focus,
        .campo textarea:focus {
            outline: none;
            border-color: var(--caramelo);
            box-shadow: 0 0 0 4px var(--caramelo-glow);
            background-color: #ffffff;
        }

        .campo input:hover:not(:focus),
        .campo textarea:hover:not(:focus) {
            border-color: #d5cdc5;
        }

        /* Row of two fields */
        .campo-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        /* ── File input ── */
        .campo-file-wrap {
            position: relative;
        }

        .campo-file-input {
            width: 100%;
            padding: 14px 16px;
            border: 2px dashed var(--cream-dark);
            border-radius: 10px;
            background-color: #fefdfb;
            color: var(--cafe-profundo);
            font-family: Arial, sans-serif;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .campo-file-input:hover {
            border-color: var(--caramelo);
            background: rgba(242,171,59,0.03);
        }

        .campo-file-hint {
            font-family: Arial, sans-serif;
            font-size: 10px;
            color: var(--text-muted);
            margin-top: 6px;
            letter-spacing: 0.3px;
        }

        /* ── Current image preview ── */
        .img-atual {
            margin-top: 16px;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .img-atual-label {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .img-preview {
            width: 100px;
            height: 100px;
            border-radius: 12px;
            object-fit: cover;
            border: 3px solid var(--cream-dark);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .img-preview:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(74,38,12,0.12);
        }

        /* ── Toggle switch ── */
        .toggle-wrap {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px 20px;
            background: rgba(242,171,59,0.05);
            border: 2px solid rgba(242,171,59,0.15);
            border-radius: 12px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        .toggle-wrap:hover {
            border-color: rgba(242,171,59,0.3);
            background: rgba(242,171,59,0.08);
        }

        .toggle-switch {
            position: relative;
            width: 48px;
            height: 26px;
            flex-shrink: 0;
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
            position: absolute;
        }

        .toggle-slider {
            position: absolute;
            cursor: pointer;
            inset: 0;
            background: var(--cream-dark);
            border-radius: 26px;
            transition: all 0.35s cubic-bezier(0.22,1,0.36,1);
        }

        .toggle-slider::before {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            left: 3px;
            bottom: 3px;
            background: #fff;
            border-radius: 50%;
            transition: all 0.35s cubic-bezier(0.22,1,0.36,1);
            box-shadow: 0 1px 4px rgba(0,0,0,0.15);
        }

        .toggle-switch input:checked + .toggle-slider {
            background: linear-gradient(135deg, var(--marrom-principal), var(--caramelo));
        }

        .toggle-switch input:checked + .toggle-slider::before {
            transform: translateX(22px);
        }

        .toggle-switch input:focus + .toggle-slider {
            box-shadow: 0 0 0 4px var(--caramelo-glow);
        }

        .toggle-label {
            font-weight: 600;
            font-size: 14px;
            color: var(--marrom-escuro);
            line-height: 1.4;
        }

        .toggle-label small {
            display: block;
            font-weight: 400;
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        /* ── Buttons ── */
        .editar-botoes {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 32px;
            padding-top: 24px;
            border-top: 2px solid var(--cream-dark);
        }

        .btn-cancelar {
            padding: 12px 28px;
            background: transparent;
            color: var(--text-muted);
            border: 2px solid var(--cream-dark);
            border-radius: 10px;
            font-family: Arial, sans-serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-cancelar:hover {
            border-color: #c9a0a0;
            color: #a05050;
            background: rgba(160,80,80,0.04);
        }

        .btn-salvar {
            padding: 12px 32px;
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

        .btn-salvar::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, transparent 0%, rgba(255,255,255,0.1) 100%);
            opacity: 0;
            transition: opacity 0.35s ease;
        }

        .btn-salvar:hover {
            background: linear-gradient(135deg, rgb(160,108,40) 0%, var(--caramelo) 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(143,93,32,0.3);
        }

        .btn-salvar:hover::before { opacity: 1; }
        .btn-salvar:active { transform: translateY(0); }

        /* =========================================
           RESPONSIVE
           ========================================= */
        @media (max-width: 768px) {
            .pagina { padding: 32px 16px 48px; }
            .editar-header { padding: 22px 20px; }
            .editar-header h1 { font-size: 18px; }
            .editar-body { padding: 28px 20px 24px; }

            .campo-row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .img-atual {
                flex-direction: column;
                align-items: flex-start;
            }

            .editar-botoes {
                flex-direction: column-reverse;
            }

            .btn-cancelar,
            .btn-salvar { width: 100%; text-align: center; justify-content: center; }
        }

        @media (max-width: 480px) {
            .editar-header-icon { width: 38px; height: 38px; }
            .editar-header-icon svg { width: 18px; height: 18px; }
            .editar-header h1 { font-size: 16px; }

            .campo input[type="text"],
            .campo input[type="number"],
            .campo textarea {
                padding: 12px 14px;
                font-size: 14px;
            }
        }
    </style>
    <link rel="stylesheet" href="/ProgramaTCC/css/page_animation.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/page_animation.css') ?>">
    <link rel="stylesheet" href="/ProgramaTCC/css/employee_product_links.css">
</head>
<body  style="background: rgb(74, 38, 12);">

    <main class="pagina">
        <div class="editar-wrapper">
            <div class="editar-card">

                <!-- HEADER -->
                <div class="editar-header">
                    <div class="editar-header-icon">
                        <svg viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                    </div>
                    <h1>Editar Produto</h1>
                    <span class="produto-id">id do produto: <?= $r['id'] ?></span>
                </div>

                <!-- BODY -->
                <div class="editar-body">
                    <form action="save.php" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="update">
                        <input type="hidden" name="id" value="<?= $r['id'] ?>">

                        <!-- SEÇÃO: Informações Básicas -->
                        <div class="section-title">Informações do Produto</div>

                        <div class="campo">
                            <label for="nome">Nome do Produto</label>
                            <input type="text" name="nome" id="nome"
                                   value="<?= htmlspecialchars($r['nome']) ?>"
                                   placeholder="Ex: Café Especial Grão"
                                   required>
                        </div>

                        <div class="campo-row">
                            <div class="campo">
                                <label for="marca">Marca</label>
                                <input type="text" name="marca" id="marca"
                                       value="<?= htmlspecialchars($r['marca']) ?>"
                                       placeholder="Ex: Prime Coffee">
                            </div>
                            <div class="campo">
                                <label for="modelo">Modelo</label>
                                <input type="text" name="modelo" id="modelo"
                                       value="<?= htmlspecialchars($r['modelo']) ?>"
                                       placeholder="Ex: Premium">
                            </div>
                        </div>

                        <div class="campo-row">
                            <div class="campo">
                                <label for="cor">Cor / Tonalidade</label>
                                <input type="text" name="cor" id="cor"
                                       value="<?= htmlspecialchars($r['cor']) ?>"
                                       placeholder="Ex: Escuro">
                            </div>
                            <div class="campo">
                                <label for="capacidade">Capacidade / Tamanho</label>
                                <input type="text" name="capacidade" id="capacidade"
                                       value="<?= htmlspecialchars($r['capacidade']) ?>"
                                       placeholder="Ex: 500g">
                            </div>
                        </div>

                        <div class="campo">
                            <label for="estoque">Estoque disponível</label>
                            <input type="number" name="estoque" id="estoque"
                               value="<?= $r['estoque'] === null ? '' : (int) $r['estoque'] ?>" min="0" step="1" inputmode="numeric" max="999999999" required>
                        </div>

                        <div class="toggle-wrap">
                            <label class="toggle-switch">
                                <input type="checkbox" name="estoque_indefinido" id="estoque_indefinido"
                                       <?= $r['estoque'] === null ? 'checked' : '' ?>>
                                <span class="toggle-slider"></span>
                            </label>
                            <div class="toggle-label">
                                <label for="estoque_indefinido">Quantidade / estoque indefinido</label>
                                <small>O produto será exibido como preparado na hora, sem saldo numérico.</small>
                            </div>
                        </div>

                        <div class="campo">
                            <label for="categoria_id">Categoria</label>
                            <select name="categoria_id" id="categoria_id" required>
                                <option value="">Selecione uma categoria</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= (int) $category['id'] ?>"
                                        <?= (int) $r['categoria_id'] === (int) $category['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($category['nome'] . ((int) $category['ativo'] === 1 ? '' : ' (inativa)'), ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- SEÇÃO: Preços -->
                        <div class="section-title">Preços e Promoção</div>

                        <div class="campo-row">
                            <div class="campo">
                                <label for="preco_normal">Preço Normal (R$)</label>
                                <input type="number" name="preco_normal" id="preco_normal"
                                       value="<?= htmlspecialchars($r['preco_normal']) ?>"
                                       step="0.01" min="0"
                                       placeholder="0,00"
                                       required>
                            </div>
                            <div class="campo">
                                <label for="preco_promocional">Preço Promocional (R$)</label>
                                <input type="number" name="preco_promocional" id="preco_promocional"
                                       value="<?= htmlspecialchars($r['preco_promocional']) ?>"
                                       step="0.01" min="0"
                                       placeholder="0,00">
                            </div>
                        </div>

                        <div class="toggle-wrap">
                            <label class="toggle-switch">
                                <input type="checkbox" name="status_promocao" id="promo"
                                       <?= $r['status_promocao'] ? 'checked' : '' ?>>
                                <span class="toggle-slider"></span>
                            </label>
                            <div class="toggle-label">
                                <label for="promo">Ativar oferta promocional</label>
                                <small>Este item aparecerá na seção de Ofertas da vitrine</small>
                            </div>
                        </div>

                        <!-- SEÇÃO: Imagem -->
                        <div class="section-title">Imagem do Produto</div>

                        <div class="campo">
                            <label for="imagem">Alterar Imagem</label>
                            <input type="file" name="imagem" id="imagem" class="campo-file-input"
                                   accept="image/*">
                            <span class="campo-file-hint">Formatos aceitos: JPG, PNG, WEBP</span>

                            <?php if($r['imagem_url']): ?>
                                <div class="img-atual">
                                    <span class="img-atual-label">Imagem atual:</span>
                                    <img src="../<?= htmlspecialchars($r['imagem_url']) ?>"
                                         class="img-preview"
                                         alt="Imagem atual do produto">
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- SEÇÃO: Descrição -->
                        <div class="section-title">Descrição</div>

                        <div class="campo">
                            <label for="descricao">Descrição Detalhada</label>
                            <textarea name="descricao" id="descricao"
                                      placeholder="Descreva o produto, suas características e diferenciais..."><?= htmlspecialchars($r['descricao']) ?></textarea>
                        </div>

                        <!-- BOTÕES -->
                        <div class="editar-botoes">
                            <a href="index.php" class="btn-cancelar">Cancelar</a>
                            <button type="submit" class="btn-salvar">Salvar Alterações</button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </main>

<script>
const stockIndefinite = document.getElementById('estoque_indefinido');
const stockInput = document.getElementById('estoque');
let lastStockValue = stockInput.value;

function syncStockInput() {
    if (stockIndefinite.checked) {
        if (!stockInput.disabled && stockInput.value !== '') {
            lastStockValue = stockInput.value;
        }
        stockInput.value = '';
        stockInput.disabled = true;
        return;
    }

    stockInput.disabled = false;
    if (stockInput.value === '' && lastStockValue !== '') {
        stockInput.value = lastStockValue;
    }
}

stockIndefinite.addEventListener('change', syncStockInput);
stockInput.addEventListener('input', () => {
    if (!stockIndefinite.checked && stockInput.value !== '') {
        lastStockValue = stockInput.value;
    }
});
syncStockInput();
</script>
</body>
</html>