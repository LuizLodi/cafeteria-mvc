<div class="cabecalho-pagina">
    <h1><?= $produto->id ? 'Editar Produto' : 'Novo Produto' ?></h1>
    <a class="btn btn-claro" href="<?= url('produto') ?>">Voltar</a>
</div>

<form class="formulario" method="post" action="<?= url('produto', 'save') ?>">
    <input type="hidden" name="id" value="<?= e($produto->id) ?>">

    <div class="campo">
        <label>Nome *</label>
        <input type="text" name="nome" value="<?= e($produto->nome) ?>" required>
    </div>

    <div class="campo">
        <label>Descrição</label>
        <textarea name="descricao" rows="3"><?= e($produto->descricao) ?></textarea>
    </div>

    <div class="linha">
        <div class="campo">
            <label>Categoria</label>
            <input type="text" name="categoria" value="<?= e($produto->categoria) ?>">
        </div>
        <div class="campo">
            <label>Preço (R$)</label>
            <input type="number" step="0.01" min="0" name="preco" value="<?= e($produto->preco) ?>">
        </div>
        <div class="campo">
            <label>Estoque</label>
            <input type="number" min="0" name="estoque" value="<?= e($produto->estoque) ?>">
        </div>
    </div>

    <button type="submit" class="btn">Salvar</button>
</form>