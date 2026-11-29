<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require_once __DIR__ . '/../../../../sql/conecta.php';

if (empty($_SESSION['support_csrf'])) {
    $_SESSION['support_csrf'] = bin2hex(random_bytes(32));
}

$feedback = '';
$isError = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = is_string($_POST['csrf_token'] ?? null) ? $_POST['csrf_token'] : '';
    if (!hash_equals((string) $_SESSION['support_csrf'], $token)) {
        http_response_code(403);
        $feedback = 'Sua sessão expirou. Atualize a página e tente novamente.';
        $isError = true;
    } else {
        $name = trim(is_string($_POST['nome'] ?? null) ? $_POST['nome'] : '');
        $gmail = trim(is_string($_POST['gmail'] ?? null) ? $_POST['gmail'] : '');
        $subject = trim(is_string($_POST['assunto'] ?? null) ? $_POST['assunto'] : '');
        $message = trim(is_string($_POST['mensagem'] ?? null) ? $_POST['mensagem'] : '');

        if ($name === '' || strlen($name) > 150 || !filter_var($gmail, FILTER_VALIDATE_EMAIL)
            || strlen($gmail) > 190 || $subject === '' || strlen($subject) > 200
            || $message === '' || strlen($message) > 5000) {
            http_response_code(422);
            $feedback = 'Confira os dados: todos os campos são obrigatórios.';
            $isError = true;
        } else {
            try {
                $stmt = $conn->prepare('INSERT INTO suporte_solicitacoes (nome, gmail, assunto, mensagem) VALUES (:nome, :gmail, :assunto, :mensagem)');
                $stmt->execute([':nome' => $name, ':gmail' => $gmail, ':assunto' => $subject, ':mensagem' => $message]);
                $feedback = 'Mensagem enviada. Nossa equipe retornará pelo e-mail informado.';
                $_SESSION['support_csrf'] = bin2hex(random_bytes(32));
            } catch (PDOException $exception) {
                error_log('Prime Coffee support submission failed: ' . $exception->getMessage());
                http_response_code(503);
                $feedback = 'Não foi possível enviar sua mensagem agora. Tente novamente mais tarde.';
                $isError = true;
            }
        }
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Suporte | Prime Coffee</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/ProgramaTCC/css/estilo.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/estilo.css') ?>">
</head>
<body class="cart-theme-page">
<?php include __DIR__ . '/../Cabecalho&UL/UL.php'; ?>
<main class="pagina cart-container">
    <div class="cart-theme-header">
        <span class="cart-theme-icon" aria-hidden="true">?</span>
        <h1>Suporte ao cliente</h1>
    </div>
    <p class="cart-theme-intro">Estamos aqui para ajudar. Envie sua dúvida sobre pedidos, pagamentos ou atendimento.</p>
    <div class="support-grid">
        <section class="cart-theme-card cart-theme-card-body support-card" aria-labelledby="contact-title">
            <h2 id="contact-title">Envie uma mensagem</h2>
            <?php if ($feedback !== ''): ?>
                <p class="feedback<?= $isError ? ' error' : '' ?>" role="status"><?= htmlspecialchars($feedback, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <form method="post">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $_SESSION['support_csrf'], ENT_QUOTES, 'UTF-8') ?>">
                <label class="cart-theme-label" for="nome">Nome</label>
                <input class="cart-theme-input" id="nome" name="nome" maxlength="150" autocomplete="name" required>
                <label class="cart-theme-label" for="gmail">E-mail</label>
                <input class="cart-theme-input" id="gmail" name="gmail" type="gmail" maxlength="190" autocomplete="gmail" required>
                <label class="cart-theme-label" for="assunto">Assunto</label>
                <input class="cart-theme-input" id="assunto" name="assunto" maxlength="200" required>
                <label class="cart-theme-label" for="mensagem">Mensagem</label>
                <textarea class="cart-theme-input" id="mensagem" name="mensagem" maxlength="5000" required></textarea>
                <button class="cart-theme-button mt-3" type="submit">Enviar mensagem</button>
            </form>
        </section>
        <aside class="cart-theme-card cart-theme-card-body support-card" aria-labelledby="faq-title">
            <h2 id="faq-title">Perguntas frequentes</h2>
            <div class="support-faq">
                <h3>Como acompanho meu pedido?</h3>
                <p>Abra “Meus Pedidos” ou use o código do recibo na página de rastreamento.</p>
            </div>
            <div class="support-faq">
                <h3>Posso alterar ou cancelar um pedido?</h3>
                <p>Entre em contato o quanto antes pelo formulário. A equipe verificará o status e as opções disponíveis.</p>
            </div>
            <div class="support-faq">
                <h3>Onde fica a cafeteria?</h3>
                <p>Rua Júlio Boppré, 1280, Santo Antônio de Pádua, Tubarão - SC.</p>
            </div>
            <div class="support-address">
                <strong>Atendimento presencial</strong>
                <p>Visite a cafeteria durante o horário de funcionamento.</p>
                <a class="contact-link" href="https://www.google.com/maps/search/?api=1&amp;query=Rua+J%C3%BAlio+Boppr%C3%A9+1280+Tubar%C3%A3o+SC" target="_blank" rel="noopener noreferrer">Ver localização no mapa</a>
            </div>
        </aside>
    </div>
</main>
<?php include __DIR__ . '/../Cabecalho&UL/Rodape.php'; ?>
</body>
</html>
