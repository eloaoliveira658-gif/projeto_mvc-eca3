<?php
$logado = !empty($_SESSION['usuario_id']);
$usuarioMenu = $_SESSION['usuario'] ?? [];
$nomeMenu = $usuarioMenu['nome'] ?? 'Minha conta';
$fotoMenu = $usuarioMenu['foto_perfil'] ?? null;
$letraMenu = strtoupper(substr($nomeMenu, 0, 1));
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'ECA Digital') ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/estilo.css')) ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<header class="topo">
    <a class="logo" href="<?= e(url('home/index')) ?>">
        <i class="fa-solid fa-shield-halved"></i>
        <span class="logo-texto"><strong>ECA DIGITAL</strong><small>Informação • Proteção • Segurança</small></span>
    </a>

    <nav class="menu-principal">
        <a href="<?= e(url('home/index')) ?>">Início</a>
        <a href="<?= e(url('eca/index')) ?>">Conheça o ECA</a>
        <a href="<?= e(url('direitos/index')) ?>">Direitos Digitais</a>
        <a href="<?= e(url('seguranca/index')) ?>">Segurança</a>
        <a href="<?= e(url('responsaveis/index')) ?>">Responsáveis</a>
        <a href="<?= e(url('chat/index')) ?>">Chat</a>
        <a href="<?= e(url('sobre/index')) ?>">Sobre Nós</a>
    </nav>

    <div class="acoes">
        <button id="tema" class="botao-tema" type="button" aria-label="Alternar tema"><i class="fa-solid fa-moon"></i></button>
        <?php if ($logado): ?>
            <div class="perfil-menu">
                <button class="perfil-avatar" id="perfilToggle" type="button" aria-label="Abrir menu do perfil" aria-expanded="false">
                    <?php if ($fotoMenu): ?>
                        <img src="<?= e(asset($fotoMenu)) ?>" alt="Foto de perfil">
                    <?php else: ?>
                        <i class="fa-solid fa-circle-user" aria-hidden="true"></i>
                    <?php endif; ?>
                </button>
                <div class="perfil-dropdown" id="perfilDropdown">
                    <div class="perfil-resumo">
                        <?php if ($fotoMenu): ?><img src="<?= e(asset($fotoMenu)) ?>" alt=""><?php else: ?><span class="perfil-letra"><i class="fa-solid fa-circle-user" aria-hidden="true"></i></span><?php endif; ?>
                        <div><strong><?= e($nomeMenu) ?></strong><small><?= e($usuarioMenu['email'] ?? '') ?></small></div>
                    </div>
                    <a href="<?= e(url('user/profile')) ?>"><i class="fa-regular fa-user"></i> Meu perfil</a>
                    <a href="<?= e(url('user/settings')) ?>"><i class="fa-solid fa-gear"></i> Configurações</a>
                    <a href="<?= e(url('user/settings#privacidade')) ?>"><i class="fa-solid fa-shield-halved"></i> Privacidade e segurança</a>
                    <a href="<?= e(url('chat/index')) ?>"><i class="fa-regular fa-comments"></i> Meu chat</a>
                    <form action="<?= e(url('user/logout')) ?>" method="POST">
                        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf'] ??= bin2hex(random_bytes(32))) ?>">
                        <button type="submit"><i class="fa-solid fa-right-from-bracket"></i> Sair da conta</button>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <a class="entrar-topo" href="<?= e(url('user/login')) ?>">Entrar</a>
        <?php endif; ?>
    </div>
</header>

<main class="main-conteudo">
    <?= $content ?? '' ?>
</main>

<footer class="rodape">
    <div><h2>ECA DIGITAL</h2><p>Informação • Proteção • Segurança</p></div>
    <div><p>Um projeto educativo para informar, proteger e promover os direitos de crianças e adolescentes no ambiente digital.</p></div>
    <div><h3>Links rápidos</h3><p>Início | Conheça o ECA | Direitos Digitais</p><p>Segurança | Responsáveis | Chat</p></div>
    <div><h3>Fontes e Referências</h3><p>ECA - Lei nº 8.069/1990</p><p>Brasil (gov.br)</p></div>
    <div><h3>Desenvolvido por:</h3><p>Projeto ECA Digital ♥️</p></div>
</footer>
<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
