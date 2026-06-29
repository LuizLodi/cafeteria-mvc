<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo ?? 'Cafeteria do Luiz') ?> · Cafeteria do Luiz</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="topo">
    <div class="container topo-conteudo">
        <a class="logo" href="<?= url('home') ?>">☕ Cafeteria do Luiz</a>
        <nav class="menu">
            <a href="<?= url('cliente') ?>">Clientes</a>
            <a href="<?= url('produto') ?>">Produtos</a>
            <a href="<?= url('feedback') ?>">Feedbacks</a>
        </nav>
    </div>
</header>

<main class="container">
    <?php foreach (getFlashes() as $flash): ?>
        <div class="alerta alerta-<?= e($flash['tipo']) ?>"><?= e($flash['msg']) ?></div>
    <?php endforeach; ?>