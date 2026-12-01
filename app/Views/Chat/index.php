<div class="chat-page">
  <section class="chat-hero">
    <span class="chat-hero-icon"><i class="fa-solid fa-comments"></i></span>
    <div><span class="chat-eyebrow">COMUNIDADE ECA DIGITAL</span><h1>Chat da Comunidade</h1>
    <p>Compartilhe ideias, tire dúvidas e participe de conversas sobre direitos e segurança digital.</p></div>
  </section>

  <?php if (!empty($_SESSION['usuario'])): ?>
    <form action="<?= e(url('chat/publicar')) ?>" method="POST" class="composer-card">
      <div class="composer-heading"><i class="fa-solid fa-pen-to-square"></i><div><h2>Crie uma publicação</h2><p>Uma boa conversa começa com uma ideia.</p></div></div>
      <label for="titulo-post">Título da publicação</label>
      <input id="titulo-post" type="text" name="titulo" maxlength="150" placeholder="Dê um título para sua publicação" required>
      <label for="conteudo-post">O que você deseja compartilhar?</label>
      <textarea id="conteudo-post" name="conteudo" rows="4" placeholder="Escreva sua ideia, dúvida ou informação..." required></textarea>
      <div class="composer-footer"><small>Seja respeitoso e não compartilhe dados pessoais.</small><button type="submit"><i class="fa-solid fa-paper-plane"></i> Publicar</button></div>
    </form>
  <?php else: ?>
    <div class="visitor-note"><i class="fa-solid fa-eye"></i><span>Você está vendo as publicações da comunidade. <a href="<?= e(url('user/login')) ?>">Entre na sua conta</a> para publicar, curtir e comentar.</span></div>
  <?php endif; ?>

  <div class="feed-heading"><div><span class="chat-eyebrow">FIQUE POR DENTRO</span><h2><i class="fa-solid fa-bullhorn"></i> Publicações recentes</h2></div><span class="feed-count"><?= count($posts ?? []) ?> publicações</span></div>

  <?php if (!empty($posts)): ?>
    <div class="feed-list">
      <?php foreach ($posts as $p): $postId = (int)$p['id']; ?>
        <article class="community-post" id="post-<?= $postId ?>">
          <header class="post-author-row"><div class="avatar-default"><i class="fa-solid fa-user"></i></div><div class="post-author"><strong><?= e($p['nome']) ?></strong><small><?= !empty($p['data_publicacao']) ? date('d/m/Y \à\s H:i', strtotime($p['data_publicacao'])) : 'Publicação recente' ?></small></div></header>
          <div class="post-body"><h3><?= e($p['titulo']) ?></h3><p><?= nl2br(e($p['conteudo'])) ?></p></div>
          <div class="post-stats"><span><i class="fa-solid fa-heart"></i> <?= (int)$p['total_curtidas'] ?> curtidas</span><span><i class="fa-regular fa-comment"></i> <?= (int)$p['total_comentarios'] ?> comentários</span></div>
          <div class="post-actions">
            <?php if (!empty($_SESSION['usuario'])): ?>
              <form action="<?= e(url('chat/curtir')) ?>" method="POST"><input type="hidden" name="post_id" value="<?= $postId ?>"><button class="action-button <?= !empty($curtidasDoUsuario[$postId]) ? 'is-liked' : '' ?>" type="submit"><i class="fa-solid fa-heart"></i> <?= !empty($curtidasDoUsuario[$postId]) ? 'Curtido' : 'Curtir' ?></button></form>
              <a class="action-button" href="#comentario-<?= $postId ?>"><i class="fa-regular fa-comment"></i> Comentar</a>
            <?php else: ?><a class="action-button" href="<?= e(url('user/login')) ?>"><i class="fa-regular fa-heart"></i> Entre para curtir</a><a class="action-button" href="<?= e(url('user/login')) ?>"><i class="fa-regular fa-comment"></i> Entre para comentar</a><?php endif; ?>
          </div>
          <section class="comments-area" id="comentario-<?= $postId ?>">
            <h4>Comentários</h4>
            <?php if (!empty($comentariosPorPost[$postId])): ?>
              <?php foreach ($comentariosPorPost[$postId] as $c): ?><div class="single-comment"><div class="comment-avatar"><i class="fa-solid fa-user"></i></div><div><strong><?= e($c['nome']) ?></strong><p><?= nl2br(e($c['conteudo'])) ?></p><small><?= !empty($c['data_comentario']) ? date('d/m/Y H:i', strtotime($c['data_comentario'])) : '' ?></small></div></div><?php endforeach; ?>
            <?php else: ?><p class="no-comments">Ainda não há comentários. Seja a primeira pessoa a participar!</p><?php endif; ?>
            <?php if (!empty($_SESSION['usuario'])): ?>
              <form action="<?= e(url('chat/comentar')) ?>" method="POST" class="comment-form"><input type="hidden" name="post_id" value="<?= $postId ?>"><input type="text" name="conteudo" maxlength="1000" placeholder="Escreva um comentário..." required><button type="submit" aria-label="Enviar comentário"><i class="fa-solid fa-paper-plane"></i></button></form>
            <?php else: ?><p class="login-comment-hint"><a href="<?= e(url('user/login')) ?>">Entre na sua conta</a> para participar da conversa.</p><?php endif; ?>
          </section>
        </article>
      <?php endforeach; ?>
    </div>
  <?php else: ?><div class="empty-feed"><i class="fa-regular fa-comments"></i><h3>O mural está esperando a primeira publicação!</h3><p>Quando alguém compartilhar uma ideia, ela aparecerá aqui.</p></div><?php endif; ?>
</div>
