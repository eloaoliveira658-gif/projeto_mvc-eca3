<?php
namespace App\Controllers;

use App\Models\User;
use App\Models\Database;

class AdminController extends PageController
{
    private function exigirAdmin(): void
    {
        if (empty($_SESSION['usuario']['id'])) {
            header('Location: ' . url('user/login'));
            exit;
        }
        if (empty($_SESSION['usuario']['is_admin'])) {
            http_response_code(403);
            exit('Acesso permitido somente para administradores.');
        }
    }

    private function validarPost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido.');
        }
        if (!hash_equals($_SESSION['csrf_admin'] ?? '', $_POST['csrf'] ?? '')) {
            http_response_code(403);
            exit('Token de segurança inválido. Atualize a página.');
        }
    }

    private function voltar(string $mensagem, string $tipo = 'sucesso'): void
    {
        $_SESSION['admin_flash'] = ['mensagem' => $mensagem, 'tipo' => $tipo];
        header('Location: ' . url('admin/index'));
        exit;
    }

    public function index(): void
    {
        $this->exigirAdmin();
        $pdo = Database::connect();
        $_SESSION['csrf_admin'] ??= bin2hex(random_bytes(32));

        $posts = $pdo->query(
            'SELECT p.id_postagem AS id, p.titulo, p.conteudo, p.status,
                    p.data_publicacao, u.id_usuario AS usuario_id, u.login,
                    u.status AS usuario_status, pe.nome,
                    (SELECT COUNT(*) FROM comentario c WHERE c.id_postagem = p.id_postagem) AS comentarios
             FROM postagem p
             INNER JOIN usuario u ON u.id_usuario = p.id_usuario
             INNER JOIN pessoa pe ON pe.id_pessoa = u.id_pessoa
             ORDER BY p.data_publicacao DESC'
        )->fetchAll();

        $usuarios = $pdo->query(
            'SELECT u.id_usuario AS id, u.login, u.status,
                    pe.nome,
                    (SELECT COUNT(*) FROM postagem p WHERE p.id_usuario = u.id_usuario) AS postagens
             FROM usuario u
             INNER JOIN pessoa pe ON pe.id_pessoa = u.id_pessoa
             ORDER BY pe.nome'
        )->fetchAll();

        $flash = $_SESSION['admin_flash'] ?? null;
        unset($_SESSION['admin_flash']);

        $this->render('admin/index', 'Painel administrativo', [
            'stats' => User::adminStats(),
            'posts' => $posts,
            'usuarios' => $usuarios,
            'csrf' => $_SESSION['csrf_admin'],
            'flash' => $flash,
        ]);
    }

    public function excluirPostagem(string $id = ''): void
    {
        $this->exigirAdmin();
        $this->validarPost();
        $postId = (int)$id;
        if ($postId < 1) $this->voltar('Publicação inválida.', 'erro');

        $pdo = Database::connect();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('DELETE FROM comentario WHERE id_postagem = ?');
            $stmt->execute([$postId]);
            $stmt = $pdo->prepare('DELETE FROM postagem WHERE id_postagem = ?');
            $stmt->execute([$postId]);
            if ($stmt->rowCount() < 1) {
                $pdo->rollBack();
                $this->voltar('A publicação não foi encontrada.', 'erro');
            }
            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
        $this->voltar('Publicação excluída com sucesso.');
    }

    public function alternarPermissaoPostagem(string $id = ''): void
    {
        $this->exigirAdmin();
        $this->validarPost();
        $usuarioId = (int)$id;
        if ($usuarioId < 1) $this->voltar('Usuário inválido.', 'erro');
        if ($usuarioId === (int)($_SESSION['usuario']['id'] ?? 0)) {
            $this->voltar('Você não pode bloquear sua própria conta.', 'erro');
        }

        $pdo = Database::connect();
        $stmt = $pdo->prepare('SELECT status FROM usuario WHERE id_usuario = ?');
        $stmt->execute([$usuarioId]);
        $statusAtual = $stmt->fetchColumn();
        if ($statusAtual === false) $this->voltar('Usuário não encontrado.', 'erro');

        $novoStatus = ($statusAtual === 'Bloqueado') ? 'Ativo' : 'Bloqueado';
        $stmt = $pdo->prepare('UPDATE usuario SET status = ? WHERE id_usuario = ?');
        $stmt->execute([$novoStatus, $usuarioId]);
        $this->voltar($novoStatus === 'Bloqueado'
            ? 'Este usuário não poderá criar novas postagens.'
            : 'A permissão para criar postagens foi restaurada.');
    }
}
