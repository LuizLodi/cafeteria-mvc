<div class="cabecalho-pagina">
    <h1>Feedbacks</h1>
    <a class="btn" href="<?= url('feedback', 'create') ?>">+ Novo Feedback</a>
</div>

<p class="aviso-api">Veja a opinião de quem já passou por aqui.</p>

<?php if (empty($feedbacks)): ?>
    <p class="vazio">Nenhum feedback encontrado.</p>
<?php else: ?>
    <div class="lista-feedbacks">
        <?php foreach ($feedbacks as $f): ?>
            <article class="feedback">
                <div class="feedback-topo">
                    <strong><?= e($f['nome'] ?? '') ?></strong>
                    <span class="nota"><?= str_repeat('★', (int) ($f['nota'] ?? 0)) ?><?= str_repeat('☆', 5 - (int) ($f['nota'] ?? 0)) ?></span>
                </div>
                <p><?= e($f['comentario'] ?? '') ?></p>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>