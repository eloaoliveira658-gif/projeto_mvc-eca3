<section class="banner" id="banner-principal">
    <div class="banner-texto">
        <h1>Seus direitos também existem no mundo digital!</h1>
        <p>Conheça seus direitos, descubra como se proteger e entenda a importância de uma internet mais segura para crianças e adolescentes.</p>
        <a href="<?= e(url('eca/index')) ?>" class="botao">Explore o site <i class="fa-solid fa-arrow-right"></i></a>
    </div>
</section>

<section class="explorar">
    <h2>Explore nosso site:</h2>
    <div class="cards">
        <a href="<?= e(url('eca/index')) ?>" class="card"><i class="fa-solid fa-book-open"></i><div><h3>Conheça o ECA</h3><p>Entenda a lei e seus direitos.</p></div></a>
        <a href="<?= e(url('seguranca/index')) ?>" class="card"><i class="fa-solid fa-shield-halved"></i><div><h3>Segurança Digital</h3><p>Aprenda a navegar com segurança.</p></div></a>
        <a href="<?= e(url('responsaveis/index')) ?>" class="card"><i class="fa-solid fa-people-group"></i><div><h3>Para Responsáveis</h3><p>Orientações para as famílias.</p></div></a>
        <a href="<?= e(url('direitos/index')) ?>" class="card"><i class="fa-solid fa-scale-balanced"></i><div><h3>Direitos Digitais</h3><p>Conheça seus direitos na internet.</p></div></a>
    </div>
</section>

<section class="informacoes">
    <div class="protecao">
        <h2>Por que precisamos de proteção digital?</h2>
        <p>A internet oferece oportunidades, mas também apresenta riscos. Crianças e adolescentes precisam ter seus direitos respeitados também no ambiente virtual.</p>
        <a href="<?= e(url('seguranca/index')) ?>" class="botao">Saiba mais <i class="fa-solid fa-arrow-right"></i></a>
    </div>

    <?php if (empty($_SESSION['usuario_id'])): ?>
        <div class="login" id="acesso-conta">
            <h2><i class="fa-solid fa-database"></i> Acesse nosso site</h2>
            <p>Entre ou crie sua conta para participar do Chat ECA Digital.</p>
            <form action="<?= e(url('user/login')) ?>" method="POST">
                <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf'] ??= bin2hex(random_bytes(32))) ?>">
                <input type="text" name="login" placeholder="Nome de usuário" required>
                <input type="password" name="senha" placeholder="Senha" required>
                <button type="submit" class="botao">Entrar</button>
                <a href="<?= e(url('user/create')) ?>" class="botao-secundario">Cadastrar-se</a>
            </form>
            <div class="visitante"><h3>Ou navegue sem login!</h3><p>Explore os conteúdos educativos do ECA Digital.</p><a href="<?= e(url('eca/index')) ?>" class="botao">Acessar como visitante</a></div>
        </div>
    <?php else: ?>
        <div class="protecao boas-vindas-conta">
            <h2>Que bom ter você aqui, <?= e($_SESSION['usuario']['nome'] ?? 'usuário') ?>!</h2>
            <p>Você já está conectado. Agora pode participar do Chat ECA Digital, compartilhar ideias e conversar com a comunidade.</p>
            <a href="<?= e(url('chat/index')) ?>" class="botao">Acessar o chat <i class="fa-regular fa-comments"></i></a>
        </div>
    <?php endif; ?>
</section>
