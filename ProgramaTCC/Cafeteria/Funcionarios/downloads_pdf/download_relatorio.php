<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['cargo'] ?? '')) {
    http_response_code(403);
    exit('Acesso negado.');
}

require_once __DIR__ . '/../../../sql/conecta.php';
require_once __DIR__ . '/relatorio_service.php';

$start = $_GET['start'] ?? date('Y-m-01');
$end = $_GET['end'] ?? date('Y-m-d');

$arquivo = RelatorioPdfService::gerarPdfUnificado($conn, $start, $end, (int)($_SESSION['id'] ?? 0));

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="relatorio_prime_coffee.pdf"');
header('Content-Length: ' . filesize($arquivo));
readfile($arquivo);
unlink($arquivo);
exit;
