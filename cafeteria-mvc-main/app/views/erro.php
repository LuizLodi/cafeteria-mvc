<section class="hero">
    <h1>Ops!</h1>
    <p><?= e($mensagem ?? 'Ocorreu um erro.') ?></p>
    <a class="btn" href="<?= url('home') ?>">Voltar ao início</a>
</section>