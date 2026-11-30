<?php
namespace App\Controllers;

use App\Models\Post;
use App\Models\Comentario;

class ChatController extends PageController
{
    public function index(): void
    {
        $this->render('Chat/index', 'Chat ECA Digital', ['posts' => Post::listar()]);
    }

    public function publicar(): void
    {
        $this->exigirLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Método não permitido.'); }
        $titulo = trim($_POST['titulo'] ?? '');
        $conteudo = trim($_POST['conteudo'] ?? '');
        if ($titulo !== '' && $conteudo !== '') {
            Post::cadastrar((int) $_SESSION['usuario_id'], $titulo, $conteudo);
        }
        header('Location: ' . url('chat/index'));
        exit;
    }

    public function comentarios(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $post = Post::buscar($id);
        if (!$post) { http_response_code(404); exit('Publicação não encontrada.'); }
        $this->render('Chat/comentario', 'Comentários', [
            'post' => $post,
            'comentarios' => Comentario::listarPorPost($id),
        ]);
    }

    public function comentar(): void
    {
        $this->exigirLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Método não permitido.'); }
        $postId = (int) ($_POST['post_id'] ?? 0);
        $conteudo = trim($_POST['conteudo'] ?? '');
        if ($postId && $conteudo !== '' && Post::buscar($postId)) {
            Comentario::cadastrar($postId, (int) $_SESSION['usuario_id'], $conteudo);
        }
        header('Location: ' . url('chat/comentarios?id=' . $postId));
        exit;
    }

    public function excluirPost(): void
    {
        $this->exigirLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') Post::excluir((int) ($_POST['id'] ?? 0), (int) $_SESSION['usuario_id']);
        header('Location: ' . url('chat/index'));
        exit;
    }

    public function excluirComentario(): void
    {
        $this->exigirLogin();
        $id = (int) ($_POST['id'] ?? 0);
        $postId = (int) ($_POST['post_id'] ?? 0);
        Comentario::excluir($id, (int) $_SESSION['usuario_id']);
        header('Location: ' . url('chat/comentarios?id=' . $postId));
        exit;
    }

    private function exigirLogin(): void
    {
        if (empty($_SESSION['usuario_id'])) {
            header('Location: ' . url('user/login'));
            exit;
        }
    }
}
