<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/ProgramaTCC/css/estilo.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/estilo.css') ?>">
<link rel="stylesheet" href="/DIR_HOME/rodape.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/DIR_HOME/rodape.css') ?>">
    <link rel="stylesheet" href="/ProgramaTCC/css/page_animation.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/page_animation.css') ?>">
    <link rel="stylesheet" href="/ProgramaTCC/css/employee_product_links.css">
</head>
<body>

<?php include_once __DIR__ . '/../DIR_HOME/UL_GRAFICO.php'; ?>

<br><br><br><br><br>

<div class="login-wrapper">
  <!-- Login Gerente -->
  <div class="container">
    <h2>🔑 Login Gerente</h2>
    <p>Apenas gerentes acessam.</p>


    <form action="../Logins/LogarGerente.php" method="post">
      <div class="form-group">
        <label for="email-gerente"><strong>E-mail:</strong></label>
        <input type="email" id="email-gerente" name="email" placeholder="E-mail" required autofocus>
      </div>
      <div class="form-group">
        <label for="senha-gerente"><strong>Senha:</strong></label>
        <input type="password" id="senha-gerente" name="senha" placeholder="Senha" required>
      </div>
      <button type="submit">Entrar como Gerente</button>
    </form>
  </div>

  <!-- Login Funcionário -->
  <div class="container">
    <h2>👥 Login Funcionário</h2>
    <p>Acesse sua conta de funcionário</p>

    <form action="../Logins/ProcessarLogin.php" method="post">
      <div class="form-group">
        <label for="email-func"><strong>E-mail:</strong></label>
        <input type="email" id="email-func" name="email" placeholder="E-mail" required>
      </div>
      <div class="form-group">
        <label for="senha-func"><strong>Senha:</strong></label>
        <input type="password" id="senha-func" name="senha" placeholder="Senha" required>
      </div>
      <button type="submit">Entrar como Funcionário</button>
    </form>
  <br>
    <?php
            
      if (isset($_GET['erro'])) {
          echo '<div class="erro">' . htmlspecialchars($_GET['erro']) . '</div>';
      }
      if (isset($_GET['registrado'])) {
          echo '<div style="background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 12px; border-radius: 6px; margin-bottom: 20px; text-align: center;">Conta criada com sucesso! Faça login com suas credenciais.</div>';
      }
    ?>

    <div class="registro-link">
      Não tem conta? <a href="RegistreFunci.php">Registre-se aqui</a>
    </div>
  </div>

</div>


<!-- Rodapé -->
<div style="margin: 313px;"></div>
<?php include_once __DIR__ . '/../DIR_HOME/Rodape.php'; ?>

</body>
</html>

<style>
       html, body {
      height: 100%;
      margin: 0;
    }
    body {
      background-color: rgb(74, 38, 12);
    }
    .login-wrapper {
      max-width: 900px;
      margin: 41px auto;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 30px;
    }
    .container {
      background: rgba(255,255,255,0.95);
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 6px 14px rgba(143, 93, 32, 0.15);
      color: #333;
      text-align: center;
      border: 3px solid rgb(242, 171, 59);
    }
     h2 {
      color: rgb(143, 93, 32);
      margin-top: 0;
    }
    .container p {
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
    }
    button:hover {
      background-color: rgb(120, 70, 20);
    }
    .registro-link {
      margin-top: 20px;
      color: #666;
    }
    .registro-link a {
      color: rgb(143, 93, 32);
      text-decoration: none;
      font-weight: bold;
    }
    .registro-link a:hover {
      text-decoration: underline;
    }

    .menu-navegacao {
    list-style: none;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 25px;
    flex-wrap: wrap;
}

.menu-navegacao img { height: 70px; width: auto; margin-right: 20px; }

.menu-navegacao li a {
    color: #fff;
    text-decoration: none;
    font-weight: 600;
    font-size: 15px;
    padding: 10px 15px;
    border-radius: 5px;
    transition: 0.3s;
    text-transform: capitalize;
}

.menu-navegacao li a:hover {
    background: rgb(242, 171, 59);
    color: #000;
    transform: translateY(-2px);
}
@media (max-width: 768px) {
    .menu-navegacao { gap: 15px; }
    .menu-navegacao img { height: 60px; margin-right: 10px; }
    .rodape-container { grid-template-columns: 1fr; }
}
.pagina {
    background: linear-gradient(135deg, rgb(85, 54, 17));
    display: flex;
    flex-direction: column;
}

/* RESPONSIVO */
@media (max-width: 768px) {
    .menu-navegacao { gap: 15px; }
    .menu-navegacao img { height: 60px; margin-right: 10px; }
    .principal h1 { font-size: 32px; }
    .principal h2 { font-size: 24px; }
    .Bordas { width: 90%; }
    .Logins { width: 90%; margin: 40px auto; }
    .rodape-container { grid-template-columns: 1fr; }
}

.BordasDoRegistro{
         background-color: #df9f75;
    }
   .menu-btn {
    display: flex;
    align-items: center;
    gap: 8px;

    color: white;
    text-decoration: none;
    font-weight: bold;

    position: relative;
    padding: 10px 15px;

    transition: 0.3s;
}

.menu-btn::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: 0;

    width: 0%;
    height: 2px;

    background: #d4a017;
    transition: width 0.3s ease;
}

.menu-btn:hover::after {
    width: 100%;
}

.menu-btn svg {
    width: 18px;
    height: 18px;

    transform: rotate(-45deg);
    transition: all 0.3s ease;
}

.menu-btn:hover svg {
    transform: rotate(-25deg) translateX(5px);
}

.menu-btn:hover {
    color: #d4a017;
}
.cabecalho {
    background: linear-gradient(rgb(96, 56, 19) 100%);
    box-sizing: border-box;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.15);
    z-index: 1000;
}

.cabecalho nav { 
    max-width: 1200px; 
    margin: 0 auto; 
    padding: 0 20px;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}

@view-transition{
    navigation: auto;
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