<?php
namespace App\Controllers;

use App\Models\Post;
use App\Models\Comentario;

require_once __DIR__ . '/Models/pageController.php';
require_once __DIR__ . '/../Models/Post.php';
require_once __DIR__ . '/../Models/Comentario.php';

class ChatController extends PageController
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function usuarioId(): int
    {
        return (int) ($_SESSION['usuario']['id'] ?? $_SESSION['usuario_id'] ?? 0);
    }

    private function exigirLogin(): void
    {
        if ($this->usuarioId() <= 0) {
            header('Location: ' . url('user/login'));
            exit;
        }
    }

    public function index(): void
    {
        $this->render('Chat/index', 'Chat ECA Digital', [
            'posts' => Post::listar(),
            'usuarioId' => $this->usuarioId(),
        ]);
    }

    public function publicar(): void
    {
        $this->exigirLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido.');
        }

        $titulo = trim($_POST['titulo'] ?? '');
        $conteudo = trim($_POST['conteudo'] ?? '');

        if ($titulo !== '' && $conteudo !== '') {
            Post::cadastrar($this->usuarioId(), $titulo, $conteudo);
        }

        header('Location: ' . url('chat/index'));
        exit;
    }

    public function comentarios(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $post = Post::buscar($id);
        if (!$post) {
            header('Location: ' . url('chat/index'));
            exit;
        }

        $this->render('Chat/comentario', 'Comentários', [
            'post' => $post,
            'comentarios' => Comentario::listarPorPost($id),
            'usuarioId' => $this->usuarioId(),
        ]);
    }

    public function comentar(): void
    {
        $this->exigirLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido.');
        }

        $postId = (int) ($_POST['post_id'] ?? 0);
        $conteudo = trim($_POST['conteudo'] ?? '');
        if ($postId > 0 && $conteudo !== '' && Post::buscar($postId)) {
            Comentario::cadastrar($postId, $this->usuarioId(), $conteudo);
        }

        header('Location: ' . url('chat/comentarios?id=' . $postId));
        exit;
    }

    public function excluirPost(): void
    {
        $this->exigirLogin();
        $id = (int) ($_POST['id'] ?? 0);
        Post::excluir($id, $this->usuarioId());
        header('Location: ' . url('chat/index'));
        exit;
    }

    public function excluirComentario(): void
    {
        $this->exigirLogin();
        $id = (int) ($_POST['id'] ?? 0);
        $postId = (int) ($_POST['post_id'] ?? 0);
        Comentario::excluir($id, $this->usuarioId());
        header('Location: ' . url('chat/comentarios?id=' . $postId));
        exit;
    }
}
