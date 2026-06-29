<?php

class Cliente
{
    public ?int $id = null;
    public string $nome = '';
    public string $email = '';
    public string $telefone = '';
    public string $cep = '';
    public string $logradouro = '';
    public string $numero = '';
    public string $bairro = '';
    public string $cidade = '';
    public string $uf = '';

    public static function fromArray(array $d): Cliente
    {
        $c = new self();
        $c->id         = isset($d['id']) ? (int) $d['id'] : null;
        $c->nome       = trim($d['nome'] ?? '');
        $c->email      = trim($d['email'] ?? '');
        $c->telefone   = trim($d['telefone'] ?? '');
        $c->cep        = trim($d['cep'] ?? '');
        $c->logradouro = trim($d['logradouro'] ?? '');
        $c->numero     = trim($d['numero'] ?? '');
        $c->bairro     = trim($d['bairro'] ?? '');
        $c->cidade     = trim($d['cidade'] ?? '');
        $c->uf         = trim($d['uf'] ?? '');
        return $c;
    }

    public function validar(): array
    {
        $erros = [];
        if ($this->nome === '') {
            $erros[] = 'O nome é obrigatório.';
        }
        if ($this->email !== '' && !filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $erros[] = 'E-mail inválido.';
        }
        return $erros;
    }
}