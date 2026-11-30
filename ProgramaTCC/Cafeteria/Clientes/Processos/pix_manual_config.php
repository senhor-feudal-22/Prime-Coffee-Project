<?php
declare(strict_types=1);

/**
 * Configuração centralizada do PIX Manual (sem gateway externo).
 * Altere aqui para atualizar chave/código em todo o sistema.
 */
const PIX_MANUAL_KEY = 'vendasaugusto09@gmail.com';
const PIX_MANUAL_METHOD = 'PIX Manual';

function pix_manual_tlv(string $id, string $value): string
{
    return $id . str_pad((string) strlen($value), 2, '0', STR_PAD_LEFT) . $value;
}

function pix_manual_crc16(string $payload): string
{
    $crc = 0xFFFF;
    for ($index = 0, $length = strlen($payload); $index < $length; $index++) {
        $crc = ($crc ^ (ord($payload[$index]) << 8)) & 0xFFFF;
        for ($bit = 0; $bit < 8; $bit++) {
            $crc = ($crc & 0x8000)
                ? (($crc << 1) ^ 0x1021) & 0xFFFF
                : ($crc << 1) & 0xFFFF;
        }
    }

    return strtoupper(str_pad(dechex($crc), 4, '0', STR_PAD_LEFT));
}

function pix_manual_payload(float $amount, int $orderId): string
{
    if ($amount <= 0 || $orderId < 1) {
        throw new InvalidArgumentException('O valor e o identificador do pedido PIX devem ser positivos.');
    }

    $merchantAccount = pix_manual_tlv('00', 'BR.GOV.BCB.PIX')
        . pix_manual_tlv('01', PIX_MANUAL_KEY);
    $transactionId = 'PC' . $orderId;
    $additionalData = pix_manual_tlv('05', $transactionId);
    $payload = pix_manual_tlv('00', '01')
        . pix_manual_tlv('26', $merchantAccount)
        . pix_manual_tlv('52', '0000')
        . pix_manual_tlv('53', '986')
        . pix_manual_tlv('54', number_format($amount, 2, '.', ''))
        . pix_manual_tlv('58', 'BR')
        . pix_manual_tlv('59', 'PRIME COFFEE')
        . pix_manual_tlv('60', 'SAO PAULO')
        . pix_manual_tlv('62', $additionalData)
        . '6304';

    return $payload . pix_manual_crc16($payload);
}
