// Consome a API ViaCEP e preenche o endereço automaticamente
document.addEventListener('DOMContentLoaded', function () {
    const cep = document.getElementById('cep');
    if (!cep) return;

    const status = document.getElementById('cep-status');

    cep.addEventListener('blur', function () {
        const valor = cep.value.replace(/\D/g, '');

        if (valor.length !== 8) {
            if (status) status.textContent = '';
            return;
        }

        if (status) status.textContent = 'Buscando...';

        fetch('https://viacep.com.br/ws/' + valor + '/json/')
            .then(function (resposta) { return resposta.json(); })
            .then(function (dados) {
                if (dados.erro) {
                    if (status) status.textContent = 'CEP não encontrado.';
                    return;
                }
                document.getElementById('logradouro').value = dados.logradouro || '';
                document.getElementById('bairro').value = dados.bairro || '';
                document.getElementById('cidade').value = dados.localidade || '';
                document.getElementById('uf').value = dados.uf || '';
                if (status) status.textContent = 'Endereço preenchido!';
            })
            .catch(function () {
                if (status) status.textContent = 'Erro ao buscar o CEP.';
            });
    });
});