-- =========================================================
--  Script de criação do banco - Sistema Cafeteria
--  Execute na VM com:
--    psql -U SEU_USUARIO -d SEU_BANCO -f sql/schema.sql
-- =========================================================

-- ---------------------------------------------------------
-- Entidade 1: CLIENTES (CRUD completo + API ViaCEP)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS clientes (
    id          SERIAL PRIMARY KEY,
    nome        VARCHAR(120) NOT NULL,
    email       VARCHAR(120),
    telefone    VARCHAR(20),
    cep         VARCHAR(9),
    logradouro  VARCHAR(150),
    numero      VARCHAR(10),
    bairro      VARCHAR(100),
    cidade      VARCHAR(100),
    uf          VARCHAR(2),
    criado_em   TIMESTAMP DEFAULT NOW()
);

-- ---------------------------------------------------------
-- Entidade 2: PRODUTOS (CRUD completo)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS produtos (
    id          SERIAL PRIMARY KEY,
    nome        VARCHAR(120) NOT NULL,
    descricao   TEXT,
    categoria   VARCHAR(60),
    preco       NUMERIC(10,2) NOT NULL DEFAULT 0,
    estoque     INTEGER NOT NULL DEFAULT 0,
    criado_em   TIMESTAMP DEFAULT NOW()
);

-- Dados de exemplo (opcional) -----------------------------
INSERT INTO produtos (nome, descricao, categoria, preco, estoque) VALUES
    ('Espresso',        'Café curto e encorpado',          'Cafés',     6.50, 100),
    ('Cappuccino',      'Espresso com leite vaporizado',   'Cafés',     9.00,  80),
    ('Pão de Queijo',   'Tradicional pão de queijo mineiro','Salgados', 5.00,  50)
ON CONFLICT DO NOTHING;

-- Obs.: a Entidade 3 (Feedbacks) NÃO usa banco de dados.
-- Os dados ficam no serviço externo MockAPI.io.