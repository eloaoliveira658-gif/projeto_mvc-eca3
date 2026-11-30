<section class="conta-pagina">
  <div class="conta-card">
    <div class="conta-icone"><i class="fa-solid fa-user-plus"></i></div>
    <h1><?= e($title) ?></h1>
    <p>Crie sua conta para participar do Chat ECA Digital.</p>
    <p class="conta-alternativa">Já tem uma conta? <a href="<?= e(url('user/login')) ?>">Entrar</a></p>
    <?php if (isset($errors['general'])): ?><p class="erro"><?= e($errors['general']) ?></p><?php endif; ?>
    <form method="POST" action="<?= e(url('user/store')) ?>" class="form-conta">
      <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
      <label for="name">Nome completo</label>
      <input id="name" type="text" name="name" maxlength="100" required value="<?= e($old['name'] ?? '') ?>">
      <?php if (isset($errors['name'])): ?><p class="erro"><?= e($errors['name']) ?></p><?php endif; ?>

      <label for="email">E-mail</label>
      <input id="email" type="email" name="email" maxlength="150" required value="<?= e($old['email'] ?? '') ?>">
      <?php if (isset($errors['email'])): ?><p class="erro"><?= e($errors['email']) ?></p><?php endif; ?>
      <small class="ajuda-campo">Você pode usar o mesmo e-mail em mais de uma conta, mas cada conta precisa ter um nome de usuário diferente.</small>

      <label for="login">Nome de usuário</label>
      <input id="login" type="text" name="login" minlength="4" maxlength="50" required value="<?= e($old['login'] ?? '') ?>" autocomplete="username">
      <?php if (isset($errors['login'])): ?><p class="erro"><?= e($errors['login']) ?></p><?php endif; ?>

      <label for="password">Senha</label>
      <input id="password" type="password" name="password" minlength="8" required autocomplete="new-password">
      <?php if (isset($errors['password'])): ?><p class="erro"><?= e($errors['password']) ?></p><?php endif; ?>
      <button type="submit" class="botao">Criar minha conta</button>
    </form>
  </div>
</section>
