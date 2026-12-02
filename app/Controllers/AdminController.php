<?php
namespace App\Controllers;

use App\Models\User;
use App\Models\Database;

class AdminController extends PageController
{
    public function index(): void
    {
        if (empty($_SESSION['usuario']['id'])) {
            header('Location: ' . url('user/login')); exit;
        }
        if (empty($_SESSION['usuario']['is_admin'])) {
            http_response_code(403); exit('Acesso permitido somente para administradores.');
        }
        $pdo = Database::connect();
        $posts = $pdo->query(
            'SELECT p.id_postagem AS id, p.titulo, p.status, p.data_publicacao, pe.nome
             FROM postagem p
             INNER JOIN usuario u ON u.id_usuario=p.id_usuario
             INNER JOIN pessoa pe ON pe.id_pessoa=u.id_pessoa
             ORDER BY p.data_publicacao DESC LIMIT 10'
        )->fetchAll();
        $this->render('admin/index', 'Painel administrativo', [
            'stats' => User::adminStats(), 'posts' => $posts
        ]);
    }
}
