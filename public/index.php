<?php
declare(strict_types=1);

// 0) Caminho base: '/projeto_mvc' em subpasta, '' em VirtualHost
$base = dirname(dirname($_SERVER['SCRIPT_NAME']));
define('BASE_URL', rtrim(str_replace('\\', '/', $base), '/'));


// 1) Autoload
spl_autoload_register(function (string $class) {
    $relative = str_replace(['App\\', '\\'], ['', '/'], $class) . '.php';
    $file = __DIR__ . '/../app/' . $relative;
    if (is_file($file)) {
        require_once $file;
        return;
    }

    // Os arquivos antigos do projeto usam maiúsculas/minúsculas diferentes.
    $directory = dirname($file);
    if (is_dir($directory)) {
        foreach (scandir($directory) as $item) {
            if (strtolower($item) === strtolower(basename($relative))) {
                require_once $directory . '/' . $item;
                return;
            }
        }
    }
});

require __DIR__ . '/../app/helpers.php';

// 2) Interpretação da URL
$url = explode('/', trim($_GET['url'] ?? 'home/index', '/'));
$controller = 'App\\Controllers\\' . ucfirst($url[0]) . 'Controller';
$method = $url[1] ?? 'index';
$params = array_slice($url, 2);

// 3) Validação e despacho
if (!class_exists($controller) || !method_exists($controller, $method)) {
    http_response_code(404);
    exit("Página não encontrada");
}

(new $controller())->$method(...$params);