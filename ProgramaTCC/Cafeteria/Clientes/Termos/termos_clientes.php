<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Termos de Uso - Clientes | Prime Coffee</title>
    <link rel="stylesheet" href="/ProgramaTCC/css/estilo.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/estilo.css') ?>">
    <link rel="stylesheet" href="/ProgramaTCC/css/page_animation.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/page_animation.css') ?>">
</head>
<body class="termos-page" style="background: rgb(74, 38, 12);">
    <main class="termos-main">
        <article class="termos-card" style="border-radius: 20px;">
            <header class="termos-topo">
                <div>
                    <h1>Termos de Uso - Clientes</h1>
                    <p class="termos-data">Última atualização: <?= date('d/m/Y') ?></p>
                </div>
                <a class="termos-voltar" href="/ProgramaTCC/Cafeteria/Clientes/Home/public/cadastro_cliente.php">Voltar ao cadastro</a>
            </header>

            <div class="termos-conteudo">
                <p>Estes termos regulam a criação e o uso de uma conta e dos recursos digitais da Prime Coffee. Ao criar uma conta ou utilizar esses recursos, o cliente declara que leu e compreendeu as condições abaixo.</p>

                <h2>1. Conta e informações fornecidas</h2>
                <p>O cliente deve fornecer informações corretas e mantê-las atualizadas. Os dados solicitados no cadastro, como nome, e-mail, telefone, CPF e endereço, são utilizados para identificar a conta, permitir o atendimento e viabilizar as funcionalidades e pedidos realizados no sistema. A foto de perfil é opcional.</p>
                <p>O cliente é responsável por manter suas credenciais em sigilo e por atividades realizadas em sua conta. Em caso de suspeita de uso indevido, deve comunicar a cafeteria pelos canais oficiais de atendimento.</p>

                <h2>2. Pedidos e uso do sistema</h2>
                <p>O sistema deve ser utilizado de forma lícita e conforme sua finalidade. O cliente deve revisar os itens, valores e dados de entrega antes de confirmar um pedido e não deve tentar interferir no funcionamento, na segurança ou nos dados de outras contas.</p>

                <h2>3. Privacidade e proteção de dados</h2>
                <p>Os dados pessoais são tratados de acordo com a Lei Geral de Proteção de Dados Pessoais (Lei nº 13.709/2018 - LGPD), para finalidades relacionadas à conta, ao atendimento e à execução dos pedidos, além do cumprimento de obrigações legais aplicáveis. O acesso deve ser limitado às pessoas e prestadores que necessitem das informações para essas finalidades ou quando houver obrigação legal.</p>
                <p>O titular pode solicitar informações sobre o tratamento de seus dados e exercer os direitos previstos na LGPD pelos canais oficiais disponibilizados pela cafeteria. Solicitações de exclusão podem estar sujeitas à conservação de dados exigida por lei ou necessária ao exercício regular de direitos.</p>

                <h2>4. Segurança e responsabilidade</h2>
                <p>O cliente deve manter seus dados cadastrais atualizados, proteger sua senha e informar a cafeteria se identificar acesso ou atividade que não reconheça. O uso do sistema para fraude, violação de direitos de terceiros ou atividade ilegal poderá resultar em restrição da conta e adoção das medidas cabíveis.</p>

                <h2>5. Alterações destes termos</h2>
                <p>Estes termos podem ser atualizados quando houver mudanças no sistema ou nas obrigações aplicáveis. A versão vigente ficará disponível nesta página.</p>
            </div>
        </article>
    </main>
    <?php include_once __DIR__ . '/../../Funcionarios/DIR_HOME/Rodape.php'; ?>
</body>
</html>