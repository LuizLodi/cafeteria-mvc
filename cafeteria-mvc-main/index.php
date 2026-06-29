<?php

define('ROOT', __DIR__);
require_once ROOT . '/config/bootstrap.php';

$rotas = [
    'home'     => 'HomeController',
    'cliente'  => 'ClienteController',
    'produto'  => 'ProdutoController',
    'feedback' => 'FeedbackController',
];

$controller = $_GET['controller'] ?? 'home';
$action     = $_GET['action'] ?? 'index';

if (!isset($rotas[$controller])) {
    http_response_code(404);
    view('erro', ['mensagem' => 'Página não encontrada.'], 'Erro 404');
    exit;
}

$classe = $rotas[$controller];

if ($classe === 'HomeController') {
    view('home', [], 'Início');
    exit;
}

$instancia = new $classe();

if (!method_exists($instancia, $action)) {
    http_response_code(404);
    view('erro', ['mensagem' => 'Ação inválida.'], 'Erro 404');
    exit;
}

$instancia->$action();