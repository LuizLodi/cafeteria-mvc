<?php

class ProdutoDAO
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function listar(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM produtos ORDER BY id DESC');
        return $stmt->fetchAll();
    }

    public function buscarPorId(int $id): ?Produto
    {
        $stmt = $this->pdo->prepare('SELECT * FROM produtos WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $linha = $stmt->fetch();
        return $linha ? Produto::fromArray($linha) : null;
    }

    public function inserir(Produto $p): void
    {
        $sql = 'INSERT INTO produtos (nome, descricao, categoria, preco, estoque)
                VALUES (:nome, :descricao, :categoria, :preco, :estoque)';
        $this->pdo->prepare($sql)->execute($this->params($p));
    }

    public function atualizar(Produto $p): void
    {
        $sql = 'UPDATE produtos SET
                    nome = :nome, descricao = :descricao, categoria = :categoria,
                    preco = :preco, estoque = :estoque
                WHERE id = :id';
        $params = $this->params($p);
        $params[':id'] = $p->id;
        $this->pdo->prepare($sql)->execute($params);
    }

    public function excluir(int $id): void
    {
        $this->pdo->prepare('DELETE FROM produtos WHERE id = :id')->execute([':id' => $id]);
    }

    private function params(Produto $p): array
    {
        return [
            ':nome'      => $p->nome,
            ':descricao' => $p->descricao,
            ':categoria' => $p->categoria,
            ':preco'     => $p->preco,
            ':estoque'   => $p->estoque,
        ];
    }
}