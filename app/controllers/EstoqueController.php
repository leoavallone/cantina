<?php

use App\core\Controller;

class EstoqueController extends Controller
{
    public function index(array $params = []): void
    {
        $this->requireAuth();
        $model = $this->model('Estoque');
        $this->json($model->getDataEstoque());
    }

    public function criar(array $params = []): void
    {
        $this->requireAuth();
        $body = $this->getBody();

        if (empty($body['nome'])) {
            $this->error('Campo nome é obrigatório');
            return;
        }

        $model = $this->model('Estoque');
        $model->createEstoque($body['nome'], $body['descricao'] ?? '', $body['quantidade'] ?? 0);
        $this->json(['message' => 'Item de estoque criado com sucesso', 'nome' => $body['nome']], 201);
    }

    public function editar(array $params = []): void
    {
        $this->requireAuth();

        if (empty($params['id'])) {
            $this->error('Id do estoque não informado');
            return;
        }

        $body  = $this->getBody();
        $model = $this->model('Estoque');
        $model->editarEstoque(
            $params['id'],
            $body['nome']       ?? '',
            $body['descricao']  ?? '',
            $body['quantidade'] ?? 0
        );
        $this->json(['message' => 'Item de estoque atualizado com sucesso']);
    }

    public function deletar(array $params = []): void
    {
        $this->requireAuth();

        if (empty($params['id'])) {
            $this->error('Id do estoque não informado');
            return;
        }

        $model = $this->model('Estoque');
        $model->deletarEstoque($params['id']);
        $this->json(['message' => 'Item de estoque removido com sucesso']);
    }
}