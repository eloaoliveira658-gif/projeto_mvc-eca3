<section class="conta-pagina">
<h1>Entrar na sua conta</h1>
<p>Informe seus dados para acessar o sistema.</p>
<?php if (!empty($erro)): ?><p class="erro"><?= e($erro) ?></p><?php endif; ?>
<form method="POST" action="<?= e(url('user/login')) ?>">
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
    <label for="login">Nome de usuário</label>
    <input id="login" type="text" name="login" placeholder="Digite seu usuário" required>
    <label for="senha">Senha</label>
    <input id="senha" type="password" name="senha" placeholder="Digite sua senha" required>
    <button type="submit" class="botao">Entrar</button>
</form>
<p>Ainda não tem conta? <a href="<?= e(url('user/create')) ?>">Cadastre-se</a></p>
</section>
