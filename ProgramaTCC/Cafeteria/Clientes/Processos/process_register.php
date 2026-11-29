<?php
// process_register.php — Cadastro de Cliente
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../../sql/conecta.php';

// ── Aceitar apenas POST ──
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../Home/public/login_cliente.php');
    exit;
}

// ── Capturar e limpar dados ──
$nome      = trim($_POST['nome']      ?? '');
$gmail     = trim($_POST['gmail']     ?? '');
$telefone  = trim($_POST['telefone']  ?? '');
$cpf       = preg_replace('/\D/', '', $_POST['cpf'] ?? ''); // só dígitos
$senha     = $_POST['senha']          ?? '';
$endereco  = trim($_POST['endereco']  ?? '');
$fotoPerfil = null;

if (($_POST['aceita_termos'] ?? '') !== '1') {
    header('Location: ../Home/public/cadastro_cliente.php?erro=termos');
    exit;
}

$uploadDir = __DIR__ . '/../../uploads/clientes';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0775, true);
}

if (!empty($_FILES['foto_perfil']['name'])) {
    $arquivo = $_FILES['foto_perfil'];
    $permitidos = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

    if (!in_array($arquivo['type'] ?? '', $permitidos, true)) {
        $_SESSION['cadastro_erros'] = ['Formato de foto inválido. Envie uma imagem JPG, PNG, WEBP ou GIF.'];
        $_SESSION['cadastro_old'] = [
            'nome' => $nome, 'gmail' => $gmail, 'telefone' => $telefone,
            'cpf' => $_POST['cpf'] ?? '', 'endereco' => $endereco,
        ];
        header('Location: ../Home/public/cadastro_cliente.php');
        exit;
    }

    if (($arquivo['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        $_SESSION['cadastro_erros'] = ['Não foi possível enviar a foto de perfil.'];
        $_SESSION['cadastro_old'] = [
            'nome' => $nome, 'gmail' => $gmail, 'telefone' => $telefone,
            'cpf' => $_POST['cpf'] ?? '', 'endereco' => $endereco,
        ];
        header('Location: ../Home/public/cadastro_cliente.php');
        exit;
    }

    $ext = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));
    $nomeArquivo = 'cliente_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . ($ext ?: 'png');
    $caminho = $uploadDir . '/' . $nomeArquivo;

    if (!move_uploaded_file($arquivo['tmp_name'], $caminho)) {
        $_SESSION['cadastro_erros'] = ['Erro ao salvar a foto de perfil.'];
        $_SESSION['cadastro_old'] = [
            'nome' => $nome, 'gmail' => $gmail, 'telefone' => $telefone,
            'cpf' => $_POST['cpf'] ?? '', 'endereco' => $endereco,
        ];
        header('Location: ../Home/public/cadastro_cliente.php');
        exit;
    }

    $fotoPerfil = 'uploads/clientes/' . $nomeArquivo;
}

// ── Validações básicas (espelha os NOT NULL do banco) ──
$erros = [];

if ($nome === '')      $erros[] = 'Nome é obrigatório.';
if ($gmail === '')     $erros[] = 'E-mail é obrigatório.';
if ($telefone === '')  $erros[] = 'Telefone é obrigatório.';
if ($cpf === '')       $erros[] = 'CPF é obrigatório.';
if ($senha === '')     $erros[] = 'Senha é obrigatória.';
if ($endereco === '')  $erros[] = 'Endereço é obrigatório.';

// Tamanhos (espelha VARCHAR do banco)
if (strlen($nome) > 100)     $erros[] = 'Nome muito longo (máx. 100).';
if (strlen($gmail) > 100)    $erros[] = 'E-mail muito longo (máx. 100).';
if (strlen($telefone) > 20)  $erros[] = 'Telefone muito longo (máx. 20).';
if (strlen($cpf) > 11)       $erros[] = 'CPF inválido (máx. 11 dígitos).';
if (strlen($senha) > 255)    $erros[] = 'Senha muito longa.';
if (strlen($endereco) > 90)  $erros[] = 'Endereço muito longo (máx. 90).';

// Formato
if (!filter_var($gmail, FILTER_VALIDATE_EMAIL)) $erros[] = 'E-mail inválido.';
if (strlen($senha) < 6) $erros[] = 'Senha deve ter no mínimo 6 caracteres.';

// ── Se houver erros, volta ao formulário ──
if (!empty($erros)) {
    $_SESSION['cadastro_erros'] = $erros;
    $_SESSION['cadastro_old']   = [
        'nome'     => $nome,
        'gmail'    => $gmail,
        'telefone' => $telefone,
        'cpf'      => $_POST['cpf'] ?? '',  // formatação visual
        'endereco' => $endereco,
    ];
    header('Location: ../Home/public/cadastro_cliente.php');
    exit;
}

try {
    $stmt = $conn->prepare('SELECT id FROM clientes WHERE gmail = ? LIMIT 1');
    $stmt->execute([$gmail]);
    if ($stmt->fetch()) {
        $_SESSION['cadastro_erros'] = ['Este e-mail já está cadastrado.'];
        $_SESSION['cadastro_old'] = [
            'nome' => $nome, 'gmail' => $gmail, 'telefone' => $telefone,
            'cpf' => $_POST['cpf'] ?? '', 'endereco' => $endereco,
        ];
        header('Location: ../Home/public/cadastro_cliente.php');
        exit;
    }

    $stmt = $conn->prepare('SELECT id FROM clientes WHERE cpf = ? LIMIT 1');
    $stmt->execute([$cpf]);
    if ($stmt->fetch()) {
        $_SESSION['cadastro_erros'] = ['Este CPF já está cadastrado.'];
        $_SESSION['cadastro_old'] = [
            'nome' => $nome, 'gmail' => $gmail, 'telefone' => $telefone,
            'cpf' => $_POST['cpf'] ?? '', 'endereco' => $endereco,
        ];
        header('Location: ../Home/public/cadastro_cliente.php');
        exit;
    }

    $hash = password_hash($senha, PASSWORD_DEFAULT);
    $stmt = $conn->prepare(
        'INSERT INTO clientes (nome, gmail, senha, telefone, cpf, endereco, foto_perfil)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $ok = $stmt->execute([$nome, $gmail, $hash, $telefone, $cpf, $endereco, $fotoPerfil]);
} catch (PDOException $exception) {
    error_log('Falha ao registrar cliente no banco de dados: ' . $exception->getMessage());
    $_SESSION['cadastro_erros'] = ['Não foi possível salvar seu cadastro. Confira os dados e tente novamente.'];
    $_SESSION['cadastro_old'] = [
        'nome' => $nome, 'gmail' => $gmail, 'telefone' => $telefone,
        'cpf' => $_POST['cpf'] ?? '', 'endereco' => $endereco,
    ];
    header('Location: ../Home/public/cadastro_cliente.php');
    exit;
}

if ($ok) {
   // Auto-login
   $_SESSION['cliente_id']    = $conn->lastInsertId();  // ID_CLIENTE
   $_SESSION['cliente_nome']  = $nome;
   $_SESSION['cliente_gmail'] = $gmail;
   $_SESSION['cliente_foto']  = $fotoPerfil;

    $_SESSION['cadastro_sucesso'] = 'Conta criada com sucesso!';
    header('Location: ../Home/public/index.php');
} else {
    $_SESSION['cadastro_erros'] = ['Erro ao salvar. Tente novamente.'];
    $_SESSION['cadastro_old']   = [
        'nome' => $nome, 'gmail' => $gmail, 'telefone' => $telefone,
        'cpf' => $_POST['cpf'] ?? '', 'endereco' => $endereco,
    ];
    header('Location: ../Home/public/cadastro_cliente.php');
}
exit;
