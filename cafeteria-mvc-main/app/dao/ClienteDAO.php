<?php

class ClienteDAO
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function listar(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM clientes ORDER BY id DESC');
        return $stmt->fetchAll();
    }

    public function buscarPorId(int $id): ?Cliente
    {
        $stmt = $this->pdo->prepare('SELECT * FROM clientes WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $linha = $stmt->fetch();
        return $linha ? Cliente::fromArray($linha) : null;
    }

    public function inserir(Cliente $c): void
    {
        $sql = 'INSERT INTO clientes (nome, email, telefone, cep, logradouro, numero, bairro, cidade, uf)
                VALUES (:nome, :email, :telefone, :cep, :logradouro, :numero, :bairro, :cidade, :uf)';
        $this->pdo->prepare($sql)->execute($this->params($c));
    }

    public function atualizar(Cliente $c): void
    {
        $sql = 'UPDATE clientes SET
                    nome = :nome, email = :email, telefone = :telefone, cep = :cep,
                    logradouro = :logradouro, numero = :numero, bairro = :bairro,
                    cidade = :cidade, uf = :uf
                WHERE id = :id';
        $params = $this->params($c);
        $params[':id'] = $c->id;
        $this->pdo->prepare($sql)->execute($params);
    }

    public function excluir(int $id): void
    {
        $this->pdo->prepare('DELETE FROM clientes WHERE id = :id')->execute([':id' => $id]);
    }

    private function params(Cliente $c): array
    {
        return [
            ':nome'       => $c->nome,
            ':email'      => $c->email,
            ':telefone'   => $c->telefone,
            ':cep'        => $c->cep,
            ':logradouro' => $c->logradouro,
            ':numero'     => $c->numero,
            ':bairro'     => $c->bairro,
            ':cidade'     => $c->cidade,
            ':uf'         => $c->uf,
        ];
    }
}