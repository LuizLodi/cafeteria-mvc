<?php

function e($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

function url(string $controller, string $action = 'index', array $params = []): string
{
    $query = array_merge(['controller' => $controller, 'action' => $action], $params);
    return 'index.php?' . http_build_query($query);
}

function redirect(string $controller, string $action = 'index', array $params = []): void
{
    header('Location: ' . url($controller, $action, $params));
    exit;
}

function setFlash(string $tipo, string $mensagem): void
{
    $_SESSION['flash'][] = ['tipo' => $tipo, 'msg' => $mensagem];
}

function getFlashes(): array
{
    $flashes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $flashes;
}

function view(string $caminho, array $dados = [], string $titulo = 'Cafeteria'): void
{
    extract($dados);
    $arquivo = ROOT . '/app/views/' . $caminho . '.php';

    require ROOT . '/app/views/layout/header.php';
    require $arquivo;
    require ROOT . '/app/views/layout/footer.php';
}