<?php
namespace App\Models;

use PDO;

class Post
{
    private PDO $db;
    public function __construct(PDO $db) { $this->db = $db; }

    public function listar(): array
    {
        $sql = "SELECT p.id_postagem AS id, p.id_usuario AS usuario_id,
                       p.titulo, p.conteudo, p.data_publicacao,
                       pe.nome, COUNT(DISTINCT c.id_comentario) AS total_comentarios,
                       COUNT(DISTINCT curt.id_usuario) AS total_curtidas
                FROM postagem p
                INNER JOIN usuario u ON u.id_usuario = p.id_usuario
                INNER JOIN pessoa pe ON pe.id_pessoa = u.id_pessoa
                LEFT JOIN comentario c ON c.id_postagem = p.id_postagem
                LEFT JOIN curtida_postagem curt ON curt.id_postagem = p.id_postagem
                GROUP BY p.id_postagem, p.id_usuario, p.titulo, p.conteudo,
                         p.data_publicacao, pe.nome
                ORDER BY p.data_publicacao DESC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function comentarios(int $postId): array
    {
        $sql = "SELECT c.id_comentario AS id, c.id_usuario AS usuario_id,
                       c.conteudo, c.data_comentario, pe.nome
                FROM comentario c
                INNER JOIN usuario u ON u.id_usuario = c.id_usuario
                INNER JOIN pessoa pe ON pe.id_pessoa = u.id_pessoa
                WHERE c.id_postagem = ?
                ORDER BY c.data_comentario ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$postId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function usuarioCurtiu(int $postId, int $userId): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM curtida_postagem WHERE id_postagem = ? AND id_usuario = ?');
        $stmt->execute([$postId, $userId]);
        return (bool) $stmt->fetchColumn();
    }

    public function cadastrar(int $usuario, string $titulo, string $conteudo): bool
    {
        $stmt = $this->db->prepare('INSERT INTO postagem (id_usuario, titulo, conteudo, status) VALUES (?, ?, ?, \'Ativo\')');
        return $stmt->execute([$usuario, $titulo, $conteudo]);
    }

    public function comentar(int $postId, int $usuario, string $conteudo): bool
    {
        $stmt = $this->db->prepare('INSERT INTO comentario (id_postagem, id_usuario, conteudo, status) VALUES (?, ?, ?, \'Ativo\')');
        return $stmt->execute([$postId, $usuario, $conteudo]);
    }

    public function alternarCurtida(int $postId, int $usuario): void
    {
        if ($this->usuarioCurtiu($postId, $usuario)) {
            $stmt = $this->db->prepare('DELETE FROM curtida_postagem WHERE id_postagem = ? AND id_usuario = ?');
            $stmt->execute([$postId, $usuario]);
        } else {
            $stmt = $this->db->prepare('INSERT IGNORE INTO curtida_postagem (id_postagem, id_usuario) VALUES (?, ?)');
            $stmt->execute([$postId, $usuario]);
        }
    }
}
