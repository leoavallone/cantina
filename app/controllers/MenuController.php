<?php

use App\core\Controller;

class MenuController extends Controller
{
    /**
     * Retorna o cardápio ativo (status = 2).
     * GET /menu
     */
    public function index(array $params = []): void
    {
        $this->requireAuth();
        $model = $this->model('Menu');
        $menu  = $model->getDataMenu();

        if (empty($menu)) {
            $this->json(['message' => 'Nenhum cardápio ativo no momento', 'menu' => []]);
            return;
        }

        $this->json($menu);
    }

    /**
     * Cria um novo pedido.
     * POST /menu/pedido
     * Body: { cardapioId, itens, total, pagamento, nome, modalidade, observacao? }
     */
    public function criarPedido(array $params = []): void
    {
        $this->requireAuth();
        $body = $this->getBody();

        $required = ['cardapioId', 'itens', 'total', 'pagamento', 'nome', 'modalidade'];
        foreach ($required as $field) {
            if (!isset($body[$field])) {
                $this->error("Campo {$field} é obrigatório");
                return;
            }
        }

        $model = $this->model('Menu');
        $model->createPedido(
            $body['cardapioId'],
            $body['itens'],
            $body['total'],
            $body['pagamento'],
            $body['nome'],
            $body['modalidade'],
            $body['observacao'] ?? '',
            1
        );
        $this->json(['message' => 'Pedido criado com sucesso', 'nome' => $body['nome']], 201);
    }

    /**
     * Atualiza a quantidade dos itens do cardápio após um pedido.
     * PUT /menu/quantidade
     * Body: { cardapioId, carrinho: [{ nome, quantidade }] }
     */
    public function atualizaQtdCardapio(array $params = []): void
    {
        $this->requireAuth();
        $body = $this->getBody();

        if (empty($body['cardapioId']) || !isset($body['carrinho'])) {
            $this->error('cardapioId e carrinho são obrigatórios');
            return;
        }

        $carrinho = is_array($body['carrinho'])
            ? $body['carrinho']
            : json_decode($body['carrinho'], true);

        if (!is_array($carrinho)) {
            $this->error('Carrinho inválido');
            return;
        }

        $model = $this->model('Menu');
        foreach ($carrinho as $item) {
            $itemCardapio = $model->getItemByName($item['nome'], $body['cardapioId']);
            if ($itemCardapio) {
                $novaQuantidade = $itemCardapio[0]['quantidade'] - $item['quantidade'];
                $model->atualizaQtd($body['cardapioId'], $item['nome'], $novaQuantidade);
            }
        }

        $this->json(['message' => 'Quantidades atualizadas com sucesso']);
    }

    /**
     * Busca itens do cardápio ativo por categoria.
     * GET /menu/{id}/itens?categoria=xxx
     */
    public function searchByCat(array $params = []): void
    {
        $this->requireAuth();

        if (empty($params['id'])) {
            $this->error('Id do cardápio não informado');
            return;
        }

        $categoria = $_GET['categoria'] ?? '';
        if (empty($categoria)) {
            $this->error('Parâmetro de query "categoria" é obrigatório');
            return;
        }

        $model = $this->model('Menu');
        $this->json($model->searchItemMenuByCat($params['id'], $categoria));
    }
}