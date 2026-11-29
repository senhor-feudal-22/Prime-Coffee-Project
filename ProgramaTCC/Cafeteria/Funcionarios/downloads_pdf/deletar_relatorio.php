<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['cargo'] ?? '')) {
    http_response_code(403);
    exit('Acesso negado.');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}

require_once __DIR__ . '/../../../sql/conecta.php';
require_once __DIR__ . '/relatorio_service.php';

$id = (int)($_POST['id'] ?? 0);

if ($id > 0) {
    RelatorioPdfService::excluirRelatorio($conn, $id);
}

header('Location: historico_downloads.php');
exit;
