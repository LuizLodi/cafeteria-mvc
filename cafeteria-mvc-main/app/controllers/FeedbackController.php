<?php

class FeedbackController
{
    private FeedbackDAO $dao;

    public function __construct()
    {
        $this->dao = new FeedbackDAO();
    }

    public function index(): void
    {
        try {
            $feedbacks = $this->dao->listar();
        } catch (Throwable $e) {
            $feedbacks = [];
            setFlash('erro', $e->getMessage());
        }
        view('feedbacks/list', ['feedbacks' => $feedbacks], 'Feedbacks');
    }

    public function create(): void
    {
        view('feedbacks/form', ['feedback' => new Feedback()], 'Novo Feedback');
    }

    public function save(): void
    {
        $feedback = Feedback::fromArray($_POST);
        $erros = $feedback->validar();

        if ($erros) {
            setFlash('erro', implode(' ', $erros));
            redirect('feedback', 'create');
        }

        try {
            $this->dao->inserir($feedback);
            setFlash('sucesso', 'Feedback enviado com sucesso.');
        } catch (Throwable $e) {
            setFlash('erro', $e->getMessage());
            redirect('feedback', 'create');
        }

        redirect('feedback');
    }
}