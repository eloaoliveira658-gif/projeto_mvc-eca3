<section class="configuracoes-pagina">
  <div class="configuracoes-cabecalho"><span class="configuracoes-icone"><i class="fa-solid fa-gear"></i></span><div><span class="configuracoes-selo">SUA CONTA</span><h1>Configurações</h1><p>Atualize seus dados ou gerencie sua conta no ECA Digital.</p></div></div>
  <?php if (!empty($mensagem)): ?><div class="config-alerta config-sucesso"><i class="fa-solid fa-circle-check"></i><?= e($mensagem) ?></div><?php endif; ?>
  <?php if (!empty($erro)): ?><div class="config-alerta config-erro"><i class="fa-solid fa-circle-exclamation"></i><?= e($erro) ?></div><?php endif; ?>

  <div class="configuracoes-cartao">
    <div class="configuracoes-titulo"><span><i class="fa-regular fa-user"></i></span><div><h2>Informações pessoais</h2><p>Altere o nome e o e-mail exibidos na sua conta.</p></div></div>
    <form class="config-form" method="POST" action="<?= e(url('user/updateSettings')) ?>">
      <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
      <label for="config-nome">Nome</label><input id="config-nome" type="text" name="name" maxlength="100" required value="<?= e($user['name'] ?? '') ?>">
      <label for="config-email">E-mail</label><input id="config-email" type="email" name="email" maxlength="150" required value="<?= e($user['email'] ?? '') ?>">
      <button type="submit" class="botao"><i class="fa-solid fa-floppy-disk"></i> Salvar alterações</button>
    </form>
  </div>

  <div class="configuracoes-cartao" id="privacidade">
    <div class="configuracoes-titulo"><span><i class="fa-solid fa-shield-halved"></i></span><div><h2>Privacidade e segurança</h2><p>Suas informações identificam suas publicações e comentários no Chat ECA Digital.</p></div></div>
    <div class="config-info-conta"><span><i class="fa-solid fa-lock"></i></span><p>Para proteger sua conta, a exclusão exige a confirmação da sua senha atual.</p></div>
  </div>

  <div class="configuracoes-cartao config-cartao-perigo">
    <div class="configuracoes-titulo"><span><i class="fa-solid fa-user-xmark"></i></span><div><h2>Excluir minha conta</h2><p>Essa ação é permanente e não poderá ser desfeita.</p></div></div>
    <p class="config-aviso-exclusao">Ao excluir a conta, seu acesso será encerrado e suas publicações e comentários vinculados à conta também serão removidos.</p>
    <form class="config-form config-form-exclusao" method="POST" action="<?= e(url('user/deleteAccount')) ?>" onsubmit="return confirm('Tem certeza de que deseja excluir permanentemente sua conta? Esta ação não poderá ser desfeita.');">
      <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
      <label for="senha-exclusao">Confirme sua senha atual</label><input id="senha-exclusao" type="password" name="current_password" autocomplete="current-password" required>
      <button type="submit" class="config-botao-excluir"><i class="fa-solid fa-trash-can"></i> Excluir minha conta</button>
    </form>
  </div>
  <a class="botao-secundario config-voltar" href="<?= e(url('user/profile')) ?>"><i class="fa-solid fa-arrow-left"></i> Voltar ao perfil</a>
</section>
