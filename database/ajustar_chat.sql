USE projeto_eca;

-- Execute apenas se as tabelas postagem e comentario ainda não existirem.
CREATE TABLE IF NOT EXISTS postagem (
  id_postagem INT NOT NULL AUTO_INCREMENT,
  id_usuario INT NOT NULL,
  titulo VARCHAR(150) NOT NULL,
  conteudo TEXT NOT NULL,
  referencia VARCHAR(255) DEFAULT NULL,
  data_publicacao DATETIME DEFAULT CURRENT_TIMESTAMP,
  status VARCHAR(30) DEFAULT 'Ativo',
  PRIMARY KEY (id_postagem),
  KEY idx_postagem_usuario (id_usuario),
  CONSTRAINT fk_postagem_usuario FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS comentario (
  id_comentario INT NOT NULL AUTO_INCREMENT,
  id_usuario INT NOT NULL,
  id_postagem INT NOT NULL,
  conteudo TEXT NOT NULL,
  data_comentario DATETIME DEFAULT CURRENT_TIMESTAMP,
  status VARCHAR(20) DEFAULT 'Ativo',
  PRIMARY KEY (id_comentario),
  KEY idx_comentario_usuario (id_usuario),
  KEY idx_comentario_postagem (id_postagem),
  CONSTRAINT fk_comentario_usuario FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario),
  CONSTRAINT fk_comentario_postagem FOREIGN KEY (id_postagem) REFERENCES postagem(id_postagem)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
