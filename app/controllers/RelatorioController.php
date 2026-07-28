<?php

use App\core\Controller;

class RelatorioController extends Controller
{
    /**
     * Lista todos os cardápios (para o frontend montar o seletor de relatório).
     */
    public function index(array $params = []): void
    {
        $this->requireAuth();
        $model = $this->model('Cardapio');
        $this->json($model->getDataCardapio());
    }

    /**
     * Retorna os pedidos finalizados de um cardápio específico.
     * GET /relatorio/{id}
     */
    public function getRelatorio(array $params = []): void
    {
        $this->requireAuth();

        if (empty($params['id'])) {
            $this->error('Id do cardápio não informado');
            return;
        }

        $model = $this->model('Relatorio');
        $this->json($model->getDataRelatorio($params['id']));
    }
}