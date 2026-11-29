<?php
namespace App\Models;

use PDO;

class Post
{
    public static function listar(): array
    {
        $sql = 'SELECT p.id_postagem AS id, p.id_usuario AS usuario_id,
                       p.titulo, p.conteudo, p.data_publicacao AS data_criacao,
                       pe.nome
                FROM postagem p
                INNER JOIN usuario u ON u.id_usuario = p.id_usuario
                INNER JOIN pessoa pe ON pe.id_pessoa = u.id_pessoa
                WHERE p.status <> "Excluido"
                ORDER BY p.data_publicacao DESC';
        return Database::connect()->query($sql)->fetchAll();
    }

    public static function buscar(int $id): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT p.id_postagem AS id, p.id_usuario AS usuario_id,
                    p.titulo, p.conteudo, p.data_publicacao AS data_criacao,
                    pe.nome
             FROM postagem p
             INNER JOIN usuario u ON u.id_usuario = p.id_usuario
             INNER JOIN pessoa pe ON pe.id_pessoa = u.id_pessoa
             WHERE p.id_postagem = ? AND p.status <> "Excluido"'
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function cadastrar(int $usuarioId, string $titulo, string $conteudo): bool
    {
        $stmt = Database::connect()->prepare(
            'INSERT INTO postagem (id_usuario, titulo, conteudo, status)
             VALUES (?, ?, ?, "Ativo")'
        );
        return $stmt->execute([$usuarioId, $titulo, $conteudo]);
    }

    public static function excluir(int $id, int $usuarioId): bool
    {
        $stmt = Database::connect()->prepare(
            'UPDATE postagem SET status = "Excluido"
             WHERE id_postagem = ? AND id_usuario = ?'
        );
        return $stmt->execute([$id, $usuarioId]);
    }
}
