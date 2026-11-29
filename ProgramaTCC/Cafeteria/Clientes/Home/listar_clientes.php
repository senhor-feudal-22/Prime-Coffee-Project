<?php
require_once __DIR__ . '/../../../sql/conecta.php';

$stmt = $conn->query('SELECT * FROM clientes ORDER BY id DESC');
$clientes = $stmt->fetchAll();
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prime Coffee — Clientes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --cafe-profundo: rgb(74, 38, 12);
            --marrom-principal: rgb(143, 93, 32);
            --marrom-escuro: rgb(96, 56, 19);
            --caramelo: rgb(242, 171, 59);
            --caramelo-hover: rgb(216, 149, 52);
            --fundo: #603813;
            --fundo-claro: #f5efe9;
            --texto: #1f2937;
            --linha: rgba(255,255,255,0.18);
        }

        * { box-sizing: border-box; }

        body {
            background-color: var(--fundo);
            color: #ffffff;
            font-family: Arial, sans-serif;
            padding-top: 88px;
        }

        .fixed-header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background: #603813;
            z-index: 1000;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .fixed-header__nav {
            max-width: 1200px;
            margin: 0 auto;
            min-height: 72px;
            padding: 8px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .brand img {
            display: block;
            width: 132px;
            height: 56px;
            object-fit: contain;
        }

        .nav-links {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            list-style: none;
            margin: 0;
            padding: 0;
            flex-wrap: wrap;
        }

        .nav-links a {
            display: inline-flex;
            align-items: center;
            min-height: 40px;
            padding: 8px 12px;
            border-radius: 6px;
            color: #fff;
            text-decoration: none;
            font: 600 14px/1.2 Arial, sans-serif;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .nav-links a:hover,
        .nav-links a:focus-visible {
            background: #f2ab3b;
            color: #000;
            text-decoration: none;
            outline: none;
        }

        .navbar-divisor {
            border: none;
            height: 4px;
            background: linear-gradient(to right, rgba(0,0,0,0), rgba(242, 171, 59, 0.8), rgba(0,0,0,0));
            margin: 0;
            width: 100%;
        }

        .container-wrapper {
            max-width: 1280px;
            margin: 0 auto;
            padding: 28px 20px 40px;
        }

        .header-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }

        .page-title {
            margin: 0;
            padding-bottom: 8px;
            border-bottom: 3px solid var(--caramelo);
            color: #ffffff;
            font-size: clamp(1.8rem, 2vw, 2.4rem);
            font-weight: 700;
        }

        .btn-custom-success {
            background-color: var(--caramelo);
            color: #1f2937;
            border: none;
            font-weight: 700;
            border-radius: 10px;
            padding: 0.8rem 1.2rem;
        }

        .btn-custom-success:hover {
            background-color: var(--caramelo-hover);
            color: #1f2937;
        }

        .table-wrap {
            background: rgba(255,255,255,0.05);
            border: 1px solid var(--linha);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 22px rgba(0,0,0,0.12);
        }

        .table {
            margin: 0;
            background: #ffffff;
            color: var(--texto);
        }

        .table thead th {
            background: #4c2c12;
            color: #fff;
            border: none;
            font-size: 0.8rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 1rem 1.1rem;
        }

        .table tbody td {
            padding: 1rem 1.1rem;
            border-bottom: 1px solid rgba(74,38,12,0.08);
            vertical-align: middle;
        }

        .table-hover tbody tr:hover {
            background: rgba(242, 171, 59, 0.08);
        }

        .btn-custom-primary {
            background-color: var(--marrom-principal);
            border: none;
            color: #fff;
            font-weight: 600;
            border-radius: 8px;
        }

        .btn-custom-primary:hover {
            background-color: var(--marrom-escuro);
            color: #fff;
        }

        .btn-custom-danger {
            background: transparent;
            border: 1px solid #d9534f;
            color: #d9534f;
            font-weight: 600;
            border-radius: 8px;
        }

        .btn-custom-danger:hover {
            background-color: #d9534f;
            color: #fff;
        }

        .empty-state {
            text-align: center;
            background: #fff;
            color: #4b423b;
            font-weight: 600;
            padding: 2rem 1rem;
        }

        @media (max-width: 768px) {
            body { padding-top: 104px; }
            .btn-custom-success { width: 100%; }
        }
    </style>
    <link rel="stylesheet" href="/ProgramaTCC/css/page_animation.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/page_animation.css') ?>">
</head>
<body>
    <header class="fixed-header">
        <nav class="fixed-header__nav" aria-label="Navegação principal">
            <a class="brand" href="/ProgramaTCC/Cafeteria/Clientes/Home/public/home.php" aria-label="Prime Coffee - Início">
                <img src="/ProgramaTCC/Cafeteria/img/LogoCafeteria.png" alt="Prime Coffee">
            </a>
            <ul class="nav-links">
                <li><a href="listar_clientes.php">Clientes</a></li>
                <li><a href="public/cadastro_cliente.php">Novo Cliente</a></li>
                <li><a href="/ProgramaTCC/Cafeteria/Funcionarios/Home/LoginFuncionario.php">Login</a></li>
            </ul>
        </nav>
    </header>

    <hr class="navbar-divisor">

    <main class="container-wrapper">
        <div class="header-bar">
            <h3 class="page-title">Clientes Cadastrados</h3>
            <a href="public/cadastro_cliente.php" class="btn btn-custom-success">＋ Novo Cliente</a>
        </div>

        <div class="table-wrap">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>E-mail</th>
                            <th>Telefone / WhatsApp</th>
                            <th>CPF</th>
                            <th class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($clientes)): ?>
                            <tr>
                                <td colspan="6" class="empty-state">Nenhum cliente encontrado.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($clientes as $cliente): ?>
                                <tr>
                                    <td class="fw-bold text-muted">#<?= (int) $cliente['id'] ?></td>
                                    <td class="fw-semibold"><?= htmlspecialchars($cliente['nome'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($cliente['gmail'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($cliente['telefone'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($cliente['cpf'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="text-center">
                                        <a class="btn btn-custom-primary btn-sm me-2 px-3" href="editar_cliente.php?id=<?= (int) $cliente['id'] ?>">Editar</a>
                                        <button class="btn btn-custom-danger btn-sm px-3" type="button" onclick="deleteCliente(<?= (int) $cliente['id'] ?>)">Excluir</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        function deleteCliente(id) {
            if (!confirm('Tem certeza que deseja excluir este cliente?')) {
                return;
            }

            fetch('delete.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                },
                body: 'id=' + encodeURIComponent(id)
            })
            .then(async function (response) {
                const text = await response.text();
                if (response.ok && text.trim() === 'OK') {
                    location.reload();
                    return;
                }
                throw new Error('Falha ao excluir');
            })
            .catch(function () {
                alert('Não foi possível excluir o cliente.');
            });
        }
    </script>
</body>
</html>
