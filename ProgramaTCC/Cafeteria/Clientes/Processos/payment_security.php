<?php
declare(strict_types=1);

function payment_session_token(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return (string) $_SESSION['csrf_token'];
}

function require_valid_csrf(?string $token): void
{
    $expected = payment_session_token();
    if ($token === null || !hash_equals($expected, $token)) {
        http_response_code(403);
        exit('Sessão expirada. Atualize a página e tente novamente.');
    }
}

function order_tracking_secret(): string
{
    $secret = getenv('ORDER_TRACKING_SECRET');
    if ($secret !== false && $secret !== '') {
        if (strlen($secret) < 32) {
            throw new RuntimeException('ORDER_TRACKING_SECRET deve conter pelo menos 32 caracteres.');
        }
        return $secret;
    }

    if (strtolower((string) (getenv('APP_ENV') ?: 'development')) === 'production') {
        throw new RuntimeException('ORDER_TRACKING_SECRET é obrigatório em produção.');
    }

    global $conn;
    if (!isset($conn) || !$conn instanceof PDO) {
        throw new RuntimeException('Banco de dados indisponível para gerar a chave de rastreamento.');
    }

    $select = $conn->prepare('SELECT secret_value FROM primecoffee_secrets WHERE secret_name = ? LIMIT 1');
    $select->execute(['order_tracking']);
    $storedSecret = $select->fetchColumn();
    if (is_string($storedSecret) && strlen($storedSecret) >= 32) {
        return $storedSecret;
    }

    $generatedSecret = base64url_encode(random_bytes(48));
    $insert = $conn->prepare('INSERT IGNORE INTO primecoffee_secrets (secret_name, secret_value) VALUES (?, ?)');
    $insert->execute(['order_tracking', $generatedSecret]);
    $select->execute(['order_tracking']);
    $storedSecret = $select->fetchColumn();
    if (!is_string($storedSecret) || strlen($storedSecret) < 32) {
        throw new RuntimeException('Não foi possível persistir a chave de rastreamento.');
    }

    return $storedSecret;
}

function base64url_encode(string $value): string
{
    return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
}

function base64url_decode(string $value): string|false
{
    $padding = (4 - strlen($value) % 4) % 4;
    return base64_decode(strtr($value . str_repeat('=', $padding), '-_', '+/'), true);
}

function create_order_tracking_code(int $orderId, int $issuedAt): string
{
    $payload = json_encode([
        'order_id' => $orderId,
        'issued_at' => $issuedAt,
        'nonce' => bin2hex(random_bytes(12)),
    ], JSON_THROW_ON_ERROR);
    $encodedPayload = base64url_encode($payload);
    $signature = hash_hmac('sha256', $encodedPayload, order_tracking_secret(), true);

    return $encodedPayload . '.' . base64url_encode($signature);
}

function decode_order_tracking_code(string $code): ?array
{
    if (strlen($code) > 1024 || !preg_match('/^([A-Za-z0-9_-]+)\.([A-Za-z0-9_-]+)$/', $code, $matches)) {
        return null;
    }

    $payload = base64url_decode($matches[1]);
    $signature = base64url_decode($matches[2]);
    if ($payload === false || $signature === false) {
        return null;
    }

    $expected = hash_hmac('sha256', $matches[1], order_tracking_secret(), true);
    if (!hash_equals($expected, $signature)) {
        return null;
    }

    try {
        $data = json_decode($payload, true, 8, JSON_THROW_ON_ERROR);
    } catch (JsonException) {
        return null;
    }

    if (!is_array($data)
        || !isset($data['order_id'], $data['issued_at'], $data['nonce'])
        || !is_int($data['order_id'])
        || $data['order_id'] < 1
        || !is_int($data['issued_at'])
        || !is_string($data['nonce'])
    ) {
        return null;
    }

    return $data;
}

function tracking_code_matches_order(string $code, array $order): bool
{
    $data = decode_order_tracking_code($code);

    return $data !== null
        && (int) $order['id'] === $data['order_id']
        && hash_equals((string) ($order['codigo_rastreio'] ?? ''), $code);
}

function order_status_label(string $status): string
{
    return [
        'Aguardando Pagamento' => 'Pendente',
        'Aguardando Aprovação' => 'Pendente',
        'pendente' => 'Pendente',
        'Em Preparo' => 'Em preparo',
        'A Caminho' => 'Saiu para entrega',
        'Entregue' => 'Concluído',
        'Cancelado' => 'Cancelado',
        'Solicitou Cancelamento' => 'Cancelamento solicitado',
    ][$status] ?? $status;
}

function is_payment_status_confirmed(?string $statusPagamento): bool
{
    $value = strtolower(trim((string) $statusPagamento));
    return $value === 'pago';
}

function is_payment_status_pending(?string $statusPagamento, ?string $statusPedido = null): bool
{
    $statusPedido = trim((string) $statusPedido);
    if ($statusPedido === 'Aguardando Pagamento') {
        return true;
    }

    $value = strtolower(trim((string) $statusPagamento));
    return in_array($value, ['pendente', 'iniciando', 'aguardando', 'aguardando pagamento'], true);
}

function payment_status_label(string $status): string
{
    $normalized = strtolower(trim($status));
    $map = [
        'na_entrega' => 'Pagamento na entrega',
        'pendente' => 'Pagamento pendente',
        'iniciando' => 'Preparando pagamento',
        'aguardando' => 'Aguardando confirmação',
        'aguardando pagamento' => 'Pagamento pendente',
        'pago' => 'Confirmado',
        'falhou' => 'Não confirmado',
        'reembolso_pendente' => 'Estorno em processamento',
        'reembolso_parcial' => 'Estorno parcial',
        'estornado' => 'Estornado',
    ];

    return $map[$normalized] ?? $status;
}