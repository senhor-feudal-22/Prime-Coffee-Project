<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$cargo = strtolower(trim((string) ($_SESSION['cargo'] ?? '')));
if (($_SESSION['logado'] ?? false) !== true || !in_array($cargo, ['suporte', 'gerente'], true)
    || filter_var($_SESSION['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false
) {
    http_response_code(403);
    exit('Acesso negado.');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Método não permitido.');
}

require_once __DIR__ . '/../../../sql/conecta.php';
require_once __DIR__ . '/../../Clientes/Processos/payment_security.php';
require_once __DIR__ . '/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;

if (!is_string($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Sessão expirada. Atualize a página e tente novamente.');
}
require_valid_csrf($_POST['csrf_token']);

$requestId = filter_var($_POST['solicitacao_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$answer = is_string($_POST['resposta'] ?? null) ? trim($_POST['resposta']) : '';
if ($requestId === false || $answer === '' || strlen($answer) > 10000) {
    header('Location: solicitacoes_suporte.php?erro=validacao');
    exit;
}

try {
    $conn->beginTransaction();

    $requestStmt = $conn->prepare(
        'SELECT id, nome, email, assunto, status
         FROM suporte_solicitacoes
         WHERE id = ?
         FOR UPDATE'
    );
    $requestStmt->execute([$requestId]);
    $request = $requestStmt->fetch(PDO::FETCH_ASSOC);
    if (!$request) {
        throw new RuntimeException('Solicitação de suporte não encontrada.');
    }
    if ($request['status'] !== 'Pendente') {
        throw new RuntimeException('A solicitação já foi respondida.');
    }
    if (!filter_var($request['email'], FILTER_VALIDATE_EMAIL)) {
        throw new RuntimeException('O endereço de e-mail da solicitação é inválido.');
    }

    $historyStmt = $conn->prepare(
        'INSERT INTO suporte_respostas (solicitacao_id, resposta, atendente_id)
         VALUES (?, ?, ?)'
    );
    $historyStmt->execute([$requestId, $answer, (int) $_SESSION['id']]);

    $updateStmt = $conn->prepare(
        "UPDATE suporte_solicitacoes SET status = 'Respondido' WHERE id = ? AND status = 'Pendente'"
    );
    $updateStmt->execute([$requestId]);
    if ($updateStmt->rowCount() !== 1) {
        throw new RuntimeException('Não foi possível atualizar o status da solicitação.');
    }

    // Configure SMTP_HOST, SMTP_PORT, SMTP_USERNAME, SMTP_PASSWORD, SMTP_ENCRYPTION (tls|ssl),
    // SMTP_FROM_EMAIL and SMTP_FROM_NAME in the PHP process environment.
    $smtpHost = trim((string) getenv('SMTP_HOST'));
    $smtpUsername = trim((string) getenv('SMTP_USERNAME'));
    $smtpPassword = (string) getenv('SMTP_PASSWORD');
    $smtpFrom = trim((string) (getenv('SMTP_FROM_EMAIL') ?: $smtpUsername));
    $smtpFromName = trim((string) (getenv('SMTP_FROM_NAME') ?: 'Prime Coffee'));
    $smtpEncryption = strtolower(trim((string) (getenv('SMTP_ENCRYPTION') ?: 'tls')));
    $smtpPort = filter_var(getenv('SMTP_PORT') ?: '587', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 65535]]);

    if ($smtpHost === '' || $smtpUsername === '' || $smtpPassword === '' || !filter_var($smtpFrom, FILTER_VALIDATE_EMAIL)
        || !in_array($smtpEncryption, ['tls', 'ssl'], true) || $smtpPort === false
    ) {
        throw new RuntimeException('Configuração SMTP ausente ou inválida.');
    }

    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = $smtpHost;
    $mail->SMTPAuth = true;
    $mail->Username = $smtpUsername;
    $mail->Password = $smtpPassword;
    $mail->SMTPSecure = $smtpEncryption === 'ssl' ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = $smtpPort;
    $mail->Timeout = 15;
    $mail->CharSet = PHPMailer::CHARSET_UTF8;
    $mail->setFrom($smtpFrom, $smtpFromName);
    $mail->addAddress((string) $request['email'], (string) $request['nome']);
    $mail->isHTML(true);

    $safeName = htmlspecialchars((string) $request['nome'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $safeSubject = htmlspecialchars((string) $request['assunto'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $safeAnswer = nl2br(htmlspecialchars($answer, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
    $mail->Subject = 'Resposta à sua solicitação: ' . (string) $request['assunto'];
    $mail->Body = '<!doctype html><html lang="pt-BR"><body style="font-family:Arial,sans-serif;color:#24160b;line-height:1.6">'
        . '<h1 style="color:#4a260c">Prime Coffee — Suporte</h1>'
        . '<p>Olá, ' . $safeName . '.</p>'
        . '<p>Respondemos à sua solicitação sobre <strong>' . $safeSubject . '</strong>:</p>'
        . '<div style="padding:16px;border-left:4px solid #d2a24d;background:#fffaf2">' . $safeAnswer . '</div>'
        . '<p>Atenciosamente,<br>Equipe Prime Coffee</p></body></html>';
    $mail->AltBody = "Olá, {$request['nome']}.\n\nResposta sobre \"{$request['assunto']}\":\n\n{$answer}\n\nAtenciosamente,\nEquipe Prime Coffee";
    $mail->send();

    $conn->commit();
    header('Location: solicitacoes_suporte.php?sucesso=1');
    exit;
} catch (Throwable $error) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    error_log('Prime Coffee support reply failed: ' . $error->getMessage());
    header('Location: solicitacoes_suporte.php?erro=envio');
    exit;
}
