<?php

class Produto
{
    public ?int $id = null;
    public string $nome = '';
    public string $descricao = '';
    public string $categoria = '';
    public float $preco = 0.0;
    public int $estoque = 0;

    public static function fromArray(array $d): Produto
    {
        $p = new self();
        $p->id        = isset($d['id']) ? (int) $d['id'] : null;
        $p->nome      = trim($d['nome'] ?? '');
        $p->descricao = trim($d['descricao'] ?? '');
        $p->categoria = trim($d['categoria'] ?? '');
        $p->preco     = (float) str_replace(',', '.', $d['preco'] ?? 0);
        $p->estoque   = (int) ($d['estoque'] ?? 0);
        return $p;
    }

    public function validar(): array
    {
        $erros = [];
        if ($this->nome === '') {
            $erros[] = 'O nome do produto é obrigatório.';
        }
        if ($this->preco < 0) {
            $erros[] = 'O preço não pode ser negativo.';
        }
        if ($this->estoque < 0) {
            $erros[] = 'O estoque não pode ser negativo.';
        }
        return $erros;
    }
}