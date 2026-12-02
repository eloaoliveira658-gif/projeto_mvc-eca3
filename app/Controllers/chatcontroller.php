<?php
namespace App\Controllers;

use App\Models\Database;
use App\Models\Post;
use App\Models\User;

class ChatController extends PageController
{
    private Post $post;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->post = new Post(Database::connect());
    }

    public function index(): void
    {
        $posts = $this->post->listar();
        $comentariosPorPost = [];
        $usuario = $_SESSION['usuario'] ?? null;
        foreach ($posts as $item) {
            $id = (int)$item['id'];
            $comentariosPorPost[$id] = $this->post->comentarios($id);
        }
        $this->render('Chat/index', 'Chat da Comunidade', [
            'posts' => $posts,
            'comentariosPorPost' => $comentariosPorPost,
        ]);
    }

    public function publicar(): void
    {
        $usuario = $this->exigirLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!User::postingAllowed((int)$usuario['id'])) {
                $_SESSION['chat_erro'] = 'Sua conta está temporariamente impedida de criar novas postagens.';
                header('Location: ' . url('chat/index'));
                exit;
            }
            $titulo = trim($_POST['titulo'] ?? '');
            $conteudo = trim($_POST['conteudo'] ?? '');
            if ($titulo !== '' && $conteudo !== '') {
                $this->post->cadastrar((int)$usuario['id'], $titulo, $conteudo);
            }
        }
        header('Location: ' . url('chat/index'));
        exit;
    }

    public function comentar(): void
    {
        $usuario = $this->exigirLogin();
        $postId = (int)($_POST['post_id'] ?? 0);
        $conteudo = trim($_POST['conteudo'] ?? '');
        if ($postId > 0 && $conteudo !== '') $this->post->comentar($postId, (int)$usuario['id'], $conteudo);
        header('Location: ' . url('chat/index#post-' . $postId));
        exit;
    }

    private function exigirLogin(): array
    {
        $usuario = $_SESSION['usuario'] ?? null;
        if (!$usuario) {
            header('Location: ' . url('user/login'));
            exit;
        }
        return $usuario;
    }
}
