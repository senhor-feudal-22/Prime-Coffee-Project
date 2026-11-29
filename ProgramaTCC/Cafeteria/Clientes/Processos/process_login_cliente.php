<?php

$erro = $_GET['error'] ?? '';

if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../../sql/conecta.php';

$gmail = trim($_POST['gmail'] ?? '');
$senha = $_POST['senha'] ?? '';

if (empty($gmail) || empty($senha)) {
    header('Location: ../Home/public/login_cliente.php?error=missing');
    exit;
}

$stmt = $conn->prepare('SELECT id, nome, senha, foto_perfil FROM clientes WHERE gmail = ? LIMIT 1');
$stmt->execute([$gmail]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header('Location: ../Home/public/login_cliente.php?error=invalid');
    exit;
}

$senhaValida = password_verify($senha, $user['senha']) || ($user['senha'] ?? '') === $senha;

if (!$senhaValida) {
    header('Location: ../Home/public/login_cliente.php?error=invalid');
    exit;
}

if (($user['senha'] ?? '') !== $senha && password_needs_rehash($user['senha'], PASSWORD_DEFAULT)) {
    $novoHash = password_hash($senha, PASSWORD_DEFAULT);
    $update = $conn->prepare('UPDATE clientes SET senha = ? WHERE id = ?');
    $update->execute([$novoHash, $user['id']]);
}

// Login success
$_SESSION['cliente_id'] = $user['id'];
$_SESSION['cliente_nome'] = $user['nome'];
$_SESSION['cliente_gmail'] = $gmail;
$_SESSION['cliente_foto'] = $user['foto_perfil'] ?? null;

header('Location: ../Home/public/index.php');
exit;

?>