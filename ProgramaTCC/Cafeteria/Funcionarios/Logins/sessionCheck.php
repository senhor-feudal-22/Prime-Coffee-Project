<?php
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    // Se não estiver logado, redireciona para a página de login
    header("Location: permitirTabela.php");
    exit;
}

// Se chegou aqui, o usuário está logado
// Você pode acessar as informações da sessão:
// $_SESSION['id'] - ID do funcionário
// $_SESSION['nome'] - Nome do funcionário
// $_SESSION['gmail'] - Gmail
?>
