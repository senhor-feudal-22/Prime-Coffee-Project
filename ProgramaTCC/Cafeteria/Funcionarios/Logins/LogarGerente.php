<?php
session_start();

require_once __DIR__ . '/../../../sql/conecta.php';

if ($_POST) {
    $gmail = $_POST['gmail'];
    $senha = $_POST['senha'];

    // Usar prepared statement para evitar SQL Injection
    // Verificar se gmail, senha e status "aprovado" pertencem ao MESMO ID
    $sql = "SELECT ID_FUNCIONARIO, NOME_FUNCIONARIO, GMAIL_FUNCIONARIO, CARGO, STATUS
    FROM funcionarios 
    WHERE GMAIL_FUNCIONARIO = ?
    AND SENHA_FUNCIONARIO = ? 
    AND STATUS = 'aprovado'
    AND (CARGO = 'gerente')";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$gmail, $senha]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario) {
        $_SESSION['logado'] = true;
        $_SESSION['id'] = $usuario['ID_FUNCIONARIO'];
        $_SESSION['nome'] = $usuario['NOME_FUNCIONARIO'];
        $_SESSION['gmail'] = $gmail;
        $_SESSION['cargo'] = $usuario['CARGO'];

        header("Location: ../home/HomeFuncionario.php");
        exit;

    } else {
    echo "Erro detectado! Gmail, senha ou status não correspondem. Você será redirecionado em 5 segundos...";
    // O navegador lê isso e agenda o redirecionamento
    header("Refresh: 5; url=../home/LoginFuncionario.php");
    exit;
}
    
} else {
    header("Location: ../home/LoginFuncionario.php?erro=1");
    exit;
}
?>