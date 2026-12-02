<section class="pagina-admin painel-admin-novo">
    <header class="admin-topo-novo">
        <div class="admin-topo-icone"><i class="fa-solid fa-shield-halved"></i></div>
        <div class="admin-topo-texto">
            <span class="admin-selo-novo">ÁREA RESTRITA</span>
            <h1>Painel administrativo</h1>
            <p>Olá, <?= e($_SESSION['usuario']['nome'] ?? 'Administrador') ?>. Acompanhe a comunidade e modere as publicações.</p>
        </div>
        <a class="admin-voltar-site" href="<?= e(url('home/index')) ?>"><i class="fa-solid fa-arrow-left"></i> Voltar ao site</a>
    </header>

    <?php if (!empty($flash)): ?>
        <div class="admin-alerta <?= ($flash['tipo'] ?? '') === 'erro' ? 'admin-alerta-erro' : 'admin-alerta-ok' ?>">
            <i class="fa-solid <?= ($flash['tipo'] ?? '') === 'erro' ? 'fa-circle-exclamation' : 'fa-circle-check' ?>"></i>
            <?= e($flash['mensagem']) ?>
        </div>
    <?php endif; ?>

    <section class="admin-secao">
        <div class="admin-titulo-secao"><div><span>RESUMO</span><h2>Visão geral</h2></div><p>Números da comunidade</p></div>
        <div class="admin-resumo admin-resumo-novo">
            <article class="admin-metrica"><span class="admin-metrica-icone roxo"><i class="fa-solid fa-users"></i></span><div><strong><?= (int)$stats['usuarios'] ?></strong><small>Usuários cadastrados</small></div></article>
            <article class="admin-metrica"><span class="admin-metrica-icone azul"><i class="fa-solid fa-newspaper"></i></span><div><strong><?= (int)$stats['postagens'] ?></strong><small>Publicações</small></div></article>
            <article class="admin-metrica"><span class="admin-metrica-icone verde"><i class="fa-solid fa-comments"></i></span><div><strong><?= (int)$stats['comentarios'] ?></strong><small>Comentários</small></div></article>
        </div>
    </section>

    <section class="admin-secao">
        <div class="admin-titulo-secao"><div><span>MODERAÇÃO</span><h2>Publicações da comunidade</h2></div><span class="admin-total-pill"><?= count($posts) ?> publicação(ões)</span></div>
        <p class="admin-ajuda-secao">Confira o conteúdo publicado. Se algo desrespeitar as regras da comunidade, você pode remover a publicação.</p>
        <?php if (!$posts): ?>
            <div class="admin-vazio-novo"><i class="fa-regular fa-folder-open"></i><strong>Nenhuma publicação por enquanto</strong><span>Quando os usuários publicarem, elas aparecerão aqui.</span></div>
        <?php else: ?>
            <div class="admin-postagens-grid">
                <?php foreach ($posts as $post): ?>
                    <article class="admin-post-card">
                        <div class="admin-post-card-topo">
                            <span class="admin-post-tag"><i class="fa-regular fa-file-lines"></i> Publicação #<?= (int)$post['id'] ?></span>
                            <span class="admin-post-status <?= ($post['status'] ?? '') === 'Ativo' ? 'status-ativo' : 'status-outro' ?>"><?= e($post['status'] ?: 'Sem status') ?></span>
                        </div>
                        <h3><?= e($post['titulo']) ?></h3>
                        <p class="admin-post-conteudo"><?= nl2br(e($post['conteudo'])) ?></p>
                        <div class="admin-post-meta">
                            <span><i class="fa-regular fa-user"></i> <?= e($post['nome']) ?> <small>(@<?= e($post['login']) ?>)</small></span>
                            <span><i class="fa-regular fa-calendar"></i> <?= !empty($post['data_publicacao']) ? date('d/m/Y H:i', strtotime($post['data_publicacao'])) : 'Data não informada' ?></span>
                            <span><i class="fa-regular fa-comment"></i> <?= (int)$post['comentarios'] ?> comentário(s)</span>
                        </div>
                        <div class="admin-post-acoes">
                            <form method="POST" action="<?= e(url('admin/excluirPostagem/' . (int)$post['id'])) ?>" onsubmit="return confirm('Tem certeza de que deseja excluir esta publicação e seus comentários? Esta ação não pode ser desfeita.');">
                                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                <button class="admin-btn-excluir" type="submit"><i class="fa-solid fa-trash-can"></i> Excluir publicação</button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="admin-secao">
        <div class="admin-titulo-secao"><div><span>CONTROLE DE ACESSO</span><h2>Permissão para publicar</h2></div><span class="admin-total-pill"><?= count($usuarios) ?> usuário(s)</span></div>
        <p class="admin-ajuda-secao">Bloquear a publicação impede que a conta crie novas postagens. O usuário ainda poderá entrar no site e acompanhar o conteúdo.</p>
        <div class="admin-usuarios-lista">
            <?php foreach ($usuarios as $usuario): ?>
                <article class="admin-usuario-linha">
                    <div class="admin-usuario-avatar"><i class="fa-solid fa-user"></i></div>
                    <div class="admin-usuario-info"><strong><?= e($usuario['nome']) ?></strong><span>@<?= e($usuario['login']) ?> · <?= (int)$usuario['postagens'] ?> publicação(ões)</span></div>
                    <span class="admin-usuario-status <?= ($usuario['status'] ?? '') === 'Bloqueado' ? 'usuario-bloqueado' : 'usuario-liberado' ?>">
                        <i class="fa-solid <?= ($usuario['status'] ?? '') === 'Bloqueado' ? 'fa-ban' : 'fa-circle-check' ?>"></i>
                        <?= ($usuario['status'] ?? '') === 'Bloqueado' ? 'Postagem bloqueada' : 'Pode publicar' ?>
                    </span>
                    <?php if ((int)$usuario['id'] !== (int)($_SESSION['usuario']['id'] ?? 0)): ?>
                        <form method="POST" action="<?= e(url('admin/alternarPermissaoPostagem/' . (int)$usuario['id'])) ?>" onsubmit="return confirm('Deseja alterar a permissão de postagem deste usuário?');">
                            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                            <?php if (($usuario['status'] ?? '') === 'Bloqueado'): ?>
                                <button type="submit" class="admin-btn-liberar"><i class="fa-solid fa-unlock"></i> Permitir postagem</button>
                            <?php else: ?>
                                <button type="submit" class="admin-btn-bloquear"><i class="fa-solid fa-ban"></i> Impedir postagem</button>
                            <?php endif; ?>
                        </form>
                    <?php else: ?>
                        <span class="admin-propria-conta">Sua conta</span>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
            <?php if (!$usuarios): ?><div class="admin-vazio-novo">Nenhum usuário cadastrado.</div><?php endif; ?>
        </div>
    </section>

    <nav class="admin-links-rapidos">
        <a href="<?= e(url('user/index')) ?>"><i class="fa-solid fa-user-gear"></i><span><strong>Gerenciar usuários</strong><small>Consultar e editar contas</small></span><i class="fa-solid fa-chevron-right"></i></a>
        <a href="<?= e(url('chat/index')) ?>"><i class="fa-solid fa-comments"></i><span><strong>Abrir comunidade</strong><small>Ver o mural como visitante</small></span><i class="fa-solid fa-chevron-right"></i></a>
    </nav>
</section>
