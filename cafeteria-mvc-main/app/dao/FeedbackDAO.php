<?php

class FeedbackDAO
{
    private string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) env('MOCKAPI_URL', ''), '/');
    }

    public function listar(): array
    {
        if (!$this->apiConfigurada()) {
            return $this->feedbacksExemplo();
        }

        try {
            $resposta = $this->request('GET', '/feedbacks');
            $dados = json_decode($resposta, true);
        } catch (Throwable $e) {
            $dados = null;
        }

        return (is_array($dados) && $dados) ? $dados : $this->feedbacksExemplo();
    }

    private function apiConfigurada(): bool
    {
        return $this->baseUrl !== '' && strpos($this->baseUrl, 'SEU_ID') === false;
    }

    private function feedbacksExemplo(): array
    {
        return [
            ['nome' => 'Mariana Souza',  'nota' => 5, 'comentario' => 'O cappuccino é simplesmente o melhor da cidade. Ambiente aconchegante e atendimento nota dez!'],
            ['nome' => 'Rafael Lima',    'nota' => 5, 'comentario' => 'Café fresquinho e o pão de queijo derrete na boca. Virei cliente fiel.'],
            ['nome' => 'Carla Mendes',   'nota' => 4, 'comentario' => 'Lugar tranquilo pra trabalhar, wi-fi bom e ótimas opções no cardápio.'],
            ['nome' => 'João Pedro',     'nota' => 5, 'comentario' => 'Atendimento rápido e simpático. O espresso é encorpado do jeito que eu gosto.'],
            ['nome' => 'Beatriz Rocha',  'nota' => 4, 'comentario' => 'Doces caseiros maravilhosos. Só queria que abrisse mais cedo aos domingos!'],
        ];
    }

    public function inserir(Feedback $f): void
    {
        if (!$this->apiConfigurada()) {
            throw new RuntimeException('Cadastro de feedbacks em modo demonstração no momento.');
        }
        $this->request('POST', '/feedbacks', $f->toArray());
    }

    private function request(string $metodo, string $rota, ?array $corpo = null): string
    {
        if ($this->baseUrl === '') {
            throw new RuntimeException('MOCKAPI_URL não configurada no arquivo .env');
        }

        $url = $this->baseUrl . $rota;
        $payload = $corpo !== null ? json_encode($corpo) : null;

        if (function_exists('curl_init')) {
            return $this->viaCurl($metodo, $url, $payload);
        }
        return $this->viaStream($metodo, $url, $payload);
    }

    private function viaCurl(string $metodo, string $url, ?string $payload): string
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST  => $metodo,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_TIMEOUT        => 15,
        ]);
        if ($payload !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        }

        $resposta = curl_exec($ch);
        if ($resposta === false) {
            $erro = curl_error($ch);
            curl_close($ch);
            throw new RuntimeException('Erro ao comunicar com a MockAPI: ' . $erro);
        }
        curl_close($ch);
        return $resposta;
    }

    private function viaStream(string $metodo, string $url, ?string $payload): string
    {
        $opcoes = [
            'http' => [
                'method'        => $metodo,
                'header'        => "Content-Type: application/json\r\n",
                'timeout'       => 15,
                'ignore_errors' => true,
            ],
        ];
        if ($payload !== null) {
            $opcoes['http']['content'] = $payload;
        }

        $resposta = @file_get_contents($url, false, stream_context_create($opcoes));
        if ($resposta === false) {
            throw new RuntimeException('Erro ao comunicar com a MockAPI.');
        }
        return $resposta;
    }
}