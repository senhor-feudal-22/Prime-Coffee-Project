<?php
$publicUrl = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
$scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$cafeteriaPosition = strpos($scriptPath, '/Cafeteria');
$cafeteriaUrl = $cafeteriaPosition === false ? '' : substr($scriptPath, 0, $cafeteriaPosition + strlen('/Cafeteria'));
?>
<footer class="rodape">
    <div class="rodape-container">
        <div class="rodape-div">
            <h2>Sobre Nós</h2>
            <p>Prime Coffee — cafés especiais, bons momentos e atendimento acolhedor.</p>
        </div>
        <div class="rodape-div">
            <h2>Localização</h2>
            <p>R. Júlio Boppré, 1280<br>Tubarão — SC<br>CEP: 88701-510</p>
        </div>
        <div class="rodape-link">
            <h2>Links Rápidos</h2>
            <a href="<?= htmlspecialchars($publicUrl . '/index.php', ENT_QUOTES, 'UTF-8') ?>" class="rodape-link-item">Vitrine</a>
            <a href="<?= htmlspecialchars($publicUrl . '/sobre_nos.php', ENT_QUOTES, 'UTF-8') ?>" class="rodape-link-item">Sobre nós</a>
            <a href="<?= htmlspecialchars($publicUrl . '/suporte.php', ENT_QUOTES, 'UTF-8') ?>" class="rodape-link-item">Suporte</a>
        </div>
        <div class="rodape-patrocinadores">
            <h2>Patrocínio &amp; apoio</h2>
            <img src="<?= htmlspecialchars($cafeteriaUrl . '/img/logo-unigrande.png', ENT_QUOTES, 'UTF-8') ?>" alt="Centro Universitário UNIGRANDE">
        </div>
    </div>
    <div class="rodape-bottom">
        &copy; <?= date('Y') ?> Prime Coffee. Todos os direitos reservados.
    </div>
</footer>
<style>
    .rodape {
        margin-top: auto;
        width: 100%;
        position: relative;
        z-index: 1;
        background: #321908;
        color: #fdfaf6;
        border-top: 4px solid #8f5d20;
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
    .rodape-link h2,
    .rodape-patrocinadores h2 {
        color: #f2ab3b;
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
    .rodape-link h2::after,
    .rodape-patrocinadores h2::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 30px;
        height: 2px;
        background: #f2ab3b;
        border-radius: 2px;
    }

    .rodape-div p {
        font-size: 20px;
        line-height: 1.7;
        color: #c9bfb5;
    }

    .rodape-link { display: flex; flex-direction: column; }

    .rodape-patrocinadores img {
        display: block;
        width: min(150px, 100%);
        aspect-ratio: 1;
        padding: 8px;
        border: 1px solid rgba(255, 255, 255, .22);
        border-radius: 16px;
        background: #fff;
        object-fit: contain;
        box-shadow: 0 8px 20px rgba(0, 0, 0, .2);
    }

    .rodape-link-item {
        color: #c9bfb5;
        text-decoration: none;
        font-size: 20px;
        margin-bottom: 14px;
        transition: all .3s cubic-bezier(.22, 1, .36, 1);
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .rodape-link-item:hover {
        color: #f2ab3b;
        transform: translateX(4px);
    }

    .rodape-link-item::before { content: none !important; }

    .rodape-bottom {
        background-color: rgba(0, 0, 0, .25);
        text-align: center;
        padding: 16px 20px;
        font-family: Arial, sans-serif;
        font-size: 17px;
        color: #8a7e75;
        letter-spacing: .3px;
    }

    @media (max-width: 600px) {
        .rodape-container {
            grid-template-columns: 1fr;
            gap: 24px;
            padding: 32px 20px;
        }
        .rodape-patrocinadores img { width: 124px; }
    }
</style>
