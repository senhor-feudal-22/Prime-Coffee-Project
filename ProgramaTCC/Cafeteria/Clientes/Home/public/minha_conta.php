<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
if (empty($_SESSION['cliente_id'])) {
    header('Location: login_cliente.php');
    exit;
}

require_once __DIR__ . '/../../../../sql/conecta.php';
require_once __DIR__ . '/../../Processos/payment_security.php';
$stmt = $conn->prepare('SELECT nome, gmail, telefone, foto_perfil FROM clientes WHERE id = ? LIMIT 1');
$stmt->execute([(int) $_SESSION['cliente_id']]);
$customer = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$customer) {
    unset($_SESSION['cliente_id']);
    header('Location: login_cliente.php');
    exit;
}
$profileImage = trim((string) ($customer['foto_perfil'] ?? ''));
$profileImageName = basename(str_replace('\\', '/', $profileImage));
$profileImagePath = __DIR__ . '/../../../uploads/clientes/' . $profileImageName;
$profileImageUrl = $profileImage !== '' && is_file($profileImagePath)
    ? '../../../uploads/clientes/' . rawurlencode($profileImageName)
    : null;

$errorMessages = [
    'senha' => 'A senha informada não confere.',
    'falha' => 'Não foi possível excluir a conta agora. Tente novamente.',
];
$errorCode = is_string($_GET['erro'] ?? null) ? $_GET['erro'] : '';
$errorMessage = $errorMessages[$errorCode] ?? '';
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Minha conta | Prime Coffee</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/ProgramaTCC/css/estilo.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/estilo.css') ?>">
    <style>
        .account-profile {
            display: flex;
            justify-content: center;
            margin: 0 0 20px;
        }
        .account-profile__image,
        .account-profile__placeholder {
            width: 112px;
            height: 112px;
            border: 3px solid #f2ab3b;
            border-radius: 50%;
            object-fit: cover;
        }
        .account-profile__placeholder {
            display: grid;
            place-items: center;
            background: #603813;
            color: #fffaf3;
            font-size: 2rem;
        }
    </style>
</head>
<body class="cart-theme-page">
<?php include_once __DIR__ . '/../Cabecalho&UL/UL.php'; ?>
<main class="pagina cart-container">
    <div class="cart-theme-header">
        <span class="cart-theme-icon" aria-hidden="true">◎</span>
        <h1 style="font-size: clamp(1.8rem, 4vw, 2.4rem); font-weight: 700;">Minha conta</h1>
    </div>
    <section class="cart-theme-card cart-theme-card-body mb-4" aria-labelledby="account-details-title">
        <h2 id="account-details-title" class="h5">Dados da conta</h2>
        <div class="account-profile">
            <?php if ($profileImageUrl !== null): ?>
                <img class="account-profile__image" src="<?= htmlspecialchars($profileImageUrl, ENT_QUOTES, 'UTF-8') ?>" alt="Foto de perfil de <?= htmlspecialchars((string) $customer['nome'], ENT_QUOTES, 'UTF-8') ?>">
            <?php else: ?>
                <span class="account-profile__placeholder" role="img" aria-label="Foto de perfil não cadastrada">◎</span>
            <?php endif; ?>
        </div>
        <p class="mb-1"><strong>Nome: <?= htmlspecialchars((string) $customer['nome'], ENT_QUOTES, 'UTF-8') ?></p></strong>
        <p class="mb-0"><strong>E-mail: <?= htmlspecialchars((string) $customer['gmail'], ENT_QUOTES, 'UTF-8') ?></p></strong>
        <p class="mb-1"><strong>Telefone: <?= htmlspecialchars((string) $customer['telefone'], ENT_QUOTES, 'UTF-8') ?></p></strong>
    </section>

    <section class="cart-theme-card cart-theme-card-body" aria-labelledby="delete-account-title">
        <h2 id="delete-account-title" class="h5">Excluir conta</h2>
        <strong><p style="font-size: 19px;">Esta ação é permanente. Seus pedidos serão mantidos no histórico da cafeteria, mas não ficarão mais vinculados à sua conta.</p></strong>
        <?php if ($errorMessage !== ''): ?>
            <p class="cart-error" role="alert"><?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <form method="post" action="deletar_conta.php" onsubmit="return confirm('Tem certeza de que deseja excluir sua conta? Esta ação não pode ser desfeita.');">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(payment_session_token(), ENT_QUOTES, 'UTF-8') ?>">
            <label class="cart-theme-label" for="current-password">Digite sua senha atual para confirmar</label>
            <input class="cart-theme-input" type="password" id="current-password" name="senha_atual" autocomplete="current-password" required maxlength="255">
            <button class="btn mt-3" type="submit">Excluir minha conta</button>
        </form>
    </section>
</main>
<?php include_once __DIR__ . '/../Cabecalho&UL/Rodape.php'; ?>
</body>
</html>
