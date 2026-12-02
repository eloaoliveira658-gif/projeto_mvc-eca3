<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" 
content="width=device-width, 
initial-scale=1">
    <title><?= e($title ?? 'ECA Digital') ?></title>

    <!-- Imagem opcional: adicione public/img/logo.png antes de usar. -->
    <link rel="stylesheet" href="<?= e(asset('css/estilo.css')) ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<?php
$logado = !empty($_SESSION['usuario']['id']);
$usuarioMenu = $_SESSION['usuario'] ?? [];
$nomeMenu = $usuarioMenu['nome'] ?? 'Minha conta';
?>
<header class="topo">
    <div class="logo">
        <i class="fa-solid fa-shield-halved"></i>
        <div>
            <h1>ECA DIGITAL</h1>
            <span>Informação • Proteção • Segurança</span>
        </div>
    </div>

    <nav>
        <a href="<?= e(url('home/index')) ?>">Início</a>
        <a href="<?= e(url('eca/index')) ?>">Conheça o ECA</a>
        <a href="<?= e(url('direitos/index')) ?>">Direitos Digitais</a>
        <a href="<?= e(url('seguranca/index')) ?>">Segurança</a>
        <a href="<?= e(url('responsaveis/index')) ?>">Responsáveis</a>
        <a href="<?= e(url('chat/index')) ?>">Chat</a>
        <a href="<?= e(url('sobre/index')) ?>">Sobre Nós</a>
        <?php if (!empty($_SESSION['usuario']['is_admin'])): ?>
            <a href="<?= e(url('admin/index')) ?>">Painel ADM</a>
        <?php endif; ?>
    </nav>

    <div class="acoes">
        <button id="tema" type="button" aria-label="Alternar tema"><i class="fa-solid fa-moon"></i></button>
        <?php if ($logado): ?>
            <div class="perfil-menu">
                <button class="perfil-avatar" id="perfilToggle" type="button" aria-label="Abrir perfil" aria-expanded="false">
                    <i class="fa-solid fa-circle-user" aria-hidden="true"></i>
                </button>
                <div class="perfil-dropdown" id="perfilDropdown" hidden>
                    <div class="perfil-resumo">
                        <span class="perfil-icone"><i class="fa-solid fa-circle-user"></i></span>
                        <div><strong><?= e($nomeMenu) ?></strong><small><?= e($usuarioMenu['email'] ?? '') ?></small></div>
                    </div>
                    <a href="<?= e(url('user/profile')) ?>"><i class="fa-regular fa-user"></i> Meu perfil</a>
                    <a href="<?= e(url('user/settings')) ?>"><i class="fa-solid fa-gear"></i> Configurações</a>
                    <a href="<?= e(url('user/settings#privacidade')) ?>"><i class="fa-solid fa-shield-halved"></i> Privacidade e segurança</a>
                    <a href="<?= e(url('chat/index')) ?>"><i class="fa-regular fa-comments"></i> Chat ECA Digital</a>
                    <form action="<?= e(url('user/logout')) ?>" method="POST">
                        <button type="submit"><i class="fa-solid fa-right-from-bracket"></i> Sair da conta</button>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <a class="entrar-topo" href="<?= e(url('user/login')) ?>">Entrar</a>
        <?php endif; ?>
    </div>
</header>

<main class="conteudo-principal">
    <?= $content ?? '' ?>
</main>

<footer class="rodape">
    <div>
        <h2>ECA DIGITAL</h2>
        <p>Informação • Proteção • Segurança</p>
                <p>Um projeto educativo para informar, proteger e promover os direitos de crianças e adolescentes no ambiente digital.</p>

    </div>

     <div>
        <h3>Links rápidos</h3>
        <p><a href="<?= e(url('home/index')) ?>">Início</a> · <a href="<?= e(url('eca/index')) ?>">Conheça o ECA</a></p>
        <p><a href="<?= e(url('direitos/index')) ?>">Direitos Digitais</a> · <a href="<?= e(url('seguranca/index')) ?>">Segurança</a></p>
        <p><a href="<?= e(url('responsaveis/index')) ?>">Responsáveis</a> · <a href="<?= e(url('chat/index')) ?>">Chat</a></p>
    </div>

    <div>
        <h3>Onde encontrar ajuda</h3>
        <p>Conselho Tutelar | Polícia Federal | Disque 100</p>
    </div>

   

    <div>
        <h3>Fontes e Referências</h3>
        <p>ECA- Lei nº 8.069/1990</p>
        <p>ECA digital</p>
        <p>Lei geral de proteção de dados</p>
    </div>

    <div>
        <h3>Desenvolvido por:  </h3>
        <p>Intregantes do Projeto ECA Digital</p>
        <p>2026 ECA Digital. todos os direitos reservados</p>
    </div>
</footer>

<script src="<?= e(asset('js/app.js')) ?>"></script>

<!-- VLibras - Acessibilidade em Libras -->
<div vw class="enabled">
    <div vw-access-button class="active"></div>
    <div vw-plugin-wrapper>
        <div class="vw-plugin-top-wrapper"></div>
    </div>
</div>

<script src="https://vlibras.gov.br/app/vlibras-plugin.js"></script>

<script>
    new window.VLibras.Widget(
        'https://vlibras.gov.br/app'
    );
</script>

</body>
</html>
