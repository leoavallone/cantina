<?php

namespace App\core;

/**
 * Implementação leve de JWT (HMAC-SHA256) sem dependências externas.
 */
class JWT
{
    public static function encode(array $payload, string $secret): string
    {
        $header  = self::b64u(json_encode(['typ' => 'JWT', 'alg' => 'HS256']));
        $payload = self::b64u(json_encode($payload));
        $sig     = self::b64u(hash_hmac('sha256', "{$header}.{$payload}", $secret, true));

        return "{$header}.{$payload}.{$sig}";
    }

    public static function decode(string $token, string $secret): array
    {
        $parts = explode('.', $token);

        if (count($parts) !== 3) {
            throw new \RuntimeException('Token malformado');
        }

        [$headerB64, $payloadB64, $sigB64] = $parts;

        $expected = self::b64u(hash_hmac('sha256', "{$headerB64}.{$payloadB64}", $secret, true));

        if (!hash_equals($expected, $sigB64)) {
            throw new \RuntimeException('Assinatura inválida');
        }

        $payload = json_decode(self::b64uDecode($payloadB64), true);

        if (!is_array($payload)) {
            throw new \RuntimeException('Payload inválido');
        }

        if (isset($payload['exp']) && $payload['exp'] < time()) {
            throw new \RuntimeException('Token expirado');
        }

        return $payload;
    }

    private static function b64u(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private static function b64uDecode(string $data): string
    {
        $pad = strlen($data) % 4;
        if ($pad) {
            $data .= str_repeat('=', 4 - $pad);
        }

        return base64_decode(strtr($data, '-_', '+/'));
    }
}
