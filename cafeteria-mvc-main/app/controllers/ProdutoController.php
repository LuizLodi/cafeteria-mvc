<?php

class ProdutoController
{
    private ProdutoDAO $dao;

    public function __construct()
    {
        $this->dao = new ProdutoDAO();
    }

    public function index(): void
    {
        $produtos = $this->dao->listar();
        view('produtos/list', ['produtos' => $produtos], 'Produtos');
    }

    public function create(): void
    {
        view('produtos/form', ['produto' => new Produto()], 'Novo Produto');
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $produto = $this->dao->buscarPorId($id);
        if (!$produto) {
            setFlash('erro', 'Produto não encontrado.');
            redirect('produto');
        }
        view('produtos/form', ['produto' => $produto], 'Editar Produto');
    }

    public function save(): void
    {
        $produto = Produto::fromArray($_POST);
        $erros = $produto->validar();

        if ($erros) {
            setFlash('erro', implode(' ', $erros));
            if ($produto->id) {
                redirect('produto', 'edit', ['id' => $produto->id]);
            }
            redirect('produto', 'create');
        }

        if ($produto->id) {
            $this->dao->atualizar($produto);
            setFlash('sucesso', 'Produto atualizado com sucesso.');
        } else {
            $this->dao->inserir($produto);
            setFlash('sucesso', 'Produto cadastrado com sucesso.');
        }

        redirect('produto');
    }

    public function delete(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $this->dao->excluir($id);
        setFlash('sucesso', 'Produto excluído com sucesso.');
        redirect('produto');
    }
}