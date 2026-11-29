<?php
require_once __DIR__ . '/../../sql/conecta.php';
require_once __DIR__ . '/../Funcionarios/downloads_pdf/relatorio_service.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if($_SERVER['REQUEST_METHOD'] !== 'POST') exit;
$id = (int)($_POST['id'] ?? 0);
if($id){
    $stmt = $conn->prepare("SELECT * FROM produtos WHERE id=?");
    $stmt->execute([$id]);
    $produtoAnterior = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

    $imgStmt = $conn->prepare("SELECT imagem_url FROM produtos WHERE id=?");
    $imgStmt->execute([$id]);
    $row = $imgStmt->fetch();
    if($row && !empty($row['imagem_url'])){
        $path = __DIR__ . '/../' . $row['imagem_url'];
        if(file_exists($path)) @unlink($path);
    }

    $conn->prepare("DELETE FROM produtos WHERE id=?")->execute([$id]);
    RelatorioPdfService::registrarProdutoLog($conn, $id, 'REMOCAO', $produtoAnterior, [], (int)($_SESSION['id'] ?? 0));
    echo 'OK';
}
