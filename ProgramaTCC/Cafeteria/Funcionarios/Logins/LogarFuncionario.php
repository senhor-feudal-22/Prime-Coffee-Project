<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Funcionário - Prime Coffee</title>
    <link rel="stylesheet" href="/ProgramaTCC/css/estilo.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/estilo.css') ?>">
    <style>
        body {
            background-color: rgb(143, 93, 32);
            font-family: Arial, sans-serif;
            color: #fff;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 420px;
            margin: 80px auto;
            background: rgba(255,255,255,0.9);
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.4);
            color: #333;
            text-align: center;
        }
        h2 {
            color: rgb(143, 93, 32);
            margin-bottom: 10px;
        }
        p {
            color: #666;
            margin-bottom: 25px;
        }
        .form-group {
            margin-bottom: 15px;
            text-align: left;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            box-sizing: border-box;
        }
        input:focus {
            outline: none;
            border-color: rgb(143, 93, 32);
            box-shadow: 0 0 5px rgba(143, 93, 32, 0.3);
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: rgb(143, 93, 32);
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
            margin-top: 10px;
        }
        button:hover {
            background-color: rgb(120, 70, 20);
        }
        .links {
            text-align: center;
            margin-top: 20px;
        }
        .links a {
            display: block;
            color: rgb(143, 93, 32);
            text-decoration: none;
            font-size: 14px;
            margin-top: 10px;
        }
        .links a:hover {
            text-decoration: underline;
        }
        .erro {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            text-align: center;
        }
    </style>
<link rel="stylesheet" href="/ProgramaTCC/css/rodape_termos.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/rodape_termos.css') ?>">
    <link rel="stylesheet" href="/ProgramaTCC/css/page_animation.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/page_animation.css') ?>">
    <link rel="stylesheet" href="/ProgramaTCC/css/employee_product_links.css">
</head>
<body class="pagina">
    <?php include_once __DIR__ . '/../DIR_HOME/UL.php'; ?>

<div class="container">
    <h2>Login - Funcionário</h2>
    <p>Acesse sua conta para gerenciar funcionários</p>

    <?php
        
    if (isset($_GET['erro'])) {
        echo '<div class="erro">' . htmlspecialchars($_GET['erro']) . '</div>';
    }
    if (isset($_GET['registrado'])) {
        echo '<div style="background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 12px; border-radius: 6px; margin-bottom: 20px; text-align: center;">Conta criada com sucesso! Faça login com suas credenciais.</div>';
    }
    ?>

    <form action="ProcessarLogin.php" method="post">
        <div class="form-group">
            <label for="email"><strong>E-mail:</strong></label>
            <input type="email" id="email" name="email" placeholder="seu.email@dominio.com" required autofocus>
        </div>

        <div class="form-group">
            <label for="senha"><strong>Senha:</strong></label>
            <input type="password" id="senha" name="senha" placeholder="Sua senha" required>
        </div>

        <button type="submit">Entrar</button>
    </form>

</div>

    <?php include_once __DIR__ . '/../DIR_HOME/Rodape.php'; ?>
</body>
</html>
