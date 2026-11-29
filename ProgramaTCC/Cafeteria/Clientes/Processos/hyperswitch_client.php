<?php
declare(strict_types=1);

function hyperswitch_configuration(): array
{
    $apiKey = getenv('HYPERSWITCH_API_KEY');
    $profileId = getenv('HYPERSWITCH_PROFILE_ID');
    $publishableKey = getenv('HYPERSWITCH_PUBLISHABLE_KEY');
    $baseUrl = rtrim((string) (getenv('HYPERSWITCH_BASE_URL') ?: 'https://sandbox.hyperswitch.io'), '/');

    if (!$apiKey || !$profileId || !$publishableKey) {
        throw new RuntimeException('Configure HYPERSWITCH_API_KEY, HYPERSWITCH_PROFILE_ID e HYPERSWITCH_PUBLISHABLE_KEY.');
    }

    if (!in_array($baseUrl, ['https://sandbox.hyperswitch.io', 'https://api.hyperswitch.io'], true)) {
        throw new RuntimeException('HYPERSWITCH_BASE_URL deve ser o endpoint sandbox ou produção oficial.');
    }

    if (!function_exists('curl_init')) {
        throw new RuntimeException('A extensão cURL do PHP precisa estar habilitada.');
    }

    return [
        'api_key' => $apiKey,
        'profile_id' => $profileId,
        'publishable_key' => $publishableKey,
        'base_url' => $baseUrl,
    ];
}

function hyperswitch_create_payment(array $order, string $trackingCode): array
{
    $config = hyperswitch_configuration();
    $appBaseUrl = rtrim((string) (getenv('APP_BASE_URL') ?: 'http://localhost/ProgramaTCC'), '/');
    if (!preg_match('#^https?://[A-Za-z0-9.-]+(?::[0-9]+)?(?:/[A-Za-z0-9._~-]+)*$#', $appBaseUrl)) {
        throw new RuntimeException('APP_BASE_URL deve ser uma URL base HTTP(S) válida.');
    }

    $payload = [
        'amount' => (int) round((float) $order['total_pedido'] * 100),
        'currency' => 'BRL',
        'profile_id' => $config['profile_id'],
        'description' => 'Pedido Prime Coffee #' . (int) $order['id'],
        'return_url' => $appBaseUrl . '/Cafeteria/Clientes/Home/public/success.php?codigo=' . rawurlencode($trackingCode),
        'metadata' => [
            'order_id' => (int) $order['id'],
        ],
    ];

    if (!empty($order['cliente_id'])) {
        $payload['customer_id'] = 'cliente_' . (int) $order['cliente_id'];
    }

    $handle = curl_init($config['base_url'] . '/payments');
    curl_setopt_array($handle, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Accept: application/json',
            'api-key: ' . $config['api_key'],
        ],
        CURLOPT_POSTFIELDS => json_encode($payload, JSON_THROW_ON_ERROR),
    ]);

    $response = curl_exec($handle);
    $httpStatus = (int) curl_getinfo($handle, CURLINFO_HTTP_CODE);
    $curlError = curl_error($handle);
    curl_close($handle);

    if ($response === false) {
        throw new RuntimeException('Não foi possível conectar ao serviço de pagamento: ' . $curlError);
    }

    try {
        $body = json_decode($response, true, 32, JSON_THROW_ON_ERROR);
    } catch (JsonException) {
        throw new RuntimeException('O serviço de pagamento retornou uma resposta inválida.');
    }

    if ($httpStatus < 200 || $httpStatus >= 300 || empty($body['payment_id']) || empty($body['client_secret'])) {
        error_log('Hyperswitch payment creation failed with HTTP status ' . $httpStatus . '.');
        throw new RuntimeException('O pagamento não pôde ser iniciado. Verifique a configuração do gateway e tente novamente.');
    }

    return [
        'payment_id' => (string) $body['payment_id'],
        'client_secret' => (string) $body['client_secret'],
        'publishable_key' => $config['publishable_key'],
        'api_base_url' => $config['base_url'],
    ];
}
