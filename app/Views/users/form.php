<section class="cadastro-tela">
    <div class="cadastro-lateral">
        <span class="cadastro-marca"><i class="fa-solid fa-shield-halved"></i> ECA DIGITAL</span>
        <div class="cadastro-lateral-conteudo">
            <span class="cadastro-tag">CRIE SUA CONTA</span>
            <h1>Faça parte de uma internet mais segura.</h1>
            <p>Cadastre-se para acessar sua conta e participar da comunidade ECA Digital.</p>
            <div class="cadastro-beneficio"><i class="fa-solid fa-user-shield"></i><span>Seus dados são utilizados para criar e identificar sua conta.</span></div>
            <div class="cadastro-beneficio"><i class="fa-solid fa-book-open"></i><span>Tenha acesso aos conteúdos e recursos do projeto.</span></div>
        </div>
        <a class="cadastro-voltar" href="<?= e(url('home/index')) ?>"><i class="fa-solid fa-arrow-left"></i> Voltar ao início</a>
    </div>

    <div class="cadastro-conteudo">
        <div class="cadastro-form-cabecalho">
            <span>CADASTRO</span>
            <h2><?= e($title) ?></h2>
            <p>Preencha os campos abaixo para criar sua conta.</p>
        </div>
        <?php if (!empty($errors)): ?>
            <div class="cadastro-erros"><i class="fa-solid fa-circle-exclamation"></i> Confira os campos destacados e tente novamente.</div>
        <?php endif; ?>

        <form method="POST" action="<?= e(url('user/store')) ?>" class="form-cadastro cadastro-form">
            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

            <div class="cadastro-grupo">
                <h3><span>1</span> Dados pessoais</h3>
                <div class="cadastro-grid">
                    <div class="cadastro-campo campo-largo">
                        <label for="name">Nome completo</label>
                        <input id="name" type="text" name="name" maxlength="100" placeholder="Digite seu nome completo" required value="<?= e($old['name'] ?? '') ?>">
                        <?php if (isset($errors['name'])): ?><p class="erro"><?= e($errors['name']) ?></p><?php endif; ?>
                    </div>
                    <div class="cadastro-campo">
                        <label for="email">E-mail</label>
                        <input id="email" type="email" name="email" maxlength="150" placeholder="seuemail@exemplo.com" required value="<?= e($old['email'] ?? '') ?>">
                        <?php if (isset($errors['email'])): ?><p class="erro"><?= e($errors['email']) ?></p><?php endif; ?>
                    </div>
                    <div class="cadastro-campo">
                        <label for="birth_date">Data de nascimento</label>
                        <input id="birth_date" type="date" name="birth_date" max="<?= date('Y-m-d') ?>" required value="<?= e($old['birth_date'] ?? '') ?>">
                        <?php if (isset($errors['birth_date'])): ?><p class="erro"><?= e($errors['birth_date']) ?></p><?php endif; ?>
                    </div>
                    <div class="cadastro-campo">
                        <label for="sex">Sexo</label>
                        <select id="sex" name="sex" required>
                            <option value="">Selecione uma opção</option>
                            <?php foreach (['Feminino','Masculino','Outro','Prefiro não informar'] as $option): ?>
                                <option value="<?= e($option) ?>" <?= (($old['sex'] ?? '') === $option) ? 'selected' : '' ?>><?= e($option) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['sex'])): ?><p class="erro"><?= e($errors['sex']) ?></p><?php endif; ?>
                    </div>
                    <div class="cadastro-campo">
                        <label for="address">Endereço</label>
                        <input id="address" type="text" name="address" maxlength="150" placeholder="Rua, número e bairro" required value="<?= e($old['address'] ?? '') ?>">
                        <?php if (isset($errors['address'])): ?><p class="erro"><?= e($errors['address']) ?></p><?php endif; ?>
                    </div>
                    <div class="cadastro-campo">
                        <label for="city">Cidade</label>
                        <input id="city" type="text" name="city" maxlength="100" placeholder="Sua cidade" required value="<?= e($old['city'] ?? '') ?>">
                        <?php if (isset($errors['city'])): ?><p class="erro"><?= e($errors['city']) ?></p><?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="cadastro-grupo">
                <h3><span>2</span> Dados de acesso</h3>
                <div class="cadastro-grid">
                    <div class="cadastro-campo campo-largo">
                        <label for="login">Nome de usuário</label>
                        <input id="login" type="text" name="login" minlength="4" maxlength="50" placeholder="Escolha um nome de usuário" required value="<?= e($old['login'] ?? '') ?>">
                        <?php if (isset($errors['login'])): ?><p class="erro"><?= e($errors['login']) ?></p><?php endif; ?>
                    </div>
                    <div class="cadastro-campo campo-largo">
                        <label for="password">Senha</label>
                        <input id="password" type="password" name="password" minlength="8" placeholder="Crie uma senha com pelo menos 8 caracteres" required>
                        <?php if (isset($errors['password'])): ?><p class="erro"><?= e($errors['password']) ?></p><?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="cadastro-grupo cadastro-grupo-admin">
                <h3><span><i class="fa-solid fa-key"></i></span> Área administrativa <small>Opcional</small></h3>
                <p>Este campo deve ser preenchido somente por quem possui o código de administrador. Se não for o caso, deixe em branco.</p>
                <div class="cadastro-campo">
                    <label for="admin_code">Código de administrador (4 números)</label>
                    <input id="admin_code" type="password" name="admin_code" inputmode="numeric" pattern="[0-9]{4}" maxlength="4" placeholder="Deixe vazio se não for administrador" value="">
                    <?php if (isset($errors['admin_code'])): ?><p class="erro"><?= e($errors['admin_code']) ?></p><?php endif; ?>
                </div>
            </div>

            <button type="submit" class="cadastro-enviar">Criar minha conta <i class="fa-solid fa-arrow-right"></i></button>
            <p class="cadastro-ja-tem">Já possui uma conta? <a href="<?= e(url('user/login')) ?>">Faça login</a></p>
        </form>
    </div>
</section>
