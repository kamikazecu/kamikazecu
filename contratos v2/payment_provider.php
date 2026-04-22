<?php

function getPaymentConfig(): array
{
    return [
        'mode' => getenv('PAYMENT_MODE') ?: 'mock',
        'tropipay_base_url' => getenv('TROPIPAY_BASE_URL') ?: 'https://api.tropipay.com/v1',
        'tropipay_api_key' => getenv('TROPIPAY_API_KEY') ?: '',
        'cubapay_base_url' => getenv('CUBAPAY_BASE_URL') ?: 'https://api.cubapay.example/v1',
        'cubapay_api_key' => getenv('CUBAPAY_API_KEY') ?: '',
    ];
}

function sendPayout(string $provider, array $payload): array
{
    $config = getPaymentConfig();

    if ($config['mode'] !== 'live') {
        return [
            'success' => true,
            'provider' => $provider,
            'provider_reference' => 'MOCK-' . strtoupper($provider) . '-' . time(),
            'message' => 'Transferencia simulada ejecutada en modo demo.',
            'raw_response' => json_encode(['status' => 'accepted', 'mode' => 'mock']),
        ];
    }

    $providerConfig = resolveProviderConfig($provider, $config);

    if (!$providerConfig['base_url'] || !$providerConfig['api_key']) {
        return [
            'success' => false,
            'provider' => $provider,
            'provider_reference' => null,
            'message' => 'Faltan credenciales del proveedor en variables de entorno.',
            'raw_response' => null,
        ];
    }

    $url = $providerConfig['base_url'] . $providerConfig['endpoint'];

    $response = httpPostJson($url, $payload, [
        'Authorization: Bearer ' . $providerConfig['api_key'],
        'Content-Type: application/json',
    ]);

    if (!$response['ok']) {
        return [
            'success' => false,
            'provider' => $provider,
            'provider_reference' => null,
            'message' => 'Error al ejecutar payout con API real.',
            'raw_response' => $response['body'],
        ];
    }

    $decoded = json_decode($response['body'], true);

    return [
        'success' => true,
        'provider' => $provider,
        'provider_reference' => $decoded['id'] ?? $decoded['reference'] ?? ('LIVE-' . time()),
        'message' => 'Transferencia procesada por API real.',
        'raw_response' => $response['body'],
    ];
}

function resolveProviderConfig(string $provider, array $config): array
{
    if ($provider === 'tropipay') {
        return [
            'base_url' => $config['tropipay_base_url'],
            'api_key' => $config['tropipay_api_key'],
            'endpoint' => '/payouts',
        ];
    }

    return [
        'base_url' => $config['cubapay_base_url'],
        'api_key' => $config['cubapay_api_key'],
        'endpoint' => '/transfers/outbound',
    ];
}

function httpPostJson(string $url, array $payload, array $headers): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_TIMEOUT => 25,
    ]);

    $body = curl_exec($ch);
    $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($body === false) {
        return ['ok' => false, 'status_code' => 0, 'body' => $error];
    }

    return ['ok' => $statusCode >= 200 && $statusCode < 300, 'status_code' => $statusCode, 'body' => $body];
}
