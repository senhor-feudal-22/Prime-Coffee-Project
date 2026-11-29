<?php
require_once __DIR__ . '/../../../sql/conecta.php';

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: listar_clientes.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $gmail = trim($_POST['gmail'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $cpf = preg_replace('/\D/', '', $_POST['cpf'] ?? '');
    $endereco = trim($_POST['endereco'] ?? '');

    if ($nome === '' || $gmail === '' || $telefone === '' || $cpf === '' || $endereco === '') {
        $erro = 'Preencha todos os campos.';
    } else {
        $stmt = $conn->prepare('UPDATE clientes SET nome = ?, gmail = ?, telefone = ?, cpf = ?, endereco = ? WHERE id = ?');
        $stmt->execute([$nome, $gmail, $telefone, $cpf, $endereco, $id]);
        header('Location: listar_clientes.php');
        exit;
    }
} else {
    $stmt = $conn->prepare('SELECT * FROM clientes WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $cliente = $stmt->fetch();

    if (!$cliente) {
        header('Location: listar_clientes.php');
        exit;
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prime Coffee — Editar Cliente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --cafe-profundo: rgb(74, 38, 12);
            --marrom-principal: rgb(143, 93, 32);
            --marrom-escuro: rgb(96, 56, 19);
            --caramelo: rgb(242, 171, 59);
            --fundo: #603813;
        }

        body {
            background: var(--fundo);
            color: #fff;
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

        .shell {
            max-width: 900px;
            margin: 28px auto 40px;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 10px 22px rgba(0,0,0,0.12);
        }

        .card {
            background: #fff;
            color: var(--cafe-profundo);
            border-radius: 16px;
            padding: 24px;
        }

        .title {
            margin-bottom: 18px;
            font-weight: 700;
            color: var(--cafe-profundo);
            font-size: clamp(1.8rem, 2vw, 2.4rem);
        }

        .btn-primary-custom {
            background-color: var(--marrom-principal);
            border: none;
            color: #fff;
            font-weight: 700;
            border-radius: 10px;
            padding: 0.8rem 1.2rem;
        }

        .btn-primary-custom:hover {
            background-color: var(--marrom-escuro);
            color: #fff;
        }

        .btn-secondary-custom {
            background-color: transparent;
            border: 1px solid var(--marrom-principal);
            color: var(--marrom-principal);
            font-weight: 700;
            border-radius: 10px;
            padding: 0.8rem 1.2rem;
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

    <div class="shell">
        <div class="card">
            <h1 class="title">Editar Cliente</h1>

            <?php if (!empty($erro)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nome</label>
                        <input type="text" class="form-control" name="nome" value="<?= htmlspecialchars($cliente['nome'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">E-mail</label>
                        <input type="gmail" class="form-control" name="gmail" value="<?= htmlspecialchars($cliente['gmail'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Telefone / WhatsApp</label>
                        <input type="text" class="form-control" name="telefone" value="<?= htmlspecialchars($cliente['telefone'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">CPF</label>
                        <input type="text" class="form-control" name="cpf" value="<?= htmlspecialchars($cliente['cpf'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Endereço</label>
                        <textarea class="form-control" name="endereco" rows="4" required><?= htmlspecialchars($cliente['endereco'], ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="listar_clientes.php" class="btn btn-secondary-custom">Cancelar</a>
                    <button type="submit" class="btn btn-primary-custom">Salvar Alterações</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
