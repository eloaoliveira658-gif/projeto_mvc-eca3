<section class="pagina-admin">
    <h1>Painel administrativo</h1>
    <p>Bem-vindo(a), <?= e($_SESSION['usuario']['nome'] ?? 'Administrador') ?>. Esta área é exclusiva para administradores.</p>
    <div class="admin-resumo">
        <article><strong><?= (int)$stats['usuarios'] ?></strong><span>Usuários cadastrados</span></article>
        <article><strong><?= (int)$stats['postagens'] ?></strong><span>Postagens</span></article>
        <article><strong><?= (int)$stats['comentarios'] ?></strong><span>Comentários</span></article>
    </div>
    <h2>Gerenciamento</h2>
    <p><a class="botao" href="<?= e(url('user/index')) ?>">Gerenciar usuários</a>
       <a class="botao-secundario" href="<?= e(url('chat/index')) ?>">Ver comunidade</a></p>
    <h2>Postagens recentes</h2>
    <?php if (!$posts): ?><p>Ainda não há postagens.</p><?php else: ?>
    <ul class="lista">
        <?php foreach ($posts as $post): ?>
            <li><strong><?= e($post['titulo']) ?></strong> — <?= e($post['nome']) ?> — <?= e($post['status']) ?></li>
        <?php endforeach; ?>
    </ul>
    <?php endif; ?>
</section>
