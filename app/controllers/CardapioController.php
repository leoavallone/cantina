<?php

use App\core\Controller;

class CardapioController extends Controller
{
    public function index(array $params = []): void
    {
        $this->requireAuth();
        $model = $this->model('Cardapio');
        $this->json($model->getDataCardapio());
    }

    public function criar(array $params = []): void
    {
        $this->requireAuth();
        $body = $this->getBody();

        if (empty($body['descricao']) || empty($body['data']) || !isset($body['status'])) {
            $this->error('Campos descricao, data e status são obrigatórios');
            return;
        }

        $model = $this->model('Cardapio');
        $model->createCardapio($body['descricao'], $body['data'], $body['status']);
        $this->json(['message' => 'Cardápio criado com sucesso', 'descricao' => $body['descricao']], 201);
    }

    public function editar(array $params = []): void
    {
        $this->requireAuth();

        if (empty($params['id'])) {
            $this->error('Id do cardápio não informado');
            return;
        }

        $body  = $this->getBody();
        $model = $this->model('Cardapio');
        $model->editarCardapio($params['id'], $body['descricao'] ?? '', $body['status'] ?? 0);
        $this->json(['message' => 'Cardápio atualizado com sucesso']);
    }

    public function deletar(array $params = []): void
    {
        $this->requireAuth();

        if (empty($params['id'])) {
            $this->error('Id do cardápio não informado');
            return;
        }

        $model = $this->model('Cardapio');
        $model->deletarCardapio($params['id']);
        $this->json(['message' => 'Cardápio removido com sucesso']);
    }

    public function listarItens(array $params = []): void
    {
        $this->requireAuth();
        $model = $this->model('Cardapio');
        $this->json($model->getDataItemCardapio($params['id']));
    }

    public function criarItem(array $params = []): void
    {
        $this->requireAuth();

        if (empty($params['id'])) {
            $this->error('Id do cardápio não informado');
            return;
        }

        $body = $this->getBody();

        if (empty($body['nome']) || empty($body['categoria'])) {
            $this->error('Campos nome e categoria são obrigatórios');
            return;
        }

        $model = $this->model('Cardapio');
        $model->createItemCardapio(
            $params['id'],
            $body['nome'],
            $body['categoria'],
            $body['quantidade'] ?? 0,
            $body['preco']      ?? 0,
            $body['descricao']  ?? ''
        );
        $this->json(['message' => 'Item criado com sucesso', 'nome' => $body['nome']], 201);
    }

    public function atualizarItem(array $params = []): void
    {
        $this->requireAuth();

        if (empty($params['id'])) {
            $this->error('Id do item não informado');
            return;
        }

        $body  = $this->getBody();
        $model = $this->model('Cardapio');
        $model->updateItemCardapio(
            $params['id'],
            $body['nome']       ?? '',
            $body['descricao']  ?? '',
            $body['preco']      ?? 0,
            $body['quantidade'] ?? 0
        );
        $this->json(['message' => 'Item atualizado com sucesso']);
    }

    public function deletarItem(array $params = []): void
    {
        $this->requireAuth();

        if (empty($params['id'])) {
            $this->error('Id do item não informado');
            return;
        }

        $model = $this->model('Cardapio');
        $model->deletarItemCardapio($params['id']);
        $this->json(['message' => 'Item removido com sucesso']);
    }
}