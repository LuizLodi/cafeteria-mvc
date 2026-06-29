<div class="cabecalho-pagina">
    <h1><?= $cliente->id ? 'Editar Cliente' : 'Novo Cliente' ?></h1>
    <a class="btn btn-claro" href="<?= url('cliente') ?>">Voltar</a>
</div>

<form class="formulario" method="post" action="<?= url('cliente', 'save') ?>">
    <input type="hidden" name="id" value="<?= e($cliente->id) ?>">

    <div class="campo">
        <label>Nome *</label>
        <input type="text" name="nome" value="<?= e($cliente->nome) ?>" required>
    </div>

    <div class="linha">
        <div class="campo">
            <label>E-mail</label>
            <input type="email" name="email" value="<?= e($cliente->email) ?>">
        </div>
        <div class="campo">
            <label>Telefone</label>
            <input type="text" name="telefone" value="<?= e($cliente->telefone) ?>">
        </div>
    </div>

    <div class="linha">
        <div class="campo campo-cep">
            <label>CEP</label>
            <input type="text" id="cep" name="cep" value="<?= e($cliente->cep) ?>" placeholder="00000-000">
            <small id="cep-status"></small>
        </div>
        <div class="campo">
            <label>Logradouro</label>
            <input type="text" id="logradouro" name="logradouro" value="<?= e($cliente->logradouro) ?>">
        </div>
        <div class="campo campo-numero">
            <label>Número</label>
            <input type="text" name="numero" value="<?= e($cliente->numero) ?>">
        </div>
    </div>

    <div class="linha">
        <div class="campo">
            <label>Bairro</label>
            <input type="text" id="bairro" name="bairro" value="<?= e($cliente->bairro) ?>">
        </div>
        <div class="campo">
            <label>Cidade</label>
            <input type="text" id="cidade" name="cidade" value="<?= e($cliente->cidade) ?>">
        </div>
        <div class="campo campo-uf">
            <label>UF</label>
            <input type="text" id="uf" name="uf" maxlength="2" value="<?= e($cliente->uf) ?>">
        </div>
    </div>

    <button type="submit" class="btn">Salvar</button>
</form>

<script src="assets/js/viacep.js"></script>