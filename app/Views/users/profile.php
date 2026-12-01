<section class="perfil-pagina">
  <div class="perfil-cabecalho"><span class="perfil-icone-grande"><i class="fa-solid fa-circle-user"></i></span><div><h1>Meu perfil</h1><p>Confira as informações da sua conta no ECA Digital.</p></div></div>
  <div class="perfil-dados">
    <p><strong>Nome:</strong> <?= e($user['name'] ?? '') ?></p>
    <p><strong>E-mail:</strong> <?= e($user['email'] ?? '') ?></p>
    <p><strong>Nome de usuário:</strong> <?= e($user['login'] ?? '') ?></p>
    <p><strong>ID da conta:</strong> <?= e($user['id'] ?? '') ?></p>
  </div>
  <a class="botao" href="<?= e(url('user/settings')) ?>">Configurações</a>
  <a class="botao-secundario" href="<?= e(url('home/index')) ?>">Voltar ao início</a>
</section>