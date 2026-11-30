<section class="conta-pagina">
  <div class="conta-card">
    <div class="conta-icone"><i class="fa-solid fa-gear"></i></div>
    <h1>Configurações</h1>
    <p>Gerencie a segurança e as preferências da sua conta.</p>
    <?php if (!empty($_GET['salvo'])): ?><p class="sucesso">Senha atualizada com sucesso.</p><?php endif; ?>
    <?php if (!empty($_GET['erro'])): ?><p class="erro">Senha atual incorreta ou a nova senha tem menos de 8 caracteres.</p><?php endif; ?>
    <div class="config-bloco">
      <h2><i class="fa-solid fa-lock"></i> Alterar senha</h2>
      <form method="POST" action="<?= e(url('user/changePassword')) ?>" class="form-conta">
        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
        <label for="senha_atual">Senha atual</label><input id="senha_atual" type="password" name="senha_atual" required>
        <label for="nova_senha">Nova senha</label><input id="nova_senha" type="password" name="nova_senha" minlength="8" required>
        <button class="botao" type="submit">Atualizar senha</button>
      </form>
    </div>
    <div class="config-bloco" id="privacidade">
      <h2><i class="fa-solid fa-shield-halved"></i> Privacidade e segurança</h2>
      <p>Não compartilhe sua senha. Use uma senha exclusiva e saia da conta quando estiver em um dispositivo compartilhado.</p>
      <p>As informações do perfil são utilizadas para identificar sua conta e exibir seu nome e sua foto no site e no chat.</p>
    </div>
    <a class="link-voltar" href="<?= e(url('home/index')) ?>">Voltar ao início</a>
  </div>
</section>
