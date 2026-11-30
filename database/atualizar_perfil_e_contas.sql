USE projeto_eca;

-- Adiciona o caminho da foto de perfil à pessoa.
ALTER TABLE pessoa ADD COLUMN foto_perfil VARCHAR(255) NULL AFTER email;

-- Não crie índice UNIQUE em pessoa.email: contas diferentes podem compartilhar
-- o mesmo e-mail e, nesse caso, reutilizam o mesmo id_pessoa.
-- A tabela usuario continua exigindo login único para cada conta.
