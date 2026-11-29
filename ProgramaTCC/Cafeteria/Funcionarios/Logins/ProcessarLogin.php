<?php
session_start();

// Incluir conexão com banco de dados
require_once __DIR__ . '/../../../sql/conecta.php';

// Verificar se é um POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../home/LoginFuncionario.php");
    exit;
}

$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';

// Validações básicas
if (empty($email) || empty($senha)) {
    header("Location: ../home/LoginFuncionario.php?erro=" . urlencode("E-mail e senha são obrigatórios"));
    exit;
}

try {
    // Buscar funcionário pelo e-mail
    $sql = "SELECT ID_FUNCIONARIO, NOME_FUNCIONARIO, EMAIL_FUNCIONARIO, SENHA_FUNCIONARIO, CARGO, STATUS 
            FROM FUNCIONARIOS 
            WHERE EMAIL_FUNCIONARIO = :email";
    
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    // ele retorna erro se as informação for = 0
    if ($stmt->rowCount() === 0) {
        header("Location: ../home/LoginFuncionario.php?erro=" . urlencode("E-mail ou senha incorretos"));
        exit;
    }

    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verificar se usuário aprovado
    if (isset($usuario['STATUS']) && $usuario['STATUS'] !== 'aprovado') {
        header("Location: ../home/LoginFuncionario.php?erro=" . urlencode("Conta pendente de aprovação pelo gerente"));
        exit;
    }

    // Verificar senha (em produção, usar password_verify com hash)
    if ($usuario['SENHA_FUNCIONARIO'] !== $senha) {
        header("Location: ../home/LoginFuncionario.php?erro=" . urlencode("E-mail ou senha incorretos"));
        exit;
    }

    // Login bem-sucedido - criar sessão
    $_SESSION['logado'] = true;
    $_SESSION['id'] = $usuario['ID_FUNCIONARIO'];
    $_SESSION['nome'] = $usuario['NOME_FUNCIONARIO'];
    $_SESSION['email'] = $usuario['EMAIL_FUNCIONARIO'];
    $_SESSION['cargo'] = $usuario['CARGO'];
    $_SESSION['tipo_acesso'] = 'funcionario'; // Identificar como login de funcionário

    // Redirecionar para dashboard do funcionário
    header("Location: ../Home/HomeFuncionario.php");
exit;

} catch (PDOException $e) {
    header("Location: ../home/LoginFuncionario.php?erro=" . urlencode("Erro no banco de dados"));
    exit;
}
?>
