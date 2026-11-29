<?php
require_once __DIR__ . '/../../sql/conecta.php';
require_once __DIR__ . '/../Funcionarios/downloads_pdf/relatorio_service.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if($_SERVER['REQUEST_METHOD']!=='POST') die('Invalid');

$action = $_POST['action'] ?? 'create';
$usuarioId = (int)($_SESSION['id'] ?? 0);
$nome = trim($_POST['nome'] ?? '');
$marca = trim($_POST['marca'] ?? '');
$modelo = trim($_POST['modelo'] ?? '');
$cor = trim($_POST['cor'] ?? '');
$capacidade = trim($_POST['capacidade'] ?? '');
$estoque = max(0, (int)($_POST['estoque'] ?? 0));
$preco_normal = (float)($_POST['preco_normal'] ?? 0);
$preco_promocional = ($_POST['preco_promocional']!=='') ? (float)$_POST['preco_promocional'] : null;
$status = isset($_POST['status_promocao']) ? 1 : 0;
$descricao = $_POST['descricao'] ?? '';
$imagem_url = null;

if(!empty($_FILES['imagem']['tmp_name'])){
    $ext = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
    $filename = uniqid('p_').'.'.preg_replace('/[^a-z0-9]/i','',$ext);
    $dest = __DIR__ . '/../uploads/' . $filename;
    if(!is_dir(__DIR__.'/../uploads')) mkdir(__DIR__.'/../uploads',0755,true);
    if(move_uploaded_file($_FILES['imagem']['tmp_name'],$dest)){
        $imagem_url = 'uploads/'.$filename;
    }
}

if($action==='create'){
    $stmt = $conn->prepare("INSERT INTO produtos (nome,marca,modelo,cor,capacidade,estoque,preco_normal,preco_promocional,status_promocao,imagem_url,descricao) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->execute([$nome,$marca,$modelo,$cor,$capacidade,$estoque,$preco_normal,$preco_promocional,$status,$imagem_url,$descricao]);

    $produtoId = (int)$conn->lastInsertId();
    $dadosNovos = [
        'id' => $produtoId,
        'nome' => $nome,
        'marca' => $marca,
        'modelo' => $modelo,
        'cor' => $cor,
        'capacidade' => $capacidade,
        'estoque' => $estoque,
        'preco_normal' => $preco_normal,
        'preco_promocional' => $preco_promocional,
        'status_promocao' => $status,
        'imagem_url' => $imagem_url,
        'descricao' => $descricao,
    ];
    RelatorioPdfService::registrarProdutoLog($conn, $produtoId, 'CRIACAO', [], $dadosNovos, $usuarioId);
} elseif($action==='update'){
    $id = (int)($_POST['id']??0);
    $antes = $conn->prepare("SELECT * FROM produtos WHERE id=?");
    $antes->execute([$id]);
    $dadosAnteriores = $antes->fetch(PDO::FETCH_ASSOC) ?: [];

    if($imagem_url){
        $stmt = $conn->prepare("UPDATE produtos SET nome=?,marca=?,modelo=?,cor=?,capacidade=?,estoque=?,preco_normal=?,preco_promocional=?,status_promocao=?,imagem_url=?,descricao=? WHERE id=?");
        $stmt->execute([$nome,$marca,$modelo,$cor,$capacidade,$estoque,$preco_normal,$preco_promocional,$status,$imagem_url,$descricao,$id]);
    } else {
        $stmt = $conn->prepare("UPDATE produtos SET nome=?,marca=?,modelo=?,cor=?,capacidade=?,estoque=?,preco_normal=?,preco_promocional=?,status_promocao=?,descricao=? WHERE id=?");
        $stmt->execute([$nome,$marca,$modelo,$cor,$capacidade,$estoque,$preco_normal,$preco_promocional,$status,$descricao,$id]);
    }

    $depois = $conn->prepare("SELECT * FROM produtos WHERE id=?");
    $depois->execute([$id]);
    $dadosNovos = $depois->fetch(PDO::FETCH_ASSOC) ?: [];
    RelatorioPdfService::registrarProdutoLog($conn, $id, 'EDICAO', $dadosAnteriores, $dadosNovos, $usuarioId);
}
header('Location: index.php');
