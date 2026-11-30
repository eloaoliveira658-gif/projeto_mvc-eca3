<?php
namespace App\Controllers;

use App\Models\User;
use App\Validators\UserValidator;

class UserController
{
    public function index(): void
    {
        if (empty($_SESSION['usuario_id'])) { header('Location: ' . url('user/login')); exit; }
        header('Location: ' . url('home/index'));
        exit;
    }

    public function show(string $id = ''): void
    {
        $user = User::find((int) $id);
        if (!$user) { http_response_code(404); exit('Usuário não encontrado.'); }
        $this->render('users/index', ['title' => 'Usuário', 'users' => [$user]]);
    }

    public function create(): void
    {
        $this->render('users/form', ['title' => 'Criar conta', 'errors' => [], 'old' => [], 'csrf' => $this->csrfToken()]);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Método não permitido.'); }
        $this->checkCsrf();
        $input = [
            'name' => trim($_POST['name'] ?? ''),
            'email' => strtolower(trim($_POST['email'] ?? '')),
            'login' => trim($_POST['login'] ?? ''),
            'password' => $_POST['password'] ?? '',
        ];
        $errors = (new UserValidator())->validate($input);
        if (!$errors && User::loginExists($input['login'])) $errors['login'] = 'Este nome de usuário já está em uso.';

        if ($errors) {
            http_response_code(422);
            $this->render('users/form', ['title' => 'Criar conta', 'errors' => $errors, 'old' => $input, 'csrf' => $this->csrfToken()]);
            return;
        }

        try {
            $newId = User::create($input['name'], $input['email'], $input['login'], $input['password']);
            $created = User::find($newId);
            if (!$created) {
                throw new \RuntimeException('A conta foi criada, mas não foi possível carregar os dados. Tente entrar pela tela de login.');
            }
        } catch (\PDOException $e) {
            // Evita exibir detalhes internos do banco na tela.
            error_log('Falha ao criar conta: ' . $e->getMessage());
            $message = 'Não foi possível concluir o cadastro. Verifique se o nome de usuário é diferente dos já cadastrados e se o banco projeto_eca está atualizado.';
            $this->render('users/form', ['title' => 'Criar conta', 'errors' => ['general' => $message], 'old' => $input, 'csrf' => $this->csrfToken()]);
            return;
        } catch (\Throwable $e) {
            error_log('Falha ao finalizar cadastro: ' . $e->getMessage());
            $this->render('users/form', ['title' => 'Criar conta', 'errors' => ['general' => 'O cadastro não foi concluído. Confira a atualização do banco e tente novamente. Se a conta já tiver sido criada, entre pela opção Entrar.'], 'old' => $input, 'csrf' => $this->csrfToken()]);
            return;
        }

        // O cadastro termina sem entrar automaticamente. Primeiro mostramos a confirmação.
        // O usuário volta à página inicial e faz login com seu usuário e senha.
        $_SESSION['cadastro_sucesso'] = true;
        header('Location: ' . url('user/success'));
        exit;
    }

    public function success(): void
    {
        if (empty($_SESSION['cadastro_sucesso'])) {
            header('Location: ' . url('home/index'));
            exit;
        }
        unset($_SESSION['cadastro_sucesso']);
        $this->render('users/success', ['title' => 'Cadastro realizado com sucesso']);
    }

    public function login(): void
    {
        $erro = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkCsrf();
            $login = trim($_POST['login'] ?? $_POST['usuario'] ?? '');
            $password = $_POST['senha'] ?? '';
            $user = User::findByLogin($login);

            if ($user && password_verify($password, $user['senha'])) {
                session_regenerate_id(true);
                $_SESSION['usuario_id'] = (int) $user['id'];
                $_SESSION['usuario'] = [
                    'id' => (int) $user['id'],
                    'id_pessoa' => (int) $user['id_pessoa'],
                    'nome' => $user['name'],
                    'email' => $user['email'],
                    'login' => $user['login'],
                    'foto_perfil' => $user['foto_perfil'] ?? null,
                ];
                header('Location: ' . url('home/index'));
                exit;
            }
            $erro = 'Usuário ou senha incorretos.';
        }
        $this->render('login', ['title' => 'Entrar', 'erro' => $erro, 'csrf' => $this->csrfToken()]);
    }

    public function profile(): void
    {
        $this->exigirLogin();
        $user = User::find((int) $_SESSION['usuario_id']);
        if (!$user) { $_SESSION = []; session_destroy(); header('Location: ' . url('user/login')); exit; }
        $this->render('users/profile', ['title' => 'Meu perfil', 'user' => $user, 'csrf' => $this->csrfToken(), 'mensagem' => $_GET['salvo'] ?? '']);
    }

    public function updateProfile(): void
    {
        $this->exigirLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Método não permitido.'); }
        $this->checkCsrf();
        $userId = (int) $_SESSION['usuario_id'];
        $name = trim($_POST['name'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            header('Location: ' . url('user/profile?erro=1')); exit;
        }

        $photoPath = null;
        if (!empty($_FILES['foto']['name']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $tmp = $_FILES['foto']['tmp_name'];
            $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($tmp);
            $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
            if (!isset($allowed[$mime]) || $_FILES['foto']['size'] > 3 * 1024 * 1024) {
                header('Location: ' . url('user/profile?erro=foto')); exit;
            }
            $dir = dirname(__DIR__, 2) . '/public/uploads/perfis';
            if (!is_dir($dir)) mkdir($dir, 0775, true);
            $filename = 'perfil_' . $userId . '_' . bin2hex(random_bytes(6)) . '.' . $allowed[$mime];
            if (!move_uploaded_file($tmp, $dir . '/' . $filename)) {
                header('Location: ' . url('user/profile?erro=foto')); exit;
            }
            $photoPath = 'uploads/perfis/' . $filename;
        }

        User::updateProfile($userId, $name, $email, $photoPath);
        $updated = User::find($userId);
        $_SESSION['usuario'] = [
            'id' => (int) $updated['id'], 'id_pessoa' => (int) $updated['id_pessoa'],
            'nome' => $updated['name'], 'email' => $updated['email'],
            'login' => $updated['login'], 'foto_perfil' => $updated['foto_perfil'] ?? null,
        ];
        header('Location: ' . url('user/profile?salvo=1'));
        exit;
    }

    public function settings(): void
    {
        $this->exigirLogin();
        $this->render('users/settings', ['title' => 'Configurações', 'csrf' => $this->csrfToken(), 'erro' => '']);
    }

    public function changePassword(): void
    {
        $this->exigirLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Método não permitido.'); }
        $this->checkCsrf();
        $current = $_POST['senha_atual'] ?? '';
        $new = $_POST['nova_senha'] ?? '';
        $user = User::findByLogin($_SESSION['usuario']['login']);
        if (!$user || !password_verify($current, $user['senha']) || strlen($new) < 8) {
            header('Location: ' . url('user/settings?erro=senha')); exit;
        }
        User::changePassword((int) $_SESSION['usuario_id'], $new);
        header('Location: ' . url('user/settings?salvo=1')); exit;
    }

    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Método não permitido.'); }
        $this->checkCsrf();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        header('Location: ' . url('home/index'));
        exit;
    }

    public function update(string $id = ''): void
    {
        $this->exigirLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Método não permitido.'); }
        $this->checkCsrf();
        $id = (int) $id;
        if ($id !== (int) $_SESSION['usuario_id']) { http_response_code(403); exit('Acesso não permitido.'); }
        $input = ['name' => trim($_POST['name'] ?? ''), 'email' => trim($_POST['email'] ?? ''), 'login' => trim($_POST['login'] ?? ''), 'password' => $_POST['password'] ?? ''];
        if ($input['name'] === '' || !filter_var($input['email'], FILTER_VALIDATE_EMAIL) || User::loginExists($input['login'])) { header('Location: ' . url('user/profile?erro=1')); exit; }
        User::update($id, $input['name'], $input['email'], $input['login'], $input['password']);
        header('Location: ' . url('user/profile?salvo=1')); exit;
    }

    public function destroy(string $id = ''): void
    {
        $this->exigirLogin();
        if ((int) $id !== (int) $_SESSION['usuario_id']) { http_response_code(403); exit('Acesso não permitido.'); }
        User::delete((int) $id);
        $this->logout();
    }

    private function exigirLogin(): void
    {
        if (empty($_SESSION['usuario_id'])) { header('Location: ' . url('user/login')); exit; }
    }

    private function csrfToken(): string
    {
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    private function checkCsrf(): void
    {
        if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
            http_response_code(403); exit('Token inválido. Atualize a página.');
        }
    }

    private function render(string $view, array $data = []): void
    {
        $base = __DIR__ . '/../Views/';
        $file = $base . $view . '.php';
        if (!is_file($file)) { http_response_code(404); exit('Página não encontrada.'); }
        $renderFile = static function (string $__file, array $__data): string {
            extract($__data, EXTR_SKIP); ob_start(); require $__file; return ob_get_clean();
        };
        $content = $renderFile($file, $data);
        echo $renderFile($base . 'layouts/main.php', $data + ['content' => $content]);
    }
}
