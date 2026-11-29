<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sobre nós | Prime Coffee</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/ProgramaTCC/css/estilo.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/estilo.css') ?>">
</head>
<body class="cart-theme-page">
<?php include __DIR__ . '/../Cabecalho&UL/UL.php'; ?>
<main class="pagina cart-container">
    <section class="story-hero">
        <p class="cart-eyebrow">Nossa história</p>
        <h1>Um bom café aproxima as pessoas.</h1>
        <p>A Prime Coffee nasceu em Tubarão da vontade de criar um lugar acolhedor para as pausas do dia. Cada bebida e cada atendimento são preparados com cuidado para que nossos clientes se sintam em casa.</p>
    </section>
    <div class="story-grid">
        <section class="cart-theme-card cart-theme-card-body story-card">
            <h2>Missão</h2>
            <p>Servir cafés e momentos de qualidade com hospitalidade, atenção aos detalhes e respeito por quem faz parte da nossa comunidade.</p>
        </section>
        <section class="cart-theme-card cart-theme-card-body story-card">
            <h2>Visão</h2>
            <p>Ser um ponto de encontro querido em Tubarão, reconhecido pela qualidade dos produtos e por tornar cada visita uma experiência agradável.</p>
        </section>
        <section class="cart-theme-card cart-theme-card-body story-card">
            <h2>Valores</h2>
            <p>Guiamos nosso trabalho pelo cuidado, honestidade e compromisso com clientes, equipe e fornecedores locais.</p>
            <div class="values"><span class="value">Qualidade</span><span class="value">Hospitalidade</span><span class="value">Respeito</span><span class="value">Comunidade</span></div>
        </section>
        <section class="cart-theme-card cart-theme-card-body story-card">
            <h2>O cuidado em cada detalhe</h2>
            <p>Selecionamos ingredientes com atenção, preparamos cada pedido com capricho e buscamos oferecer um atendimento próximo — na cafeteria e em cada entrega.</p>
        </section>
    </div>
</main>
<?php include __DIR__ . '/../Cabecalho&UL/Rodape.php'; ?>
</body>
</html>
