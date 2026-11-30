<section class="conta-pagina">
  <div class="conta-card perfil-edicao">
    <div class="perfil-capa">
      <?php if (!empty($user['foto_perfil'])): ?><img src="<?= e(asset($user['foto_perfil'])) ?>" alt="Foto atual do perfil"><?php else: ?><span><i class="fa-solid fa-circle-user" aria-hidden="true"></i></span><?php endif; ?>
    </div>
    <h1>Meu perfil</h1>
    <p>Visualize e atualize as informações da sua conta.</p>
    <?php if (!empty($mensagem)): ?><p class="sucesso">Alterações salvas com sucesso!</p><?php endif; ?>
    <?php if (!empty($_GET['erro'])): ?><p class="erro">Não foi possível salvar. Confira os dados e a foto (JPG, PNG ou WEBP, até 3 MB).</p><?php endif; ?>
    <form method="POST" action="<?= e(url('user/updateProfile')) ?>" enctype="multipart/form-data" class="form-conta">
      <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
      <label for="foto">Foto de perfil</label>
      <input id="foto" type="file" name="foto" accept="image/png,image/jpeg,image/webp">
      <label for="name">Nome completo</label>
      <input id="name" type="text" name="name" maxlength="100" required value="<?= e($user['name']) ?>">
      <label for="email">E-mail</label>
      <input id="email" type="email" name="email" maxlength="150" required value="<?= e($user['email']) ?>">
      <label>Nome de usuário</label>
      <input type="text" value="<?= e($user['login']) ?>" disabled>
      <button type="submit" class="botao">Salvar alterações</button>
    </form>
    <a class="link-voltar" href="<?= e(url('home/index')) ?>">Voltar ao início</a>
  </div>
</section>
