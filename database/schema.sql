BEGIN;

CREATE TABLE users (
    id integer GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nome text NOT NULL CHECK (btrim(nome) <> ''),
    email text NOT NULL UNIQUE CHECK (email = lower(btrim(email)) AND email <> ''),
    password_hash text NOT NULL,
    perfil text NOT NULL DEFAULT 'funcionario'
        CHECK (perfil IN ('funcionario', 'administrador')),
    created_at timestamptz NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE tickets (
    id integer GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    user_id integer NOT NULL REFERENCES users (id),
    titulo text NOT NULL CHECK (btrim(titulo) <> ''),
    descricao text NOT NULL CHECK (btrim(descricao) <> ''),
    categoria text NOT NULL CHECK (categoria IN ('hardware', 'software', 'rede', 'outros')),
    prioridade text NOT NULL CHECK (prioridade IN ('baixa', 'media', 'alta')),
    status text NOT NULL DEFAULT 'pendente'
        CHECK (status IN ('pendente', 'em_atendimento', 'resolvido')),
    resposta text,
    created_at timestamptz NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamptz NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX tickets_user_id_idx ON tickets (user_id);

COMMIT;
