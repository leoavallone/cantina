<?php

use App\core\Controller;

class LoginController extends Controller
{
    public function login(array $params = []): void
    {
        $body = $this->getBody();

        if (empty($body['email']) || empty($body['password'])) {
            $this->error('E-mail e senha são obrigatórios');
            return;
        }

        $loginModel = $this->model('Login');
        $user       = $loginModel->getDataUser($body['email']);

        if (!$user || !password_verify($body['password'], $user['password'])) {
            $this->error('Credenciais inválidas', 401);
            return;
        }

        $token = $this->generateToken([
            'id'    => $user['id'],
            'login' => $user['login'],
            'email' => $user['email'],
            'role'  => $user['role'] ?? null,
        ]);

        $this->json([
            'token' => $token,
            'user'  => [
                'id'    => $user['id'],
                'login' => $user['login'],
                'email' => $user['email'],
                'role'  => $user['role'] ?? null,
            ],
        ]);
    }
}