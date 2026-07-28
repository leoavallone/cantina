<?php

use App\core\Controller;

class PedidoController extends Controller
{
    public function index(array $params = []): void
    {
        $this->requireAuth();
        $model = $this->model('Pedido');
        $this->json($model->getDataPedido());
    }

    public function finalizar(array $params = []): void
    {
        $this->requireAuth();

        if (empty($params['id'])) {
            $this->error('Id do pedido não informado');
            return;
        }

        $model = $this->model('Pedido');
        $model->finalizarPedido($params['id']);
        $this->json(['message' => 'Pedido finalizado com sucesso']);
    }
}