<?php
// cart_count_ajax.php — retorna o número total de itens no carrinho (JSON)
if (session_status() === PHP_SESSION_NONE) session_start();
header('Content-Type: application/json; charset=utf-8');
$count = 0;
if (!empty($_SESSION['carrinho']) && is_array($_SESSION['carrinho'])) {
    $count = array_sum(array_column($_SESSION['carrinho'], 'qty'));
}
echo json_encode(['count' => (int)$count]);
