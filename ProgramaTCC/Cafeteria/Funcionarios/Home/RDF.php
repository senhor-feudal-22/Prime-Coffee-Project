<?php
require_once __DIR__ . '/../../../sql/conecta.php';
session_start();

if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header('Location: HomeFuncionario.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: RegistreFunci.php');
    exit;
}

if (($_POST['aceita_termos'] ?? '') !== '1') {
    header('Location: RegistreFunci.php?erro=' . urlencode('Para cadastrar o funcionário, leia e aceite os Termos de Uso.'));
    exit;
}

$nomeFuncionario = trim($_POST['NomeF'] ?? $_POST['nome'] ?? $_POST['nome_funcionario'] ?? '');
$celular = trim($_POST['Celular'] ?? $_POST['telefone'] ?? $_POST['telefone_funcionario'] ?? '');
$gmail = trim($_POST['gmail'] ?? $_POST['gmail'] ?? '');
$senha = $_POST['Senha'] ?? $_POST['senha'] ?? '';
$cpf = preg_replace('/\D+/', '', trim($_POST['cpf'] ?? $_POST['CPF'] ?? $_POST['cpf_funcionario'] ?? ''));
$cargo = trim($_POST['Cargo'] ?? $_POST['cargo'] ?? '');
$hec = trim($_POST['HEC'] ?? $_POST['hec'] ?? '');

if ($nomeFuncionario === '' || $celular === '' || $gmail === '' || $senha === '' || $cpf === '' || $cargo === '') {
    header('Location: RegistreFunci.php?erro=' . urlencode('Preencha todos os campos obrigatórios.'));
    exit;
}

if (!filter_var($gmail, FILTER_VALIDATE_EMAIL)) {
    header('Location: RegistreFunci.php?erro=' . urlencode('Informe um endereço de e-mail válido.'));
    exit;
}

try {
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $conn->prepare(
        'INSERT INTO funcionarios
            (NOME_FUNCIONARIO, TELEFONE_FUNCIONARIO, GMAIL_FUNCIONARIO,
             SENHA_FUNCIONARIO, CPF_FUNCIONARIO, CARGO, HEC, STATUS)
         VALUES (:nome, :telefone, :gmail, :senha, :cpf, :cargo, :hec, :status)'
    );

    $stmt->execute([
        ':nome' => $nomeFuncionario,
        ':telefone' => $celular,
        ':gmail' => $gmail,
        ':senha' => $senha,
        ':cpf' => $cpf,
        ':cargo' => $cargo,
        ':hec' => $hec,
        ':status' => 'pendente',
    ]);

    $_SESSION['cadastro_sucesso'] = 'Funcionário cadastrado com sucesso!';
    header('Location: listar_funcionario.php');
    exit;
} catch (PDOException $e) {
    header('Location: RegistreFunci.php?erro=' . urlencode('Erro ao cadastrar: ' . $e->getMessage()));
    exit;
}