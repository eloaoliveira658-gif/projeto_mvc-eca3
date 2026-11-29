<section class="cadastro-pagina">
    <div class="cadastro-painel">
        <div class="cadastro-ilustracao">
            <div class="cadastro-icone"><i class="fa-solid fa-shield-heart"></i></div>
            <span class="cadastro-selo">ECA DIGITAL</span>
            <h2>Um espaço para aprender, compartilhar e se proteger.</h2>
            <p>Crie sua conta para participar da comunidade e conversar sobre segurança e direitos no ambiente digital.</p>
            <ul>
                <li><i class="fa-solid fa-check-circle"></i> Informação e proteção</li>
                <li><i class="fa-solid fa-check-circle"></i> Participação na comunidade</li>
                <li><i class="fa-solid fa-check-circle"></i> Seus dados protegidos</li>
            </ul>
        </div>

        <div class="cadastro-conteudo">
            <a class="cadastro-voltar" href="<?= e(url('home/index')) ?>"><i class="fa-solid fa-arrow-left"></i> Voltar ao início</a>
            <div class="cadastro-titulo">
                <span>JUNTE-SE A NÓS</span>
                <h1>Crie sua conta</h1>
                <p>Preencha os campos abaixo para começar.</p>
            </div>

            <form method="POST" action="<?= e(url('user/store')) ?>" class="form-cadastro" autocomplete="on">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

                <div class="campo-cadastro">
                    <label for="name">Nome completo</label>
                    <div class="campo-input"><i class="fa-regular fa-user"></i>
                        <input id="name" type="text" name="name" maxlength="100" placeholder="Digite seu nome completo" required autocomplete="name" value="<?= e($old['name'] ?? '') ?>">
                    </div>
                    <?php if (isset($errors['name'])): ?><p class="erro"><?= e($errors['name']) ?></p><?php endif; ?>
                </div>

                <div class="campo-cadastro">
                    <label for="email">E-mail</label>
                    <div class="campo-input"><i class="fa-regular fa-envelope"></i>
                        <input id="email" type="email" name="email" maxlength="150" placeholder="seuemail@exemplo.com" required autocomplete="email" value="<?= e($old['email'] ?? '') ?>">
                    </div>
                    <?php if (isset($errors['email'])): ?><p class="erro"><?= e($errors['email']) ?></p><?php endif; ?>
                </div>

                <div class="campo-cadastro">
                    <label for="login">Nome de usuário</label>
                    <div class="campo-input"><i class="fa-solid fa-at"></i>
                        <input id="login" type="text" name="login" minlength="4" maxlength="50" placeholder="Escolha um nome de usuário" required autocomplete="username" value="<?= e($old['login'] ?? '') ?>">
                    </div>
                    <small>Use pelo menos 4 caracteres, sem espaços.</small>
                    <?php if (isset($errors['login'])): ?><p class="erro"><?= e($errors['login']) ?></p><?php endif; ?>
                </div>

                <div class="campo-cadastro">
                    <label for="password">Senha</label>
                    <div class="campo-input"><i class="fa-solid fa-lock"></i>
                        <input id="password" type="password" name="password" minlength="8" placeholder="Crie uma senha com 8 caracteres ou mais" required autocomplete="new-password">
                    </div>
                    <?php if (isset($errors['password'])): ?><p class="erro"><?= e($errors['password']) ?></p><?php endif; ?>
                </div>

                <button type="submit" class="botao-cadastrar">Criar minha conta <i class="fa-solid fa-arrow-right"></i></button>
            </form>

            <p class="cadastro-login">Já possui uma conta? <a href="<?= e(url('user/login')) ?>">Faça login</a></p>
        </div>
    </div>
</section>
