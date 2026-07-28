<?php

use App\core\Controller;

class UsuarioController extends Controller
{
    public function index(array $params = []): void
    {
        $this->requireAuth();
        $model = $this->model('Usuario');
        $users = $model->getDataUser();

        // Remove o hash de senha da resposta por segurança
        $users = array_map(static function (array $user): array {
            unset($user['password']);
            return $user;
        }, $users);

        $this->json($users);
    }

    public function criar(array $params = []): void
    {
        $this->requireAuth();
        $body = $this->getBody();

        foreach (['login', 'email', 'password', 'nivel'] as $field) {
            if (empty($body[$field])) {
                $this->error("Campo {$field} é obrigatório");
                return;
            }
        }

        $model = $this->model('Usuario');
        $model->createUser(
            $body['login'],
            $body['email'],
            password_hash($body['password'], PASSWORD_DEFAULT),
            $body['nivel'],
            $body['nivel']
        );
        $this->json(['message' => 'Usuário criado com sucesso', 'login' => $body['login']], 201);
    }

    public function editar(array $params = []): void
    {
        $this->requireAuth();

        if (empty($params['id'])) {
            $this->error('Id do usuário não informado');
            return;
        }

        $body     = $this->getBody();
        $password = !empty($body['password'])
            ? password_hash($body['password'], PASSWORD_DEFAULT)
            : '';

        $model = $this->model('Usuario');
        $model->editarUser(
            $params['id'],
            $body['login']  ?? '',
            $body['email']  ?? '',
            $password,
            $body['status'] ?? 1,
            $body['nivel']  ?? ''
        );
        $this->json(['message' => 'Usuário atualizado com sucesso']);
    }

    public function deletar(array $params = []): void
    {
        $this->requireAuth();

        if (empty($params['id'])) {
            $this->error('Id do usuário não informado');
            return;
        }

        $model = $this->model('Usuario');
        $model->deletarUser($params['id']);
        $this->json(['message' => 'Usuário removido com sucesso']);
    }
}