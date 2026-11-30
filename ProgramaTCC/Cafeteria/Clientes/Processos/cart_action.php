<?php
session_start();
require_once __DIR__ . '/../../../sql/conecta.php';
header('Content-Type: application/json; charset=utf-8');

$action = $_POST['action'] ?? '';
if(!isset($_SESSION['carrinho'])) $_SESSION['carrinho'] = [];

if($action === 'update' && isset($_POST['qty']) && is_array($_POST['qty'])){
    foreach($_POST['qty'] as $id => $q){
        $id = (int)$id; $q = max(0,(int)$q);
        if($q === 0){ unset($_SESSION['carrinho'][$id]); }
        elseif(isset($_SESSION['carrinho'][$id])) {
            $stmt = $conn->prepare('SELECT estoque FROM produtos WHERE id = ?');
            $stmt->execute([$id]);
            $stockValue = $stmt->fetchColumn();
            $stock = $stockValue === null ? null : max(0, (int) $stockValue);
            $_SESSION['carrinho'][$id]['qty'] = $stock === null ? $q : min($q, $stock);
            $_SESSION['carrinho'][$id]['stock'] = $stock;
            if ($_SESSION['carrinho'][$id]['qty'] === 0) unset($_SESSION['carrinho'][$id]);
        }
    }
} elseif($action === 'remove' && isset($_POST['id'])){
    $id = (int)$_POST['id']; unset($_SESSION['carrinho'][$id]);
} elseif($action === 'clear'){
    unset($_SESSION['carrinho']);
}

// recalc totals
$count = 0; $total = 0.0; $items = [];
foreach($_SESSION['carrinho'] as $it){ $count += $it['qty']; $total += $it['price'] * $it['qty']; $items[] = $it; }

echo json_encode(['ok'=>true,'count'=>$count,'total'=>number_format($total,2,'.',''),'items'=>$items]);
