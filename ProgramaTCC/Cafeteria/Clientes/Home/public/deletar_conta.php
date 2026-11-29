<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (empty($_SESSION['cliente_id']) || filter_var($_SESSION['cliente_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
    header('Location: login_cliente.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Método não permitido.');
}

require_once __DIR__ . '/../../../../sql/conecta.php';
require_once __DIR__ . '/../../Processos/payment_security.php';

if (!is_string($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Sessão expirada. Atualize a página e tente novamente.');
}
require_valid_csrf($_POST['csrf_token']);

$currentPassword = is_string($_POST['senha_atual'] ?? null) ? $_POST['senha_atual'] : '';
if ($currentPassword === '' || strlen($currentPassword) > 255) {
    header('Location: minha_conta.php?erro=senha');
    exit;
}

$clientId = (int) $_SESSION['cliente_id'];
try {
    $conn->beginTransaction();
    $stmt = $conn->prepare('SELECT senha FROM clientes WHERE id = ? FOR UPDATE');
    $stmt->execute([$clientId]);
    $customer = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$customer) {
        throw new RuntimeException('Conta não encontrada.');
    }

    $storedPassword = (string) $customer['senha'];
    $passwordMatches = password_verify($currentPassword, $storedPassword)
        || hash_equals($storedPassword, $currentPassword);
    if (!$passwordMatches) {
        $conn->rollBack();
        header('Location: minha_conta.php?erro=senha');
        exit;
    }

    $unlinkOrders = $conn->prepare('UPDATE pedidos SET cliente_id = NULL WHERE cliente_id = ?');
    $unlinkOrders->execute([$clientId]);
    $delete = $conn->prepare('DELETE FROM clientes WHERE id = ?');
    $delete->execute([$clientId]);
    if ($delete->rowCount() !== 1) {
        throw new RuntimeException('Não foi possível excluir a conta.');
    }
    $conn->commit();

    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $cookie = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $cookie['path'], $cookie['domain'], $cookie['secure'], $cookie['httponly']);
    }
    session_destroy();
    header('Location: index.php?conta_excluida=1');
    exit;
} catch (Throwable $error) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    error_log('Prime Coffee customer account deletion failed: ' . $error->getMessage());
    header('Location: minha_conta.php?erro=falha');
    exit;
}
