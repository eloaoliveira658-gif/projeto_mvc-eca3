<div class="chat-container">
    <div class="chat-cabecalho">
        <span class="chat-etiqueta"><i class="fa-solid fa-comments"></i> COMUNIDADE ECA DIGITAL</span>
        <h1>Espaço de conversa</h1>
        <p>Compartilhe ideias, tire dúvidas e converse com respeito.</p>
    </div>

    <?php if (!empty($usuarioId)): ?>
        <form action="<?= e(url('chat/publicar')) ?>" method="POST" class="form-publicacao">
            <h2><i class="fa-regular fa-pen-to-square"></i> Criar publicação</h2>
            <label for="titulo-post">Título</label>
            <input id="titulo-post" type="text" name="titulo" placeholder="Sobre o que você quer conversar?" maxlength="150" required>
            <label for="conteudo-post">Mensagem</label>
            <textarea id="conteudo-post" name="conteudo" placeholder="Escreva sua mensagem..." required></textarea>
            <button type="submit">Publicar <i class="fa-solid fa-paper-plane"></i></button>
        </form>
    <?php else: ?>
        <div class="chat-aviso"><i class="fa-solid fa-circle-info"></i> Para publicar ou comentar, <a href="<?= e(url('user/login')) ?>">entre na sua conta</a>.</div>
    <?php endif; ?>

    <div class="chat-lista-titulo"><h2>Publicações recentes</h2><span><?= count($posts ?? []) ?> publicação(ões)</span></div>

    <?php if (!empty($posts)): ?>
        <?php foreach ($posts as $p): ?>
            <article class="post-card">
                <div class="post-autor"><span class="post-avatar"><i class="fa-regular fa-user"></i></span><div><strong><?= e($p['nome']) ?></strong><small><?= e(date('d/m/Y H:i', strtotime($p['data_criacao']))) ?></small></div></div>
                <h3><?= e($p['titulo']) ?></h3>
                <p><?= nl2br(e($p['conteudo'])) ?></p>
                <div class="post-acoes">
                    <a href="<?= e(url('chat/comentarios?id=' . (int)$p['id'])) ?>"><i class="fa-regular fa-comment"></i> Ver comentários</a>
                    <?php if (!empty($usuarioId) && (int)$usuarioId === (int)$p['usuario_id']): ?>
                        <form action="<?= e(url('chat/excluirPost')) ?>" method="POST" onsubmit="return confirm('Deseja excluir esta publicação?')"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button type="submit" class="botao-excluir"><i class="fa-regular fa-trash-can"></i> Excluir</button></form>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="chat-vazio"><i class="fa-regular fa-comments"></i><h3>Nenhuma publicação por aqui ainda</h3><p>Quando alguém publicar uma mensagem, ela aparecerá neste espaço.</p></div>
    <?php endif; ?>
</div>
