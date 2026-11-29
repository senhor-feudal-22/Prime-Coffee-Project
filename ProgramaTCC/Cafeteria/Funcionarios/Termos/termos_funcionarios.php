<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Termos de Uso - Funcionários | Prime Coffee</title>
    <link rel="stylesheet" href="/ProgramaTCC/css/page_animation.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/page_animation.css') ?>">
    <link rel="stylesheet" href="/ProgramaTCC/css/employee_product_links.css">
</head>
<body class="termos-page" style="margin: auto; background: rgb(74, 38, 12);">
<div style="margin: 40px;"></div>
<?php include_once __DIR__ . '/../DIR_HOME/UL_GRAFICO.php'; ?>

    <main class="termos-main">
        <article class="termos-card" style="border-radius: 10px">
            <header class="termos-topo">
                <div>
                    <h1>Termos de Uso - Funcionários</h1>
                    <p class="termos-data">Última atualização: <?= date('d/m/Y') ?></p>
                </div>
                <a class="termos-voltar" href="/ProgramaTCC/Cafeteria/Funcionarios/Home/RegistreFunci.php" style="border-radius: 14px">Voltar</a>
            </header>

            <div class="termos-conteudo">
                <p>Estes termos estabelecem as regras para acesso e uso do sistema interno da Prime Coffee. Ao utilizar o sistema, o funcionário declara que leu e compreendeu as condições abaixo.</p>

                <h2>1. Acesso e credenciais</h2>
                <ul>
                    <li>Use sua conta exclusivamente para executar atividades autorizadas de acordo com seu cargo.</li>
                    <li>Mantenha senha e demais credenciais em sigilo. Não compartilhe sua conta nem permita que terceiros a utilizem.</li>
                    <li>Encerre a sessão ao terminar o uso, especialmente em dispositivos compartilhados, e comunique imediatamente qualquer suspeita de acesso indevido.</li>
                </ul>

                <h2>2. Conduta e uso aceitável</h2>
                <ul>
                    <li>Utilize pedidos, cadastros, relatórios e demais recursos somente para finalidades profissionais legítimas.</li>
                    <li>Não consulte, altere, copie ou exclua informações sem autorização relacionada às suas atribuições.</li>
                    <li>Atue com respeito e profissionalismo no atendimento a clientes e colegas. É vedado usar o sistema para fraude, assédio, discriminação ou qualquer atividade ilícita.</li>
                </ul>

                <h2>3. Confidencialidade e dados pessoais</h2>
                <p>Informações de clientes, colegas, pedidos e operações da cafeteria devem ser tratadas como confidenciais. O funcionário deve acessá-las apenas quando necessário ao trabalho e não pode divulgá-las ou mantê-las fora dos canais autorizados.</p>

                <h2>4. Responsabilidades</h2>
                <p>O funcionário é responsável pelas ações realizadas com sua conta e deve informar à gerência sobre erros, vulnerabilidades, perda de credenciais ou incidentes envolvendo dados. Acesso ou uso em desacordo com estes termos poderá ser suspenso e encaminhado para avaliação interna, sem prejuízo das medidas cabíveis.</p>

                <h2>5. Atualizações</h2>
                <p>Estes termos podem ser atualizados para refletir mudanças nas rotinas ou no sistema. A versão vigente ficará disponível nesta página.</p>
            </div>
        </article>
    </main>
    <?php include_once __DIR__ . '/../DIR_HOME/Rodape.php'; ?>
</body>
</html>