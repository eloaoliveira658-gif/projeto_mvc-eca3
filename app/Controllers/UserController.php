<?php
namespace App\Controllers;

use App\Models\User;
use App\Validators\UserValidator;

class UserController
{
    public function index(): void
    {
        $this->render('users/index', [
            'title' => 'Usuários',
            'users' => User::all(),
            'csrf' => $this->csrfToken(),
        ]);
    }

    public function show(string $id = ''): void
    {
        $user = User::find((int) $id);

        if (!$user) {
            http_response_code(404);
            exit('Usuário não encontrado');
        }

        $this->render('users/index', [
            'title' => 'Usuário',
            'users' => [$user],
        ]);
    }

    // Exibe o formulário de cadastro
    public function create(): void
    {
        $this->render('users/form', [
            'title' => 'Criar conta',
            'errors' => [],
            'old' => [],
            'csrf' => $this->csrfToken(),
        ]);
    }

    // Salva o cadastro no banco
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido');
        }

        $this->checkCsrf();

        $input = [
            'name' => trim($_POST['name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'login' => trim($_POST['login'] ?? ''),
            'password' => $_POST['password'] ?? '',
        ];

        $errors = (new UserValidator())->validate($input);

        if (!$errors && User::emailExists($input['email'])) {
            $errors['email'] = 'Este e-mail já está cadastrado.';
        }

        if (!$errors && User::loginExists($input['login'])) {
            $errors['login'] = 'Este usuário já está cadastrado.';
        }

        if ($errors) {
            http_response_code(422);

            $this->render('users/form', [
                'title' => 'Criar conta',
                'errors' => $errors,
                'old' => $input,
                'csrf' => $this->csrfToken(),
            ]);

            return;
        }

        User::create(
            $input['name'],
            $input['email'],
            $input['login'],
            $input['password']
        );

        header('Location: ' . url('user/login'));
        exit;
    }

    // Exibe o formulário e processa o login
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkCsrf();

            $login = trim($_POST['login'] ?? '');
            $password = $_POST['senha'] ?? '';

            $user = User::findByLogin($login);

            if ($user && password_verify($password, $user['senha'])) {
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }

                session_regenerate_id(true);

                $_SESSION['usuario_id'] = (int) $user['id'];
                $_SESSION['usuario'] = [
                    'id' => $user['id'],
                    'nome' => $user['name'],
                    'email' => $user['email'],
                    'login' => $user['login'],
                ];

                header('Location: ' . url('home/index'));
                exit;
            }

            $erro = 'Usuário ou senha incorretos.';

        } else {
            $erro = '';
        }

        $this->render('login', [
            'title' => 'Entrar',
            'erro' => $erro,
            'csrf' => $this->csrfToken(),
        ]);
    }

    // Encerra a sessão
    public function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION = [];
        session_destroy();

        header('Location: ' . url('user/login'));
        exit;
    }

    public function profile(): void
    {
        if (empty($_SESSION['usuario']['id'])) {
            header('Location: ' . url('user/login')); exit;
        }
        $user = User::find((int) $_SESSION['usuario']['id']);
        $this->render('users/profile', ['title' => 'Meu perfil', 'user' => $user]);
    }

    public function settings(): void
    {
        if (empty($_SESSION['usuario']['id'])) {
            header('Location: ' . url('user/login')); exit;
        }
        $user = User::find((int) $_SESSION['usuario']['id']);
        $this->render('users/settings', ['title' => 'Configurações', 'user' => $user]);
    }

    private function csrfToken(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

           return $_SESSION['csrf'] ??=
            bin2hex(random_bytes(32));
    }

    private function checkCsrf(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!hash_equals(
            $_SESSION['csrf'] ?? '',
            $_POST['csrf'] ?? ''
        )) {
            http_response_code(403);
            exit('Token inválido. Atualize a página.');
        }
    }

    private function render(string $view, array $data = []): void
    {
        $base = __DIR__ . '/../Views/';

        $renderFile = static function (
            string $__file,
            array $__data
        ): string {
            extract($__data, EXTR_SKIP);

            ob_start();
            require $__file;

            return ob_get_clean();
        };

        $content = $renderFile(
            $base . $view . '.php',
            $data
        );

        $vars = $data + ['content' => $content];

        echo $renderFile(
            $base . 'layouts/main.php',
            $vars
        );
    }

    // Salva as alterações do usuário
public function update(string $id = ''): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Método não permitido.');
    }

    $this->checkCsrf();

    $id = (int) $id;

    $user = User::find($id);

    if (!$user) {
        http_response_code(404);
        exit('Usuário não encontrado.');
    }

    $input = [
        'name' => trim($_POST['name'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'login' => trim($_POST['login'] ?? ''),
        'password' => $_POST['password'] ?? '',
    ];

    $errors = [];

    // Valida nome
    if ($input['name'] === '') {
        $errors['name'] = 'Informe o nome.';
    } elseif (mb_strlen($input['name']) > 100) {
         }

    // Valida e-mail
    if (!filter_var(
        $input['email'],
        FILTER_VALIDATE_EMAIL
    )) {
        $errors['email'] = 'Informe um e-mail válido.';
    }

    // Valida login
    if (!preg_match(
        '/^[a-zA-Z0-9_.-]{4,50}$/',
        $input['login']
    )) {
        $errors['login'] = 'Login inválido.';
    }

    // Valida senha somente se foi informada
    if (
        $input['password'] !== '' &&
        strlen($input['password']) < 8
    ) {
        $errors['password'] =
            'A senha precisa ter pelo menos 8 caracteres.';
    }

    // Verifica e-mail duplicado
    if (
        !$errors &&
        User::emailExists($input['email']) &&
        $input['email'] !== $user['email']
    ) {
        $errors['email'] =
            'Este e-mail já está cadastrado.';
    }

    // Verifica login duplicado
    if (
        !$errors &&
        User::loginExists($input['login'])
    ) {
        $current = User::findByLogin($input['login']);

        if (!$current || (int) $current['id'] !== $id) {
            $errors['login'] =
                'Este login já está cadastrado.';
        }
    }

    // Se houver erros, volta para o formulário
    if ($errors) {

        http_response_code(422);

        $this->render('users/edit', [
            'title' => 'Editar usuário',
            'user' => array_merge($user, $input),
            'errors' => $errors,
            'csrf' => $this->csrfToken(),
        ]);

        return;
    }

    // Atualiza no banco
    User::update(
        $id,
        $input['name'],
        $input['email'],
        $input['login'],
        $input['password']
    );

    header('Location: ' . url('user/index'));
    exit;
}

// Exclui o usuário
public function destroy(string $id = ''): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Método não permitido.');
    }

    $this->checkCsrf();

    User::delete((int) $id);

    header('Location: ' . url('user/index'));
    exit;
}
}