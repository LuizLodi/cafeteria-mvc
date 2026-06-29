<?php

class Feedback
{
    public ?string $id = null;
    public string $nome = '';
    public int $nota = 5;
    public string $comentario = '';

    public static function fromArray(array $d): Feedback
    {
        $f = new self();
        $f->id         = isset($d['id']) ? (string) $d['id'] : null;
        $f->nome       = trim($d['nome'] ?? '');
        $f->nota       = (int) ($d['nota'] ?? 5);
        $f->comentario = trim($d['comentario'] ?? '');
        return $f;
    }

    public function validar(): array
    {
        $erros = [];
        if ($this->nome === '') {
            $erros[] = 'O nome é obrigatório.';
        }
        if ($this->nota < 1 || $this->nota > 5) {
            $erros[] = 'A nota deve ser entre 1 e 5.';
        }
        if ($this->comentario === '') {
            $erros[] = 'O comentário é obrigatório.';
        }
        return $erros;
    }

    public function toArray(): array
    {
        return [
            'nome'       => $this->nome,
            'nota'       => $this->nota,
            'comentario' => $this->comentario,
        ];
    }
}