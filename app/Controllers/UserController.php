<?php
namespace App\Controllers;

use App\Models\User;
use App\Validators\UserValidator;

class UserController
{
    public function index(): void
    {
        $this->requireAdmin();
        $this->render('users/index', ['title' => 'Gerenciar usuários', 'users' => User::all(), 'csrf' => $this->csrfToken()]);
    }

    public function show(string $id = ''): void
    {
        $this->requireAdmin();
        $user = User::find((int) $id);
        if (!$user) { http_response_code(404); exit('Usuário não encontrado'); }
        $this->render('users/index', ['title' => 'Usuário', 'users' => [$user], 'csrf' => $this->csrfToken()]);
    }

    public function create(): void
    {
        $this->render('users/form', ['title' => 'Criar conta', 'errors' => [], 'old' => [], 'csrf' => $this->csrfToken()]);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Método não permitido'); }
        $this->checkCsrf();
        $input = [
            'name' => trim($_POST['name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'birth_date' => trim($_POST['birth_date'] ?? ''),
            'sex' => trim($_POST['sex'] ?? ''),
            'address' => trim($_POST['address'] ?? ''),
            'city' => trim($_POST['city'] ?? ''),
            'login' => trim($_POST['login'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'admin_code' => trim($_POST['admin_code'] ?? ''),
        ];
        $errors = (new UserValidator())->validate($input);
        if (!$errors && User::emailExists($input['email'])) $errors['email'] = 'Este e-mail já está cadastrado.';
        if (!$errors && User::loginExists($input['login'])) $errors['login'] = 'Este usuário já está cadastrado.';

        if ($errors) {
            http_response_code(422);
            $this->render('users/form', ['title' => 'Criar conta', 'errors' => $errors, 'old' => $input, 'csrf' => $this->csrfToken()]);
            return;
        }

        // O código opcional só concede a função administrativa quando corresponde ao código configurado.
        $isAdmin = ($input['admin_code'] === '1234');
        User::create(
            $input['name'], $input['email'], $input['login'], $input['password'],
            $input['birth_date'], $input['sex'], $input['address'], $input['city'], $isAdmin
        );
        $this->render('users/success', ['title' => 'Cadastro realizado']);
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkCsrf();
            $login = trim($_POST['login'] ?? '');
            $password = $_POST['senha'] ?? '';
            $user = User::findByLogin($login);
            if ($user && password_verify($password, $user['senha'])) {
                session_regenerate_id(true);
                $_SESSION['usuario_id'] = (int) $user['id'];
                $_SESSION['usuario'] = [
                    'id' => (int) $user['id'], 'nome' => $user['name'],
                    'email' => $user['email'], 'login' => $user['login'],
                    'is_admin' => (bool) $user['is_admin'],
                ];
                header('Location: ' . url($user['is_admin'] ? 'admin/index' : 'home/index'));
                exit;
            }
            $erro = 'Usuário ou senha incorretos.';
        } else {
            $erro = '';
        }
        $this->render('login', ['title' => 'Entrar', 'erro' => $erro, 'csrf' => $this->csrfToken()]);
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        header('Location: ' . url('user/login'));
        exit;
    }

    public function profile(): void
    {
        $this->requireLogin();
        $user = User::find((int) $_SESSION['usuario']['id']);
        $this->render('users/profile', ['title' => 'Meu perfil', 'user' => $user]);
    }

    public function settings(): void
    {
        $this->requireLogin();
        $user = User::find((int) $_SESSION['usuario']['id']);
        $this->render('users/settings', [
            'title' => 'Configurações', 'user' => $user, 'csrf' => $this->csrfToken(),
            'mensagem' => $_SESSION['config_mensagem'] ?? '', 'erro' => $_SESSION['config_erro'] ?? '',
        ]);
        unset($_SESSION['config_mensagem'], $_SESSION['config_erro']);
    }

    // Cada pessoa pode alterar somente o próprio nome e e-mail.
    public function updateSettings(): void
    {
        $this->requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Método não permitido.'); }
        $this->checkCsrf();
        $id = (int) $_SESSION['usuario']['id'];
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $errors = [];
        if ($name === '' || mb_strlen($name) > 100) $errors[] = 'Informe um nome válido (até 100 caracteres).';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) $errors[] = 'Informe um e-mail válido.';
        if (User::emailExistsForAnotherUser($email, $id)) $errors[] = 'Este e-mail já está sendo usado por outra conta.';
        if ($errors) {
            $_SESSION['config_erro'] = implode(' ', $errors);
            header('Location: ' . url('user/settings')); exit;
        }
        User::updateBasicInfo($id, $name, $email);
        $_SESSION['usuario']['nome'] = $name;
        $_SESSION['usuario']['email'] = $email;
        $_SESSION['config_mensagem'] = 'Suas informações foram atualizadas com sucesso.';
        header('Location: ' . url('user/settings')); exit;
    }

    // Exclui a própria conta somente após confirmar a senha atual.
    public function deleteAccount(): void
    {
        $this->requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Método não permitido.'); }
        $this->checkCsrf();
        $id = (int) $_SESSION['usuario']['id'];
        if (!User::passwordMatches($id, $_POST['current_password'] ?? '')) {
            $_SESSION['config_erro'] = 'A senha informada está incorreta. A conta não foi excluída.';
            header('Location: ' . url('user/settings')); exit;
        }
        User::delete($id);
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        header('Location: ' . url('home/index')); exit;
    }

    public function update(string $id = ''): void
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Método não permitido.'); }
        $this->checkCsrf();
        $id = (int) $id;
        $user = User::find($id);
        if (!$user) { http_response_code(404); exit('Usuário não encontrado.'); }

        $input = [
            'name' => trim($_POST['name'] ?? ''), 'email' => trim($_POST['email'] ?? ''),
            'login' => trim($_POST['login'] ?? ''), 'password' => $_POST['password'] ?? '',
            'birth_date' => trim($_POST['birth_date'] ?? ''), 'sex' => trim($_POST['sex'] ?? ''),
            'address' => trim($_POST['address'] ?? ''), 'city' => trim($_POST['city'] ?? ''),
        ];
        $errors = [];
        if ($input['name'] === '') $errors['name'] = 'Informe o nome.';
        if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Informe um e-mail válido.';
        if (!preg_match('/^[a-zA-Z0-9_.-]{4,50}$/', $input['login'])) $errors['login'] = 'Login inválido.';
        if ($input['password'] !== '' && strlen($input['password']) < 8) $errors['password'] = 'A senha deve ter pelo menos 8 caracteres.';
        if (!$input['birth_date'] || $input['birth_date'] > date('Y-m-d')) $errors['birth_date'] = 'Informe uma data válida.';
        if (!in_array($input['sex'], ['Feminino','Masculino','Outro','Prefiro não informar'], true)) $errors['sex'] = 'Selecione uma opção.';
        if ($input['address'] === '') $errors['address'] = 'Informe o endereço.';
        if ($input['city'] === '') $errors['city'] = 'Informe a cidade.';
        if (User::emailExists($input['email']) && $input['email'] !== $user['email']) $errors['email'] = 'Este e-mail já está cadastrado.';
        if (User::loginExists($input['login'])) {
            $current = User::findByLogin($input['login']);
            if (!$current || (int)$current['id'] !== $id) $errors['login'] = 'Este login já está cadastrado.';
        }
        if ($errors) {
            http_response_code(422);
            $this->render('users/edit', ['title'=>'Editar usuário','user'=>array_merge($user,$input),'errors'=>$errors,'csrf'=>$this->csrfToken()]);
            return;
        }
        User::update($id, $input['name'], $input['email'], $input['login'], $input['password'], $input['birth_date'], $input['sex'], $input['address'], $input['city']);
        header('Location: ' . url('user/index')); exit;
    }

    public function destroy(string $id = ''): void
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Método não permitido.'); }
        $this->checkCsrf();
        if ((int)$id === (int)($_SESSION['usuario']['id'] ?? 0)) exit('Você não pode excluir sua própria conta enquanto estiver conectado.');
        User::delete((int)$id);
        header('Location: ' . url('user/index')); exit;
    }

    private function requireLogin(): void
    {
        if (empty($_SESSION['usuario']['id'])) { header('Location: ' . url('user/login')); exit; }
    }

    private function requireAdmin(): void
    {
        $this->requireLogin();
        if (empty($_SESSION['usuario']['is_admin'])) { http_response_code(403); exit('Acesso permitido somente para administradores.'); }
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
        $renderFile = static function (string $__file, array $__data): string {
            extract($__data, EXTR_SKIP); ob_start(); require $__file; return ob_get_clean();
        };
        $content = $renderFile($base . $view . '.php', $data);
        echo $renderFile($base . 'layouts/main.php', $data + ['content' => $content]);
    }
}
