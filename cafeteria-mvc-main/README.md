# ☕ Cafeteria do Luiz

Sistema web no padrão **MVC** (Model + DAO, View, Controller) usando **PHP**, **PostgreSQL** e consumo de **APIs externas**.

## Entidades (CRUDs)

| # | Entidade   | Persistência        | Operações                  | API externa            |
|---|------------|---------------------|----------------------------|------------------------|
| 1 | Clientes   | PostgreSQL (VM)     | Cadastro, Listagem, Edição, Exclusão | **ViaCEP** (JS) |
| 2 | Produtos   | PostgreSQL (VM)     | Cadastro, Listagem, Edição, Exclusão | —              |
| 3 | Feedbacks  | **MockAPI.io**      | Cadastro, Listagem         | MockAPI.io             |

## Estrutura

```
.
├── index.php                  # Front-controller (roteia controller/action)
├── config/                    # Conexão (PDO) e carregamento do .env
├── app/
│   ├── core/functions.php     # Helpers (view, url, redirect, flash)
│   ├── models/                # Regras de negócio e validação
│   ├── dao/                   # Acesso a dados (PostgreSQL e MockAPI)
│   ├── controllers/           # Recebem GET/POST e chamam DAO/Model
│   └── views/                 # HTML/CSS/JS (formulários e tabelas)
├── assets/                    # CSS e JavaScript (ViaCEP)
├── sql/schema.sql             # Criação das tabelas
├── .env.example               # Modelo das variáveis (sem credenciais reais)
└── .gitignore                 # Ignora o .env
```

## Como rodar localmente

```bash
cp .env.example .env      # preencha com seus dados
php -S localhost:8000     # acesse http://localhost:8000
```

## Deploy na VM

```bash
ssh luiz-scheffer@177.44.248.29
cd /home/luiz-scheffer/public_html
git clone URL_DO_SEU_REPOSITORIO .

cat /home/luiz-scheffer/postgres.txt     # pegue os dados do banco
cp .env.example .env
nano .env                                # preencha DB_* e MOCKAPI_URL

psql -U SEU_USUARIO -d SEU_BANCO -f sql/schema.sql
```

Acesse: **http://177.44.248.29/luiz-scheffer/**

## Configurar a MockAPI (Entidade 3)

1. Crie conta gratuita em https://mockapi.io
2. Crie um projeto e um recurso chamado `feedbacks` com os campos `nome`, `nota`, `comentario`.
3. Copie a URL base (ex.: `https://SEU_ID.mockapi.io/api/v1`) para `MOCKAPI_URL` no `.env`.