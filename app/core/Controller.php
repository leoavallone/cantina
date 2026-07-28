<?php

namespace App\core;

abstract class Controller
{
    /**
     * Chave secreta JWT — troque por uma string longa e aleatória em produção.
     * Idealmente lida de uma variável de ambiente: getenv('JWT_SECRET')
     */
    private const JWT_SECRET = 'cantina_jwt_secret_mude_em_producao';
    private const JWT_EXPIRY = 86400; // 24 horas

    // ── Carregamento de model ──────────────────────────────────────────────

    public function model(string $model)
    {
        $model .= 'Model';
        require_once "app/models/{$model}.php";
        return new $model;
    }

    // ── Resposta JSON ─────────────────────────────────────────────────────

    protected function json($data, int $status = 200): void
    {
        http_response_code($status);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
    }

    protected function error(string $message, int $status = 400): void
    {
        $this->json(['error' => $message], $status);
    }

    // ── Leitura do corpo da requisição ────────────────────────────────────

    protected function getBody(): array
    {
        $input = file_get_contents('php://input');
        $data  = json_decode($input, true);
        return is_array($data) ? $data : [];
    }

    // ── Autenticação JWT ──────────────────────────────────────────────────

    protected function requireAuth(): array
    {
        $header = $this->getAuthorizationHeader();

        if (!preg_match('/Bearer\s+(.+)/i', $header, $matches)) {
            $this->error('Token não fornecido', 401);
            exit;
        }

        try {
            return JWT::decode($matches[1], self::JWT_SECRET);
        } catch (\RuntimeException $e) {
            $this->error('Token inválido ou expirado: ' . $e->getMessage(), 401);
            exit;
        }
    }

    protected function generateToken(array $payload): string
    {
        $payload['iat'] = time();
        $payload['exp'] = time() + self::JWT_EXPIRY;
        return JWT::encode($payload, self::JWT_SECRET);
    }

    // ── Helper interno ────────────────────────────────────────────────────

    private function getAuthorizationHeader(): string
    {
        // PHP-FPM geralmente expõe via $_SERVER
        if (!empty($_SERVER['HTTP_AUTHORIZATION'])) {
            return $_SERVER['HTTP_AUTHORIZATION'];
        }
        // Apache com RewriteRule E=HTTP_AUTHORIZATION (ver .htaccess)
        if (!empty($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
            return $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
        }
        // Fallback via getallheaders() (Apache mod_php)
        if (function_exists('getallheaders')) {
            $headers = getallheaders();
            return $headers['Authorization'] ?? $headers['authorization'] ?? '';
        }
        return '';
    }
}
