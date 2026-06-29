<div class="cabecalho-pagina">
    <h1>Produtos</h1>
    <a class="btn" href="<?= url('produto', 'create') ?>">+ Novo Produto</a>
</div>

<?php if (empty($produtos)): ?>
    <p class="vazio">Nenhum produto cadastrado.</p>
<?php else: ?>
    <table class="tabela">
        <thead>
            <tr>
                <th>Nome</th>
                <th>Categoria</th>
                <th>Preço</th>
                <th>Estoque</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produtos as $p): ?>
                <tr>
                    <td><?= e($p['nome']) ?></td>
                    <td><?= e($p['categoria']) ?></td>
                    <td>R$ <?= number_format((float) $p['preco'], 2, ',', '.') ?></td>
                    <td><?= e($p['estoque']) ?></td>
                    <td class="acoes">
                        <a class="btn btn-pequeno" href="<?= url('produto', 'edit', ['id' => $p['id']]) ?>">Editar</a>
                        <a class="btn btn-pequeno btn-perigo"
                           href="<?= url('produto', 'delete', ['id' => $p['id']]) ?>"
                           onclick="return confirm('Excluir este produto?')">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>