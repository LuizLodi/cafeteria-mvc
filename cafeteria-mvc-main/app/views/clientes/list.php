<div class="cabecalho-pagina">
    <h1>Clientes</h1>
    <a class="btn" href="<?= url('cliente', 'create') ?>">+ Novo Cliente</a>
</div>

<?php if (empty($clientes)): ?>
    <p class="vazio">Nenhum cliente cadastrado.</p>
<?php else: ?>
    <table class="tabela">
        <thead>
            <tr>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Telefone</th>
                <th>Cidade/UF</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($clientes as $c): ?>
                <tr>
                    <td><?= e($c['nome']) ?></td>
                    <td><?= e($c['email']) ?></td>
                    <td><?= e($c['telefone']) ?></td>
                    <td><?= e($c['cidade']) ?><?= $c['uf'] ? '/' . e($c['uf']) : '' ?></td>
                    <td class="acoes">
                        <a class="btn btn-pequeno" href="<?= url('cliente', 'edit', ['id' => $c['id']]) ?>">Editar</a>
                        <a class="btn btn-pequeno btn-perigo"
                           href="<?= url('cliente', 'delete', ['id' => $c['id']]) ?>"
                           onclick="return confirm('Excluir este cliente?')">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>