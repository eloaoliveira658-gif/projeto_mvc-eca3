<?php
namespace App\Models;

class Comentario
{
    public static function listarPorPost(int $postId): array
    {
        $stmt = Database::connect()->prepare(
            'SELECT c.id_comentario AS id, c.id_usuario AS usuario_id,
                    c.id_postagem AS post_id, c.conteudo,
                    c.data_comentario AS data_criacao, pe.nome
             FROM comentario c
             INNER JOIN usuario u ON u.id_usuario = c.id_usuario
             INNER JOIN pessoa pe ON pe.id_pessoa = u.id_pessoa
             WHERE c.id_postagem = ? AND c.status = "Ativo"
             ORDER BY c.data_comentario ASC'
        );
        $stmt->execute([$postId]);
        return $stmt->fetchAll();
    }

    public static function cadastrar(int $postId, int $usuarioId, string $conteudo): bool
    {
        $stmt = Database::connect()->prepare(
            'INSERT INTO comentario (id_usuario, id_postagem, conteudo, status)
             VALUES (?, ?, ?, "Ativo")'
        );
        return $stmt->execute([$usuarioId, $postId, $conteudo]);
    }

    public static function excluir(int $id, int $usuarioId): bool
    {
        $stmt = Database::connect()->prepare(
            'UPDATE comentario SET status = "Excluido"
             WHERE id_comentario = ? AND id_usuario = ?'
        );
        return $stmt->execute([$id, $usuarioId]);
    }
}
