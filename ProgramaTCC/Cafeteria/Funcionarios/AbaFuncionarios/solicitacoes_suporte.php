<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$cargo = strtolower(trim((string) ($_SESSION['cargo'] ?? '')));
$atendenteId = filter_var($_SESSION['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (($_SESSION['logado'] ?? false) !== true || !in_array($cargo, ['suporte', 'gerente'], true) || $atendenteId === false) {
    if (($_SESSION['logado'] ?? false) === true) {
        $_SESSION['access_denied_notice'] = 'Acesso negado. Esta área é restrita à equipe de suporte.';
        header('Location: ../Home/HomeFuncionario.php');
    } else {
        header('Location: ../Home/LoginFuncionario.php?erro=' . urlencode('Acesso negado. Faça login para continuar.'));
    }
    exit;
}

require_once __DIR__ . '/../../../sql/conecta.php';
require_once __DIR__ . '/../../Clientes/Processos/payment_security.php';

$allowedStatuses = ['Pendente', 'Respondido'];
$statusFilter = is_string($_GET['status'] ?? null) ? trim($_GET['status']) : '';
if (!in_array($statusFilter, $allowedStatuses, true)) {
    $statusFilter = '';
}

$sql = "SELECT s.id, s.nome, s.email, s.assunto, s.mensagem, s.status, s.criado_em,
               r.resposta, r.respondido_em, r.atendente_id, f.NOME_FUNCIONARIO AS atendente_nome
        FROM suporte_solicitacoes s
        LEFT JOIN (
            SELECT sr.solicitacao_id, sr.resposta, sr.respondido_em, sr.atendente_id
            FROM suporte_respostas sr
            INNER JOIN (
                SELECT solicitacao_id, MAX(id) AS resposta_id
                FROM suporte_respostas
                GROUP BY solicitacao_id
            ) latest ON latest.resposta_id = sr.id
        ) r ON r.solicitacao_id = s.id
        LEFT JOIN FUNCIONARIOS f ON f.ID_FUNCIONARIO = r.atendente_id";
if ($statusFilter !== '') {
    $sql .= ' WHERE s.status = :status';
}
$sql .= ' ORDER BY s.criado_em DESC, s.id DESC';
$stmt = $conn->prepare($sql);
if ($statusFilter !== '') {
    $stmt->bindValue(':status', $statusFilter, PDO::PARAM_STR);
}
$stmt->execute();
$solicitacoes = $stmt->fetchAll(PDO::FETCH_ASSOC);
$csrfToken = payment_session_token();
$feedback = '';
$feedbackKind = '';
if (isset($_GET['sucesso'])) {
    $feedback = 'Resposta enviada por e-mail e solicitação atualizada.';
    $feedbackKind = 'success';
} elseif (isset($_GET['erro'])) {
    $feedback = 'Não foi possível enviar a resposta. Verifique a mensagem e tente novamente.';
    $feedbackKind = 'error';
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Solicitações de suporte | Prime Coffee</title>
    <style>
        :root {
            --support-coffee: #4a260c;
            --support-deep: #24160b;
            --support-brown: #7a4a1b;
            --support-gold: #d2a24d;
            --support-cream: #fffaf2;
            --support-muted: #7e6e5c;
            --support-border: #e7dcc8;
            --support-success: #2d7a47;
            --support-error: #a33d2e;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: rgb(50, 25, 8);
            color: var(--support-deep);
            font-family: Arial, sans-serif;
        }
        .support-page {
            width: min(1200px, 100%);
            margin: 104px auto 48px;
            padding: 28px 20px 48px;
        }
        .support-header {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 22px;
            color: var(--support-cream);
        }
        .support-header h1 {
            margin: 0 0 8px;
            color: var(--support-gold);
            font-size: clamp(1.7rem, 4vw, 2.4rem);
        }
        .support-header p { margin: 0; color: #d3bda5; }
        .support-header__actions {
            display: flex;
            align-items: flex-end;
            justify-content: flex-end;
            gap: 12px;
            flex-wrap: wrap;
        }
        .support-count {
            flex: 0 0 auto;
            padding: 9px 14px;
            border: 1px solid var(--support-gold);
            border-radius: 999px;
            color: var(--support-cream);
        }
        .support-filter { display: grid; gap: 5px; color: var(--support-cream); font-size: .85rem; }
        .support-filter select {
            min-height: 40px;
            padding: 8px 10px;
            border: 1px solid var(--support-gold);
            border-radius: 8px;
            background: var(--support-cream);
            color: var(--support-deep);
            font: inherit;
        }
        .support-feedback {
            margin: 0 0 18px;
            padding: 13px 16px;
            border-radius: 10px;
            background: #e8f4eb;
            color: #205a34;
        }
        .support-feedback.error { background: #f8e8e5; color: var(--support-error); }
        .support-list { display: grid; gap: 16px; }
        .support-card {
            min-width: 0;
            padding: clamp(16px, 3vw, 24px);
            border: 1px solid var(--support-border);
            border-radius: 14px;
            background: var(--support-cream);
            box-shadow: 0 12px 30px rgba(0, 0, 0, .16);
        }
        .support-card__top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 14px;
        }
        .support-card h2 {
            margin: 0 0 6px;
            color: var(--support-coffee);
            font-size: 1.15rem;
            overflow-wrap: anywhere;
        }
        .support-card__meta { color: var(--support-muted); font-size: .92rem; }
        .support-badge {
            flex: 0 0 auto;
            padding: 6px 11px;
            border-radius: 999px;
            font-size: .8rem;
            font-weight: 700;
        }
        .support-badge--pending { background: #fff0c8; color: #704b00; }
        .support-badge--answered { background: #dcefe1; color: #205a34; }
        .support-card__description {
            margin: 0;
            line-height: 1.6;
            overflow-wrap: anywhere;
            white-space: pre-wrap;
        }
        .support-card__details {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px 18px;
            margin: 14px 0;
            color: var(--support-muted);
            font-size: .9rem;
        }
        .support-card__answer {
            margin-top: 16px;
            padding: 14px;
            border-left: 4px solid var(--support-gold);
            border-radius: 8px;
            background: #f6efe3;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }
        .support-card__answer strong { display: block; margin-bottom: 6px; color: var(--support-coffee); }
        .support-actions { display: flex; justify-content: flex-end; margin-top: 18px; }
        .support-button {
            min-height: 42px;
            padding: 10px 16px;
            border: 0;
            border-radius: 8px;
            background: var(--support-brown);
            color: #fff;
            font: 700 14px Arial, sans-serif;
            cursor: pointer;
        }
        .support-button:hover, .support-button:focus-visible { background: var(--support-coffee); }
        .support-link-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }
        .support-link-button:hover, .support-link-button:focus-visible { color: #fff; }
        .support-empty {
            padding: 40px 20px;
            border: 1px dashed var(--support-gold);
            border-radius: 14px;
            color: var(--support-cream);
            text-align: center;
        }
        .support-dialog {
            width: min(560px, calc(100% - 24px));
            padding: 0;
            border: 0;
            border-radius: 14px;
            box-shadow: 0 24px 70px rgba(0, 0, 0, .35);
        }
        .support-dialog::backdrop { background: rgba(25, 13, 5, .72); }
        .support-dialog__content { padding: clamp(18px, 4vw, 28px); background: var(--support-cream); }
        .support-dialog h2 { margin: 0 0 8px; color: var(--support-coffee); }
        .support-dialog p { margin: 0 0 16px; color: var(--support-muted); }
        .support-dialog label { display: block; margin-bottom: 7px; font-weight: 700; }
        .support-dialog textarea {
            display: block;
            width: 100%;
            min-height: 170px;
            padding: 12px;
            border: 1px solid var(--support-border);
            border-radius: 8px;
            font: inherit;
            resize: vertical;
        }
        .support-dialog textarea:focus { outline: 3px solid rgba(210, 162, 77, .35); border-color: var(--support-gold); }
        .support-dialog__actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 16px; }
        .support-button--secondary { background: #e8dfd2; color: var(--support-deep); }
        @media (max-width: 760px) {
            .support-page { margin-top: 112px; padding: 22px 14px 36px; }
            .support-header { align-items: flex-start; flex-direction: column; }
            .support-header__actions { width: 100%; justify-content: flex-start; }
        }
        @media (max-width: 520px) {
            .support-card__top { flex-direction: column-reverse; }
            .support-card__details { grid-template-columns: 1fr; }
            .support-header__actions { align-items: stretch; flex-direction: column; }
            .support-filter select, .support-header__actions .support-button { width: 100%; }
            .support-actions .support-button { width: 100%; }
            .support-dialog__actions { flex-direction: column-reverse; }
            .support-dialog__actions .support-button { width: 100%; }
        }
    </style>
</head>
<body>
    
<?php include_once __DIR__ . '/../DIR_HOME/UL_GRAFICO.php'; ?>

<main class="support-page">
    <header class="support-header">
        <div>
            <h1>Solicitações de suporte</h1>
            <p>Consulte as mensagens recebidas e responda ao solicitante por e-mail.</p>
        </div>
        <div class="support-header__actions">
            <span class="support-count"><?= count($solicitacoes) ?> chamado(s)</span>
            <form method="get">
                <label class="support-filter" for="status-filter">Filtrar por status
                    <select id="status-filter" name="status" onchange="this.form.submit()">
                        <option value="">Todos</option>
                        <?php foreach ($allowedStatuses as $status): ?>
                            <option value="<?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>" <?= $statusFilter === $status ? 'selected' : '' ?>>
                                <?= htmlspecialchars($status === 'Pendente' ? 'Pendentes' : 'Respondidos', ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </form>
            <a class="support-button support-link-button" href="../Home/HomeFuncionario.php">Voltar ao Menu</a>
        </div>
    </header>

    <?php if ($feedback !== ''): ?>
        <p class="support-feedback<?= $feedbackKind === 'error' ? ' error' : '' ?>" role="status"><?= htmlspecialchars($feedback, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if (!$solicitacoes): ?>
        <section class="support-empty">
            <h2><?= $statusFilter === '' ? 'Nenhuma solicitação recebida' : 'Nenhum chamado encontrado' ?></h2>
            <p><?= $statusFilter === '' ? 'As novas mensagens aparecerão aqui.' : 'Não há solicitações com o status selecionado.' ?></p>
        </section>
    <?php else: ?>
        <section class="support-list" aria-label="Solicitações recebidas">
            <?php foreach ($solicitacoes as $solicitacao): ?>
                <?php
                $respondida = $solicitacao['status'] === 'Respondido';
                $criadoEm = strtotime((string) $solicitacao['criado_em']);
                ?>
                <article class="support-card">
                    <div class="support-card__top">
                        <div>
                            <h2>#<?= (int) $solicitacao['id'] ?> — <?= htmlspecialchars((string) $solicitacao['assunto'], ENT_QUOTES, 'UTF-8') ?></h2>
                            <div class="support-card__meta"><?= htmlspecialchars((string) $solicitacao['nome'], ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars((string) $solicitacao['email'], ENT_QUOTES, 'UTF-8') ?></div>
                        </div>
                        <span class="support-badge <?= $respondida ? 'support-badge--answered' : 'support-badge--pending' ?>"><?= $respondida ? 'Respondido' : 'Pendente' ?></span>
                    </div>
                    <div class="support-card__details">
                        <span>Abertura: <?= $criadoEm === false ? 'Data indisponível' : htmlspecialchars(date('d/m/Y H:i', $criadoEm), ENT_QUOTES, 'UTF-8') ?></span>
                        <?php if ($respondida): ?>
                            <?php $respondidoEm = strtotime((string) $solicitacao['respondido_em']); ?>
                            <span>Resposta: <?= $respondidoEm === false ? 'Data indisponível' : htmlspecialchars(date('d/m/Y H:i', $respondidoEm), ENT_QUOTES, 'UTF-8') ?><?= $solicitacao['atendente_nome'] ? ' · ' . htmlspecialchars((string) $solicitacao['atendente_nome'], ENT_QUOTES, 'UTF-8') : '' ?></span>
                        <?php endif; ?>
                    </div>
                    <p class="support-card__description"><?= htmlspecialchars((string) $solicitacao['mensagem'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php if ($respondida): ?>
                        <div class="support-card__answer"><strong>Resposta enviada</strong><?= htmlspecialchars((string) $solicitacao['resposta'], ENT_QUOTES, 'UTF-8') ?></div>
                    <?php else: ?>
                        <div class="support-actions">
                            <button class="support-button" type="button" data-reply
                                data-request-id="<?= (int) $solicitacao['id'] ?>"
                                data-request-subject="<?= htmlspecialchars((string) $solicitacao['assunto'], ENT_QUOTES, 'UTF-8') ?>"
                                data-request-name="<?= htmlspecialchars((string) $solicitacao['nome'], ENT_QUOTES, 'UTF-8') ?>">
                                Responder
                            </button>
                        </div>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>
</main>

<dialog class="support-dialog" id="reply-dialog" aria-labelledby="reply-title">
    <form class="support-dialog__content" method="post" action="processar_resposta_suporte.php">
        <h2 id="reply-title">Responder solicitação</h2>
        <p id="reply-recipient"></p>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="solicitacao_id" id="reply-request-id">
        <label for="reply-message">Sua resposta</label>
        <textarea name="resposta" id="reply-message" maxlength="10000" required></textarea>
        <div class="support-dialog__actions">
            <button class="support-button support-button--secondary" type="button" data-close-dialog>Voltar</button>
            <button class="support-button" type="submit">Enviar resposta</button>
        </div>
    </form>
</dialog>
<script>
const replyDialog = document.getElementById('reply-dialog');
const replyForm = replyDialog.querySelector('form');
document.querySelectorAll('[data-reply]').forEach((button) => {
    button.addEventListener('click', () => {
        document.getElementById('reply-request-id').value = button.dataset.requestId;
        document.getElementById('reply-recipient').textContent =
            `Para: ${button.dataset.requestName} — ${button.dataset.requestSubject}`;
        document.getElementById('reply-message').value = '';
        replyDialog.showModal();
        document.getElementById('reply-message').focus();
    });
});
document.querySelector('[data-close-dialog]').addEventListener('click', () => replyDialog.close());
replyForm.addEventListener('submit', (event) => {
    const message = document.getElementById('reply-message').value.trim();
    if (!message) {
        event.preventDefault();
        document.getElementById('reply-message').focus();
    }
});
</script>

<?php include_once __DIR__ . '/../DIR_HOME/Rodape.php'; ?>
</body>
</html>
