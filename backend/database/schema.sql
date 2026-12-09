-- Esquema do banco de dados (SQLite).
-- Executado por bin/init-db.php na subida do container; é idempotente.

CREATE TABLE IF NOT EXISTS pessoas (
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    nome           TEXT NOT NULL,
    cpf            TEXT NOT NULL UNIQUE,
    rg             TEXT NOT NULL,
    nome_genitora  TEXT NOT NULL,
    criado_em      TEXT NOT NULL DEFAULT (strftime('%Y-%m-%dT%H:%M:%SZ', 'now')),
    atualizado_em  TEXT NOT NULL DEFAULT (strftime('%Y-%m-%dT%H:%M:%SZ', 'now'))
);

CREATE INDEX IF NOT EXISTS idx_pessoas_nome ON pessoas (nome);

CREATE TABLE IF NOT EXISTS produtos (
 id INTEGER PRIMARY KEY AUTOINCREMENT,
 nome TEXT NOT NULL,
 preco_centavos INTEGER NOT NULL CHECK(preco_centavos > 0),
 categoria TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS pedidos (
 id INTEGER PRIMARY KEY AUTOINCREMENT,
 pessoa_id INTEGER NOT NULL REFERENCES pessoas(id) ON DELETE RESTRICT,
 status TEXT NOT NULL DEFAULT 'aberto' CHECK(status IN ('aberto','cancelado')),
 criado_em TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS pedido_itens (
 pedido_id INTEGER NOT NULL REFERENCES pedidos(id) ON DELETE CASCADE,
 produto_id INTEGER NOT NULL REFERENCES produtos(id) ON DELETE RESTRICT,
 quantidade INTEGER NOT NULL CHECK(quantidade BETWEEN 1 AND 999),
 preco_centavos INTEGER NOT NULL CHECK(preco_centavos > 0),
 PRIMARY KEY(pedido_id, produto_id)
);
