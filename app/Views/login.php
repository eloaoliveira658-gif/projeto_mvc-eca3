<section class="conta-pagina">
    <div class="conta-card">
        <div class="conta-icone"><i class="fa-solid fa-user-shield"></i></div>
        <h1>Entre na sua conta</h1>
        <p>Acesse seu perfil e participe do Chat ECA Digital.</p>
        <?php if (!empty($erro)): ?><p class="erro"><?= e($erro) ?></p><?php endif; ?>
        <form method="POST" action="<?= e(url('user/login')) ?>" class="form-conta">
            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
            <label for="login">Nome de usuário</label>
            <input id="login" type="text" name="login" placeholder="Digite seu usuário" required autocomplete="username">
            <label for="senha">Senha</label>
            <input id="senha" type="password" name="senha" placeholder="Digite sua senha" required autocomplete="current-password">
            <button type="submit" class="botao">Entrar</button>
        </form>
        <p class="conta-alternativa">Ainda não tem conta? <a href="<?= e(url('user/create')) ?>">Cadastre-se</a></p>
    </div>
</section>
