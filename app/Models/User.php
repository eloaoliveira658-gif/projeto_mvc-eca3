<?php
namespace App\Models;

class User
{
    public static function all(): array
    {
        $sql = 'SELECT u.id_usuario AS id, u.login,
                       p.nome AS name, p.email,
                       p.data_nascimento, p.sexo, p.endereco, p.cidade,
                       EXISTS(SELECT 1 FROM administrador a WHERE a.id_usuario = u.id_usuario) AS is_admin
                FROM usuario u
                INNER JOIN pessoa p ON p.id_pessoa = u.id_pessoa
                ORDER BY p.nome';
        return Database::connect()->query($sql)->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT u.id_usuario AS id, u.id_pessoa, u.login,
                    p.nome AS name, p.email, p.data_nascimento,
                    p.sexo, p.endereco, p.cidade,
                    EXISTS(SELECT 1 FROM administrador a WHERE a.id_usuario = u.id_usuario) AS is_admin
             FROM usuario u INNER JOIN pessoa p ON p.id_pessoa = u.id_pessoa
             WHERE u.id_usuario = ?'
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function emailExists(string $email): bool
    {
        $stmt = Database::connect()->prepare('SELECT 1 FROM pessoa WHERE email = ?');
        $stmt->execute([$email]);
        return (bool) $stmt->fetchColumn();
    }

    public static function loginExists(string $login): bool
    {
        $stmt = Database::connect()->prepare('SELECT 1 FROM usuario WHERE login = ?');
        $stmt->execute([$login]);
        return (bool) $stmt->fetchColumn();
    }

    public static function emailExistsForAnotherUser(string $email, int $userId): bool
    {
        $stmt = Database::connect()->prepare(
            'SELECT 1 FROM pessoa p INNER JOIN usuario u ON u.id_pessoa = p.id_pessoa
             WHERE p.email = ? AND u.id_usuario <> ? LIMIT 1'
        );
        $stmt->execute([$email, $userId]);
        return (bool) $stmt->fetchColumn();
    }

    public static function updateBasicInfo(int $id, string $name, string $email): void //
    {
        $stmt = Database::connect()->prepare(
            'UPDATE pessoa p INNER JOIN usuario u ON u.id_pessoa = p.id_pessoa
             SET p.nome = ?, p.email = ? WHERE u.id_usuario = ?'
        );
        $stmt->execute([$name, $email, $id]);
    }

    public static function passwordMatches(int $id, string $password): bool
    {
        $stmt = Database::connect()->prepare('SELECT senha FROM usuario WHERE id_usuario = ?');
        $stmt->execute([$id]);
        $hash = $stmt->fetchColumn();
        return is_string($hash) && password_verify($password, $hash);
    }

    public static function create(
        string $name, string $email, string $login, string $password,
        string $birthDate, string $sex, string $address, string $city,
        bool $isAdmin = false
    ): int {
        $pdo = Database::connect();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO pessoa (nome, email, data_nascimento, sexo, endereco, cidade)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([$name, $email, $birthDate, $sex, $address, $city]);
            $idPessoa = (int) $pdo->lastInsertId();

            $stmt = $pdo->prepare(
                'INSERT INTO usuario (id_pessoa, login, senha) VALUES (?, ?, ?)'
            );
            $stmt->execute([$idPessoa, $login, password_hash($password, PASSWORD_DEFAULT)]);
            $idUsuario = (int) $pdo->lastInsertId();

            if ($isAdmin) {
                $stmt = $pdo->prepare(
                    "INSERT INTO administrador (id_usuario, cargo, data_admissao, status)
                     VALUES (?, 'Administrador', CURRENT_DATE(), 'Ativo')"
                );
                $stmt->execute([$idUsuario]);
            }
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
            'SELECT u.id_usuario AS id, u.login, u.senha,
                    p.nome AS name, p.email,
                    EXISTS(SELECT 1 FROM administrador a WHERE a.id_usuario = u.id_usuario AND a.status = "Ativo") AS is_admin
             FROM usuario u INNER JOIN pessoa p ON p.id_pessoa = u.id_pessoa
             WHERE u.login = ? LIMIT 1'
        );
        $stmt->execute([$login]);
        return $stmt->fetch() ?: null;
    }

    public static function update(
        int $id, string $name, string $email, string $login, string $password = '',
        string $birthDate = '', string $sex = '', string $address = '', string $city = ''
    ): void {
        $pdo = Database::connect();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('SELECT id_pessoa FROM usuario WHERE id_usuario = ?');// atualizar
            $stmt->execute([$id]);
            $idPessoa = $stmt->fetchColumn();
            if (!$idPessoa) throw new \RuntimeException('Usuário não encontrado.');

            $stmt = $pdo->prepare(
                'UPDATE pessoa SET nome=?, email=?, data_nascimento=?, sexo=?, endereco=?, cidade=?
                 WHERE id_pessoa=?'
            );
            $stmt->execute([$name, $email, $birthDate, $sex, $address, $city, $idPessoa]);

            if ($password !== '') {
                $stmt = $pdo->prepare('UPDATE usuario SET login=?, senha=? WHERE id_usuario=?'); //verifica
                $stmt->execute([$login, password_hash($password, PASSWORD_DEFAULT), $id]);
            } else {
                $stmt = $pdo->prepare('UPDATE usuario SET login=? WHERE id_usuario=?');
                $stmt->execute([$login, $id]);
            }
            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
    }

    public static function delete(int $id): void
    {
        $pdo = Database::connect();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('SELECT id_pessoa FROM usuario WHERE id_usuario=?');
            $stmt->execute([$id]);
            $idPessoa = $stmt->fetchColumn();
            if (!$idPessoa) throw new \RuntimeException('Usuário não encontrado.');

            // Remove primeiro os vínculos dependentes para respeitar as chaves estrangeiras.
            $pdo->prepare('DELETE FROM administrador WHERE id_usuario=?')->execute([$id]);
            $pdo->prepare('DELETE c FROM comentario c INNER JOIN postagem p ON p.id_postagem=c.id_postagem WHERE p.id_usuario=?')->execute([$id]);
            $pdo->prepare('DELETE FROM comentario WHERE id_usuario=?')->execute([$id]);
            $pdo->prepare('DELETE FROM postagem WHERE id_usuario=?')->execute([$id]);
            $pdo->prepare('DELETE FROM usuario WHERE id_usuario=?')->execute([$id]);
            $pdo->prepare('DELETE FROM pessoa WHERE id_pessoa=?')->execute([$idPessoa]);
            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
    }


    public static function postingAllowed(int $id): bool
    {
        $stmt = Database::connect()->prepare("SELECT status FROM usuario WHERE id_usuario = ?");
        $stmt->execute([$id]);
        return $stmt->fetchColumn() === 'Ativo';
    }

    public static function adminStats(): array
    {
        $pdo = Database::connect();
        return [
            'usuarios' => (int) $pdo->query('SELECT COUNT(*) FROM usuario')->fetchColumn(),
            'postagens' => (int) $pdo->query('SELECT COUNT(*) FROM postagem')->fetchColumn(),
            'comentarios' => (int) $pdo->query('SELECT COUNT(*) FROM comentario')->fetchColumn(),
        ];
    }
}
