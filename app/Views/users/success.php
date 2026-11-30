<section class="conta-pagina pagina-sucesso-cadastro">
  <div class="conta-card cartao-sucesso-cadastro">
    <div class="sucesso-icone-grande" aria-hidden="true"><i class="fa-solid fa-check"></i></div>
    <h1>Cadastro feito com sucesso!</h1>
    <p>Sua conta foi criada e seus dados foram salvos.</p>
    <p>Agora volte à página inicial e entre usando o <strong>nome de usuário</strong> e a <strong>senha</strong> que você acabou de cadastrar.</p>
    <a class="botao botao-voltar-inicio" href="<?= e(url('home/index#acesso-conta')) ?>">
      <i class="fa-solid fa-arrow-left"></i> Voltar para a página inicial
    </a>
    <a class="link-voltar" href="<?= e(url('user/login')) ?>">Ir diretamente para entrar</a>
  </div>
</section>
