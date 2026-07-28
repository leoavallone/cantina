<?php

namespace App\core;

/**
 * Define todas as rotas da API REST.
 * Formato: [método HTTP, padrão de URI, controller, action]
 * Parâmetros de rota usam a sintaxe {nome}.
 */
class Router
{
    private static array $routes = [
        // ── Autenticação ─────────────────────────────────────────────────
        ['POST',   '/auth/login',               'LoginController',    'login'],

        // ── Cardápio ─────────────────────────────────────────────────────
        ['GET',    '/cardapio',                  'CardapioController', 'index'],
        ['POST',   '/cardapio',                  'CardapioController', 'criar'],
        // rotas específicas antes das genéricas com {id}
        ['GET',    '/cardapio/{id}/itens',        'CardapioController', 'listarItens'],
        ['POST',   '/cardapio/{id}/itens',        'CardapioController', 'criarItem'],
        ['PUT',    '/cardapio/itens/{id}',        'CardapioController', 'atualizarItem'],
        ['DELETE', '/cardapio/itens/{id}',        'CardapioController', 'deletarItem'],
        ['PUT',    '/cardapio/{id}',              'CardapioController', 'editar'],
        ['DELETE', '/cardapio/{id}',              'CardapioController', 'deletar'],

        // ── Menu (cardápio ativo para pedidos) ───────────────────────────
        ['GET',    '/menu',                       'MenuController',     'index'],
        ['POST',   '/menu/pedido',                'MenuController',     'criarPedido'],
        ['PUT',    '/menu/quantidade',            'MenuController',     'atualizaQtdCardapio'],
        ['GET',    '/menu/{id}/itens',            'MenuController',     'searchByCat'],

        // ── Pedidos ──────────────────────────────────────────────────────
        ['GET',    '/pedido',                     'PedidoController',   'index'],
        ['PUT',    '/pedido/{id}/finalizar',      'PedidoController',   'finalizar'],

        // ── Estoque ──────────────────────────────────────────────────────
        ['GET',    '/estoque',                    'EstoqueController',  'index'],
        ['POST',   '/estoque',                    'EstoqueController',  'criar'],
        ['PUT',    '/estoque/{id}',               'EstoqueController',  'editar'],
        ['DELETE', '/estoque/{id}',               'EstoqueController',  'deletar'],

        // ── Relatório ────────────────────────────────────────────────────
        ['GET',    '/relatorio',                  'RelatorioController','index'],
        ['GET',    '/relatorio/{id}',             'RelatorioController','getRelatorio'],

        // ── Usuários ─────────────────────────────────────────────────────
        ['GET',    '/usuario',                    'UsuarioController',  'index'],
        ['POST',   '/usuario',                    'UsuarioController',  'criar'],
        ['PUT',    '/usuario/{id}',               'UsuarioController',  'editar'],
        ['DELETE', '/usuario/{id}',               'UsuarioController',  'deletar'],
    ];

    /**
     * Tenta casar o método + URI com uma rota registrada.
     * Retorna [controller, action, params] ou null se não encontrar.
     */
    public static function match(string $method, string $uri): ?array
    {
        foreach (self::$routes as [$routeMethod, $pattern, $controller, $action]) {
            if ($routeMethod !== strtoupper($method)) {
                continue;
            }

            $params = self::matchPattern($pattern, $uri);

            if ($params !== null) {
                return [$controller, $action, $params];
            }
        }

        return null;
    }

    private static function matchPattern(string $pattern, string $uri): ?array
    {
        // Extrai nomes dos parâmetros: {id}, {cardapioId} etc.
        preg_match_all('/\{([^}]+)\}/', $pattern, $names);

        // Converte o padrão em regex substituindo {param} por ([^/]+)
        $regex = preg_replace('/\{[^}]+\}/', '([^/]+)', $pattern);
        $regex = '#^' . $regex . '$#';

        if (!preg_match($regex, $uri, $matches)) {
            return null;
        }

        array_shift($matches); // remove o match completo

        return empty($names[1])
            ? []
            : array_combine($names[1], $matches);
    }
}
