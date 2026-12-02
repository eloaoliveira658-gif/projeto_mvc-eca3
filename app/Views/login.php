<section class="login-tela">
    <div class="login-painel-lateral">
        <a href="<?= e(url('home/index')) ?>" class="login-marca"><i class="fa-solid fa-shield-halved"></i> ECA DIGITAL</a>
        <div class="login-mensagem">
            <span>INFORMAÇÃO • PROTEÇÃO • SEGURANÇA</span>
            <h1>Bom ter você de volta!</h1>
            <p>Continue aprendendo sobre seus direitos e sobre como navegar com segurança no ambiente digital.</p>
            <div class="login-simbolo"><i class="fa-solid fa-user-shield"></i></div>
        </div>
        <a href="<?= e(url('home/index')) ?>" class="login-voltar"><i class="fa-solid fa-arrow-left"></i> Voltar ao início</a>
    </div>

    <div class="login-area-form">
        <div class="login-card">
            <div class="login-icone"><i class="fa-solid fa-user-lock"></i></div>
            <span class="login-tag">ÁREA DO USUÁRIO</span>
            <h2>Entrar na sua conta</h2>
            <p class="login-descricao">Informe seus dados para acessar o ECA Digital.</p>
            <?php if (!empty($erro)): ?><p class="erro login-erro"><i class="fa-solid fa-circle-exclamation"></i> <?= e($erro) ?></p><?php endif; ?>
            <form method="POST" action="<?= e(url('user/login')) ?>" class="login-formulario">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <label for="login">Nome de usuário</label>
                <div class="login-input-wrap"><i class="fa-regular fa-user"></i><input id="login" type="text" name="login" placeholder="Digite seu usuário" autocomplete="username" required></div>
                <label for="senha">Senha</label>
                <div class="login-input-wrap"><i class="fa-solid fa-lock"></i><input id="senha" type="password" name="senha" placeholder="Digite sua senha" autocomplete="current-password" required></div>
                <button type="submit">Entrar <i class="fa-solid fa-arrow-right"></i></button>
            </form>
            <div class="login-divisor"><span>OU</span></div>
            <p class="login-cadastro">Ainda não tem uma conta? <a href="<?= e(url('user/create')) ?>">Cadastre-se gratuitamente</a></p>
            <a class="login-visitante" href="<?= e(url('eca/index')) ?>">Explorar como visitante</a>
        </div>
    </div>
</section>
