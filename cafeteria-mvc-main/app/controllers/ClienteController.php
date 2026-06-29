<?php

class ClienteController
{
    private ClienteDAO $dao;

    public function __construct()
    {
        $this->dao = new ClienteDAO();
    }

    public function index(): void
    {
        $clientes = $this->dao->listar();
        view('clientes/list', ['clientes' => $clientes], 'Clientes');
    }

    public function create(): void
    {
        view('clientes/form', ['cliente' => new Cliente()], 'Novo Cliente');
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $cliente = $this->dao->buscarPorId($id);
        if (!$cliente) {
            setFlash('erro', 'Cliente não encontrado.');
            redirect('cliente');
        }
        view('clientes/form', ['cliente' => $cliente], 'Editar Cliente');
    }

    public function save(): void
    {
        $cliente = Cliente::fromArray($_POST);
        $erros = $cliente->validar();

        if ($erros) {
            setFlash('erro', implode(' ', $erros));
            if ($cliente->id) {
                redirect('cliente', 'edit', ['id' => $cliente->id]);
            }
            redirect('cliente', 'create');
        }

        if ($cliente->id) {
            $this->dao->atualizar($cliente);
            setFlash('sucesso', 'Cliente atualizado com sucesso.');
        } else {
            $this->dao->inserir($cliente);
            setFlash('sucesso', 'Cliente cadastrado com sucesso.');
        }

        redirect('cliente');
    }

    public function delete(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $this->dao->excluir($id);
        setFlash('sucesso', 'Cliente excluído com sucesso.');
        redirect('cliente');
    }
}