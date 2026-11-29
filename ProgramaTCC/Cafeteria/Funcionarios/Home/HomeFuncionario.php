<?php
session_start();
$cargoAtual = strtolower(trim((string) ($_SESSION['cargo'] ?? '')));
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header("Location: RegistreFunci.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Prime Coffee</title>
    <link rel="stylesheet" href="/ProgramaTCC/css/estilo.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/estilo.css') ?>">
    
<style>
    
        .dashboard-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 20px;
        }
        .welcome-box {
            background: linear-gradient(rgb(100, 60, 20));
            color: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            text-align: center;
        }
        .welcome-box h2 {
            margin: 0 0 10px 0;
            font-size: 28px;
        }
        .welcome-box p {
            color: white;
            margin: 0;
            font-size: 16px;
        }
        .info-user {
            background: rgba(255, 255, 255, 0.9);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid rgb(143, 93, 32);
        }
        .info-user span {
            font-weight: bold;
            color: rgb(143, 93, 32);
        }

        /* ===== MENU CATEGORIZADO ===== */
        .menu-section-title {
            margin: 0 0 22px;
            color: #fff;
            font-size: 22px;
            font-weight: 600;
            letter-spacing: 0;
            text-align: center;
        }

        .menu-categories {
            display: grid;
            grid-template-columns: repeat(3, minmax(220px, 1fr));
            gap: 24px;
            align-items: start;
        }

        .menu-category {
            min-width: 0;
        }

        .menu-category-title {
            margin: 0 0 12px;
            color: rgba(255, 255, 255, 0.86);
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-align: left;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            align-items: stretch;
        }

        .menu-category--manager .menu-grid {
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        }

        .menu-card {
            
            position: relative;
            overflow: hidden;
            width: 100%;
            min-width: 220px;
            height: 170px;
            min-height: 170px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 22px 18px;
            background: #fffdf9;
            border: 1px solid rgba(71, 51, 26, 0.22);
            border-radius: 12px;
            text-align: center;
            text-decoration: none;
            color: #4a260c;
            transition: transform 220ms ease, border-color 220ms ease, background-color 220ms ease;
            animation: fadeUp 0.5s ease forwards;
            opacity: 0;
            box-sizing: border-box;
            
        }

        .menu-card::before {
            content: '';
            position: absolute;
            inset: 0 auto 0 0;
            width: 5px;
            background: rgb(146, 71, 17);
            transition: width 220ms ease, background-color 220ms ease;
        }

        .menu-card:nth-child(1) { animation-delay: 0.0s; }
        .menu-card:nth-child(2) { animation-delay: 0.1s; }
        .menu-card:nth-child(3) { animation-delay: 0.2s; }
        .menu-card:nth-child(4) { animation-delay: 0.3s; }
        .menu-card:nth-child(5) { animation-delay: 0.4s; }
        .menu-card:nth-child(6) { animation-delay: 0.5s; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .menu-card:hover {
            border-color: rgb(143, 93, 32);
            background: #ffffff;
            transform: translateY(-4px);
        }

        .menu-card:hover::before {
            width: 8px;
            background: rgb(242, 171, 59);
        }

        .menu-card h3 {
            margin: 0 0 10px;
            color: rgb(74, 38, 12);
            font-size: 18px;
            font-weight: 700;
            line-height: 1.35;
            letter-spacing: 0;
            transition: color 220ms ease, transform 220ms ease;
            white-space: normal;
            overflow: visible;
            text-overflow: clip;
        }

        .menu-card:hover h3 {
            color: rgb(143, 93, 32);
            transform: translateY(-1px);
        }

        .menu-card p {
            max-width: none;
            width: 100%;
            margin: 0;
            color: rgb(74, 38, 12);
            font-size: 14px;
            line-height: 1.6;
            white-space: normal;
            overflow: visible;
            text-overflow: clip;
        }

        .restricted {
            opacity: 0.5;
            cursor: not-allowed;
            pointer-events: none;
        }
        .restricted-label {
            display: block;
            font-size: 12px;
            color: #999;
            margin-top: 8px;
        }

        @media (max-width: 980px) {
            .menu-categories {
                grid-template-columns: 1fr 1fr;
            }

            .menu-category--manager {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 620px) {
            .dashboard-container {
                padding: 16px;
            }

            .menu-categories,
            .menu-grid,
            .menu-category--manager .menu-grid {
                grid-template-columns: 1fr;
            }

            .menu-card {
                min-width: 0;
                width: 100%;
            }
        }
</style>

<link rel="stylesheet" href="/DIR_HOME/rodape.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/DIR_HOME/rodape.css') ?>">
    <link rel="stylesheet" href="/ProgramaTCC/css/page_animation.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/page_animation.css') ?>">
    <link rel="stylesheet" href="/ProgramaTCC/css/employee_product_links.css">
    <link rel="stylesheet" href="/ProgramaTCC/css/prime-coffee-internal.css">
</head>
<body class="pagina">
<?php include_once __DIR__ . '/../DIR_HOME/UL_GRAFICO.php'; ?>
<?php if (!empty($_SESSION['access_denied_notice'])): ?>
    <p class="access-denied-alert" role="alert">
        <?= htmlspecialchars((string) $_SESSION['access_denied_notice'], ENT_QUOTES, 'UTF-8') ?>
    </p>
    <?php unset($_SESSION['access_denied_notice']); ?>
<?php endif; ?>

<main class="principal">
    <div class="dashboard-container">

        <!-- Boas-vindas -->
        <div class="welcome-box">
            <h2 style="color: #fff;">Bem-vindo(a)! 👋</h2>
            <p><?php echo htmlspecialchars($_SESSION['nome'] ?? 'Funcionário'); ?></p>
        </div>

        <!-- Info do usuário -->
        <div class="info-user">
            <p>
                <span>Email:</span> <?php echo htmlspecialchars($_SESSION['email'] ?? 'N/A'); ?><br>
                <span>Cargo:</span> <?php echo htmlspecialchars(ucfirst($_SESSION['cargo'] ?? 'N/A')); ?><br>
                <span>ID:</span> <?php echo htmlspecialchars($_SESSION['id'] ?? 'N/A'); ?>
            </p>
        </div>

        <!-- Menu de Opções -->
        <h3 class="menu-section-title">Menu de Opções</h3>

        <div class="menu-categories">
            <?php if (in_array($_SESSION['cargo'] ?? '', ['gerente'])): ?>
                <section class="menu-category menu-category--manager">
                    <h4 class="menu-category-title">GERENTE</h4>
                    <div class="menu-grid">

                        <a href="listar_funcionario.php" class="menu-card">
                            <h3>📋 Listar Funcionarios</h3>
                            <p>Visualize todos os funcionarios cadastrados</p>
                        </a>

                        <div class="menu-card" id="cadastroCard">
                            <h3>➕ Cadastrar Funcionário</h3>
                            <p>Adicione um novo funcionário</p>
                            <span class="restricted-label" id="restrictedMsg" style="display:none;">Apenas gerentes</span>
                        </div>

                    </div>
                </section>
            <?php endif; ?>
            
                    <?php if (in_array($_SESSION['cargo'] ?? '', ['gerente'])): ?>
                        <section class="menu-category menu-category--sales">
                            <h4 class="menu-category-title">CADASTROS &amp; VENDAS</h4>
                            <div class="menu-grid">

                        
                        <a href="../../produto/relatorios.php" class="menu-card">
                            <h3>📊 Gestor Financeiro</h3>
                            <p>Consulte relatórios, vendas e indicadores da cafeteria</p>
                        </a>

                        <a href="../../produto/GraficoPizza.php" class="menu-card">
                            <h3>🥧 Gráfico de Pedidos</h3>
                            <p>Visualize a distribuição dos pedidos por status</p>
                        </a>

                        <a href="../../produto/index.php" class="menu-card">
                            <h3>✅ Cadastrar Produto</h3>
                            <p>Cadastre novos produtos</p>
                        </a>
                        <a href="../AbaFuncionarios/gerente_pedidos.php" class="menu-card">
                            <h3>📦 Gestão de pedidos</h3>
                            <p>Acompanhe pedidos e pagamentos</p>
                        </a>
                    <?php endif; ?>
                    
                </div>
            </section>

            <section class="menu-category menu-category--staff">
                <h4 class="menu-category-title">FUNCIONÁRIOS</h4>
                <div class="menu-grid">

                <?php if (in_array($_SESSION['cargo'] ?? '', ['caixa', 'gerente'])): ?>
                                            <a href="../AbaFuncionarios/caixa.php" class="menu-card">
                            <h3>💰 Caixa</h3>
                            <p>Gerencie pagamentos e vendas</p>
                        </a>
                        <?php endif; ?>
                    <?php if (in_array($_SESSION['cargo'] ?? '', ['barista', 'gerente'])): ?>

                        <a href="../AbaFuncionarios/barista.php" class="menu-card">
                            <h3>🤵‍♂️ Barista</h3>
                            <p>Visualize os pedidos do balcão</p>
                        </a>
                    <?php endif; ?>

                    <?php if (in_array($_SESSION['cargo'] ?? '', ['entregador', 'gerente'])): ?>
                        <a href="../AbaFuncionarios/entregador.php" class="menu-card">
                            <h3>🛵 Entregador</h3>
                            <p>Visualize as entregas pendentes</p>
                        </a>
                    <?php endif; ?>

                    <?php if (in_array($cargoAtual, ['suporte', 'gerente'], true)): ?>
                        <a href="../AbaFuncionarios/solicitacoes_suporte.php" class="menu-card">
                            <h3>🎧 Solicitações de Suporte</h3>
                            <p>Visualize e responda às dúvidas e chamados dos clientes</p>
                        </a>
                    <?php endif; ?>
                </div>
            </section>
        </div><!-- fecha menu-categories -->

    </div>
</main>

<?php include_once __DIR__ . '/../DIR_HOME/Rodape.php'; ?>

<script>
    const cargo = "<?php echo htmlspecialchars($_SESSION['cargo'] ?? ''); ?>";
    const cadastroCard = document.getElementById('cadastroCard');
    const restrictedMsg = document.getElementById('restrictedMsg');

    if (cadastroCard) {
        if (cargo.toLowerCase() !== 'gerente') {
            cadastroCard.classList.add('restricted');
            restrictedMsg.style.display = 'block';
        } else {
            cadastroCard.style.cursor = 'pointer';
            cadastroCard.onclick = function() {
                window.location.href = 'RegistreFunci.php';
            };
        }
    }
</script>

</body>
</html>