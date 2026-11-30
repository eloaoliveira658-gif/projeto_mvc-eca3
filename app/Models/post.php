<?php
namespace App\Models;

class Post
{
    public static function listar(): array
    {
        $sql = 'SELECT p.id_postagem AS id, p.id_usuario AS usuario_id, p.titulo,
                       p.conteudo, p.data_publicacao AS data_criacao, pe.nome
                FROM postagem p
                INNER JOIN usuario u ON u.id_usuario = p.id_usuario
                INNER JOIN pessoa pe ON pe.id_pessoa = u.id_pessoa
                WHERE p.status <> \'Excluida\'
                ORDER BY p.data_publicacao DESC';
        return Database::connect()->query($sql)->fetchAll();
    }

    public static function buscar(int $id): ?array
    {
        $stmt = Database::connect()->prepare('SELECT id_postagem AS id, id_usuario AS usuario_id, titulo, conteudo FROM postagem WHERE id_postagem = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function cadastrar(int $usuario, string $titulo, string $conteudo): void
    {
        $stmt = Database::connect()->prepare('INSERT INTO postagem (id_usuario, titulo, conteudo, status) VALUES (?, ?, ?, \'Publicado\')');
        $stmt->execute([$usuario, $titulo, $conteudo]);
    }

    public static function excluir(int $id, int $usuario): void
    {
        $stmt = Database::connect()->prepare('UPDATE postagem SET status = \'Excluida\' WHERE id_postagem = ? AND id_usuario = ?');
        $stmt->execute([$id, $usuario]);
    }
}
