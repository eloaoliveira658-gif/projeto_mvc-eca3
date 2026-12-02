-- Execute este arquivo no phpMyAdmin, selecionando o banco projeto_eca.
-- Completa os dados da tabela pessoa sem apagar os cadastros existentes.
UPDATE pessoa
SET data_nascimento = COALESCE(data_nascimento, '2000-01-01'),
    sexo = COALESCE(NULLIF(sexo, ''), 'Prefiro não informar'),
    endereco = COALESCE(NULLIF(endereco, ''), 'Não informado'),
    cidade = COALESCE(NULLIF(cidade, ''), 'Não informada');

ALTER TABLE pessoa
    MODIFY id_pessoa INT NOT NULL AUTO_INCREMENT,
    MODIFY nome VARCHAR(100) NOT NULL,
    MODIFY email VARCHAR(150) NOT NULL,
    MODIFY data_nascimento DATE NOT NULL,
    MODIFY sexo VARCHAR(30) NOT NULL,
    MODIFY endereco VARCHAR(150) NOT NULL,
    MODIFY cidade VARCHAR(100) NOT NULL;

-- Garante a estrutura de administradores. Caso a tabela já exista,
-- mantenha a tabela atual e confira se possui estas colunas.
CREATE TABLE IF NOT EXISTS administrador (
    id_admin INT NOT NULL AUTO_INCREMENT,
    id_usuario INT NOT NULL,
    cargo VARCHAR(30) NOT NULL DEFAULT 'Administrador',
    data_admissao DATE DEFAULT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Ativo',
    PRIMARY KEY (id_admin),
    UNIQUE KEY uq_administrador_usuario (id_usuario),
    CONSTRAINT fk_administrador_usuario
        FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
