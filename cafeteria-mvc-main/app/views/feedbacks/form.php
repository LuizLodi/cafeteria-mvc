<div class="cabecalho-pagina">
    <h1>Novo Feedback</h1>
    <a class="btn btn-claro" href="<?= url('feedback') ?>">Voltar</a>
</div>

<form class="formulario" method="post" action="<?= url('feedback', 'save') ?>">
    <div class="campo">
        <label>Nome *</label>
        <input type="text" name="nome" value="<?= e($feedback->nome) ?>" required>
    </div>

    <div class="campo">
        <label>Nota</label>
        <select name="nota">
            <?php for ($i = 5; $i >= 1; $i--): ?>
                <option value="<?= $i ?>" <?= $feedback->nota === $i ? 'selected' : '' ?>>
                    <?= $i ?> - <?= str_repeat('★', $i) ?>
                </option>
            <?php endfor; ?>
        </select>
    </div>

    <div class="campo">
        <label>Comentário *</label>
        <textarea name="comentario" rows="4" required><?= e($feedback->comentario) ?></textarea>
    </div>

    <button type="submit" class="btn">Enviar Feedback</button>
</form>