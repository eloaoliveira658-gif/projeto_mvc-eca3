<div class="chat-container">
    <a class="chat-voltar" href="<?= e(url('chat/index')) ?>"><i class="fa-solid fa-arrow-left"></i> Voltar ao chat</a>

    <article class="post-card post-destaque">
        <div class="post-autor"><span class="post-avatar"><i class="fa-regular fa-user"></i></span><div><strong><?= e($post['nome']) ?></strong><small>Publicação</small></div></div>
        <h2><?= e($post['titulo']) ?></h2>
        <p><?= nl2br(e($post['conteudo'])) ?></p>
    </article>

    <div class="chat-lista-titulo"><h2>Comentários</h2><span><?= count($comentarios ?? []) ?> comentário(s)</span></div>

    <?php if (!empty($comentarios)): ?>
        <?php foreach ($comentarios as $c): ?>
            <div class="comentario-card">
                <strong><?= e($c['nome']) ?></strong>
                <p><?= nl2br(e($c['conteudo'])) ?></p>
                <small><?= e(date('d/m/Y H:i', strtotime($c['data_criacao']))) ?></small>
                <?php if (!empty($usuarioId) && (int)$usuarioId === (int)$c['usuario_id']): ?>
                    <form action="<?= e(url('chat/excluirComentario')) ?>" method="POST"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>"><input type="hidden" name="post_id" value="<?= (int)$post['id'] ?>"><button type="submit" class="botao-excluir">Excluir comentário</button></form>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="chat-sem-comentarios">Ainda não há comentários. Seja a primeira pessoa a comentar!</p>
    <?php endif; ?>

    <?php if (!empty($usuarioId)): ?>
        <form action="<?= e(url('chat/comentar')) ?>" method="POST" class="form-publicacao form-comentario">
            <input type="hidden" name="post_id" value="<?= (int)$post['id'] ?>">
            <label for="comentario">Deixe seu comentário</label>
            <textarea id="comentario" name="conteudo" placeholder="Escreva um comentário respeitoso..." required></textarea>
            <button type="submit">Enviar comentário <i class="fa-solid fa-paper-plane"></i></button>
        </form>
    <?php else: ?>
        <div class="chat-aviso">Faça <a href="<?= e(url('user/login')) ?>">login</a> para comentar.</div>
    <?php endif; ?>
</div>
