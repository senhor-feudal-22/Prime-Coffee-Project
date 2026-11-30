<?php
session_start();
require_once __DIR__ . '/../../../sql/conecta.php';
header('Content-Type: application/json; charset=utf-8');


$id = (int)($_POST['id'] ?? 0);
$qty = max(1, (int)($_POST['qty'] ?? 1));
if($id<=0){ echo json_encode(['ok'=>false,'error'=>'ID inválido']); exit; }

$stmt = $conn->prepare("SELECT id,nome,estoque,preco_normal,preco_promocional,status_promocao,imagem_url FROM produtos WHERE id=?");
$stmt->execute([$id]);
$p = $stmt->fetch();
if(!$p){ echo json_encode(['ok'=>false,'error'=>'Produto não encontrado']); exit; }

$price = ($p['status_promocao'] && $p['preco_promocional']>0) ? $p['preco_promocional'] : $p['preco_normal'];

if(!isset($_SESSION['carrinho'])) $_SESSION['carrinho'] = [];
$current_qty = (int)($_SESSION['carrinho'][$id]['qty'] ?? 0);
if ($p['estoque'] !== null && $current_qty + $qty > (int)$p['estoque']) {
    echo json_encode(['ok'=>false,'error'=>'Quantidade indisponível em estoque']);
    exit;
}
if(isset($_SESSION['carrinho'][$id])){
    $_SESSION['carrinho'][$id]['qty'] += $qty;
} else {
    $_SESSION['carrinho'][$id] = [
        'id'=>$p['id'],
        'nome'=>$p['nome'],
        'price'=>$price,
        'qty'=>$qty,
        'stock'=>$p['estoque'] === null ? null : (int)$p['estoque'],
        'imagem'=>$p['imagem_url']
    ];
}

// calculate totals
$count = 0; $total = 0.0;
foreach($_SESSION['carrinho'] as $it){ $count += $it['qty']; $total += $it['price'] * $it['qty']; }

echo json_encode(['ok'=>true,'count'=>$count,'total'=>number_format($total,2,'.','')]);
