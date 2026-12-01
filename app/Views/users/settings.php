<section class="perfil-pagina">
  <h1>Configurações</h1><p>Gerencie sua conta no ECA Digital.</p>
  <div class="perfil-dados"><h2>Informações da conta</h2><p><strong>Nome:</strong> <?= e($user['name'] ?? '') ?></p><p><strong>E-mail:</strong> <?= e($user['email'] ?? '') ?></p><p id="privacidade"><strong>Privacidade e segurança</strong></p><p>Suas informações de conta são utilizadas para identificar suas publicações e comentários no Chat ECA Digital.</p></div>
  <a class="botao-secundario" href="<?= e(url('user/profile')) ?>">Voltar ao perfil</a>
</section>