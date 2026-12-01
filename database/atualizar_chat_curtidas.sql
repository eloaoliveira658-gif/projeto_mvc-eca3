-- Execute uma única vez no banco projeto_eca.
-- Cria a tabela que registra uma curtida por usuário em cada publicação.
CREATE TABLE IF NOT EXISTS curtida_postagem (
    id_curtida INT NOT NULL AUTO_INCREMENT,
    id_postagem INT NOT NULL,
    id_usuario INT NOT NULL,
    data_curtida DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_curtida),
    UNIQUE KEY uk_curtida_usuario_postagem (id_postagem, id_usuario),
    KEY idx_curtida_usuario (id_usuario),
    CONSTRAINT fk_curtida_postagem FOREIGN KEY (id_postagem)
        REFERENCES postagem (id_postagem) ON DELETE CASCADE,
    CONSTRAINT fk_curtida_usuario FOREIGN KEY (id_usuario)
        REFERENCES usuario (id_usuario) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
