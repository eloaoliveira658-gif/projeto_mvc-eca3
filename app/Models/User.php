<?php
namespace App\Models;

class User
{
    private static ?bool $hasPhotoColumn = null;

    private static function photoSelect(): string
    {
        if (self::$hasPhotoColumn === null) {
            $stmt = Database::connect()->query("SHOW COLUMNS FROM pessoa LIKE 'foto_perfil'");
            self::$hasPhotoColumn = (bool) $stmt->fetch();
        }
        return self::$hasPhotoColumn ? 'p.foto_perfil' : 'NULL AS foto_perfil';
    }

    public static function all(): array
    {
        $sql = 'SELECT u.id_usuario AS id, p.nome AS name, p.email AS email
                FROM usuario u INNER JOIN pessoa p ON p.id_pessoa = u.id_pessoa
                ORDER BY p.nome';
        return Database::connect()->query($sql)->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT u.id_usuario AS id, u.id_pessoa, u.login, p.nome AS name,
                    p.email, ' . self::photoSelect() . '
             FROM usuario u INNER JOIN pessoa p ON p.id_pessoa = u.id_pessoa
             WHERE u.id_usuario = ?'
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    private static function photoColumnExists(): bool
    {
        self::photoSelect();
        return self::$hasPhotoColumn === true;
    }

    public static function emailExists(string $email): bool
    {
        $stmt = Database::connect()->prepare('SELECT 1 FROM pessoa WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        return (bool) $stmt->fetchColumn();
    }

    public static function loginExists(string $login): bool
    {
        $stmt = Database::connect()->prepare('SELECT 1 FROM usuario WHERE login = ? LIMIT 1');
        $stmt->execute([$login]);
        return (bool) $stmt->fetchColumn();
    }

    // O mesmo e-mail identifica a mesma pessoa. Cada conta continua tendo login e senha próprios.
    public static function create(string $name, string $email, string $login, string $password): int
    {
        $pdo = Database::connect();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('SELECT id_pessoa FROM pessoa WHERE email = ? ORDER BY id_pessoa LIMIT 1');
            $stmt->execute([$email]);
            $idPessoa = (int) $stmt->fetchColumn();

            if (!$idPessoa) {
                $stmt = $pdo->prepare('INSERT INTO pessoa (nome, email) VALUES (?, ?)');
                $stmt->execute([$name, $email]);
                $idPessoa = (int) $pdo->lastInsertId();
            }

            $stmt = $pdo->prepare('INSERT INTO usuario (id_pessoa, login, senha) VALUES (?, ?, ?)');
            $stmt->execute([$idPessoa, $login, password_hash($password, PASSWORD_DEFAULT)]);
            $idUsuario = (int) $pdo->lastInsertId();
            $pdo->commit();
            return $idUsuario;
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
    }

    public static function findByLogin(string $login): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT u.id_usuario AS id, u.id_pessoa, u.login, u.senha,
                    p.nome AS name, p.email, ' . self::photoSelect() . '
             FROM usuario u INNER JOIN pessoa p ON p.id_pessoa = u.id_pessoa
             WHERE u.login = ? AND u.status = \'Ativo\' LIMIT 1'
        );
        $stmt->execute([$login]);
        return $stmt->fetch() ?: null;
    }

    public static function updateProfile(int $id, string $name, string $email, ?string $photo = null): void
    {
        $user = self::find($id);
        if (!$user) throw new \RuntimeException('Conta não encontrada.');

        if ($photo !== null && !self::photoColumnExists()) {
            throw new \RuntimeException('A coluna foto_perfil ainda não existe. Execute database/atualizar_perfil_e_contas.sql no phpMyAdmin.');
        }
        if ($photo !== null) {
            $stmt = Database::connect()->prepare('UPDATE pessoa SET nome = ?, email = ?, foto_perfil = ? WHERE id_pessoa = ?');
            $stmt->execute([$name, $email, $photo, $user['id_pessoa']]);
        } else {
            $stmt = Database::connect()->prepare('UPDATE pessoa SET nome = ?, email = ? WHERE id_pessoa = ?');
            $stmt->execute([$name, $email, $user['id_pessoa']]);
        }
    }

    public static function changePassword(int $id, string $password): void
    {
        $stmt = Database::connect()->prepare('UPDATE usuario SET senha = ? WHERE id_usuario = ?');
        $stmt->execute([password_hash($password, PASSWORD_DEFAULT), $id]);
    }

    // Mantidos para compatibilidade com as telas CRUD existentes.
    public static function update(int $id, string $name, string $email, string $login, string $password = ''): void
    {
        $user = self::find($id);
        if (!$user) throw new \RuntimeException('Usuário não encontrado.');
        $pdo = Database::connect();
        $stmt = $pdo->prepare('UPDATE pessoa SET nome = ?, email = ? WHERE id_pessoa = ?');
        $stmt->execute([$name, $email, $user['id_pessoa']]);
        if ($password !== '') {
            $stmt = $pdo->prepare('UPDATE usuario SET login = ?, senha = ? WHERE id_usuario = ?');
            $stmt->execute([$login, password_hash($password, PASSWORD_DEFAULT), $id]);
        } else {
            $stmt = $pdo->prepare('UPDATE usuario SET login = ? WHERE id_usuario = ?');
            $stmt->execute([$login, $id]);
        }
    }

    public static function delete(int $id): void
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare('DELETE FROM usuario WHERE id_usuario = ?');
        $stmt->execute([$id]);
    }
}
