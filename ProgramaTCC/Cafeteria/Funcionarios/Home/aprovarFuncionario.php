<?php
session_start();

// Verificar se o usuário está logado e é gerente/RH
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true || !in_array($_SESSION['cargo'] ?? '', ['gerente',])) {
    header('Location: ../Logins/permitirTabela.php?erro=' . urlencode('Acesso negado. Apenas gerente/RH pode aprovar.'));
    exit;
}

if (!isset($_GET['id_funcionario']) || !is_numeric($_GET['id_funcionario'])) {
    header('Location: listar_funcionario.php?erro=' . urlencode('ID inválido.'));
    exit;
}

$id = (int) $_GET['id_funcionario'];

require_once __DIR__ . '/../../../sql/conecta.php';

try {
    $sql = 'UPDATE FUNCIONARIOS SET STATUS = :status WHERE ID_FUNCIONARIO = :id';
    $stmt = $conn->prepare($sql);
    $status = 'aprovado';
    $stmt->bindParam(':status', $status);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    header('Location: listar_funcionario.php?sucesso=' . urlencode('Funcionário aprovado com sucesso.'));
    exit;
} catch (PDOException $e) {
    header('Location: listar_funcionario.php?erro=' . urlencode('Erro ao aprovar funcionário: ' . $e->getMessage()));
    exit;
}
?>