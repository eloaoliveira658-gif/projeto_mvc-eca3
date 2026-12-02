<a href="<?= e(url('user/login')) ?>">Já tenho uma conta. Entrar</a>
<h1><?= e($title) ?></h1>
<form method="POST" action="<?= e(url('user/store')) ?>" class="form-cadastro">
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

    <label for="name">Nome completo</label>
    <input id="name" type="text" name="name" maxlength="100" required value="<?= e($old['name'] ?? '') ?>">
    <?php if (isset($errors['name'])): ?><p class="erro"><?= e($errors['name']) ?></p><?php endif; ?>

    <label for="email">E-mail</label>
    <input id="email" type="email" name="email" maxlength="150" required value="<?= e($old['email'] ?? '') ?>">
    <?php if (isset($errors['email'])): ?><p class="erro"><?= e($errors['email']) ?></p><?php endif; ?>

    <label for="birth_date">Data de nascimento</label>
    <input id="birth_date" type="date" name="birth_date" max="<?= date('Y-m-d') ?>" required value="<?= e($old['birth_date'] ?? '') ?>">
    <?php if (isset($errors['birth_date'])): ?><p class="erro"><?= e($errors['birth_date']) ?></p><?php endif; ?>

    <label for="sex">Sexo</label>
    <select id="sex" name="sex" required>
        <option value="">Selecione</option>
        <?php foreach (['Feminino','Masculino','Outro','Prefiro não informar'] as $option): ?>
            <option value="<?= e($option) ?>" <?= (($old['sex'] ?? '') === $option) ? 'selected' : '' ?>><?= e($option) ?></option>
        <?php endforeach; ?>
    </select>
    <?php if (isset($errors['sex'])): ?><p class="erro"><?= e($errors['sex']) ?></p><?php endif; ?>

    <label for="address">Endereço</label>
    <input id="address" type="text" name="address" maxlength="150" required value="<?= e($old['address'] ?? '') ?>">
    <?php if (isset($errors['address'])): ?><p class="erro"><?= e($errors['address']) ?></p><?php endif; ?>

    <label for="city">Cidade</label>
    <input id="city" type="text" name="city" maxlength="100" required value="<?= e($old['city'] ?? '') ?>">
    <?php if (isset($errors['city'])): ?><p class="erro"><?= e($errors['city']) ?></p><?php endif; ?>

    <label for="login">Nome de usuário</label>
    <input id="login" type="text" name="login" minlength="4" maxlength="50" required value="<?= e($old['login'] ?? '') ?>">
    <?php if (isset($errors['login'])): ?><p class="erro"><?= e($errors['login']) ?></p><?php endif; ?>

    <label for="password">Senha</label>
    <input id="password" type="password" name="password" minlength="8" required>
    <?php if (isset($errors['password'])): ?><p class="erro"><?= e($errors['password']) ?></p><?php endif; ?>

    <fieldset>
        <legend>Área administrativa (opcional)</legend>
        <label for="admin_code">Código de administrador — deixe vazio se for usuário comum</label>
        <input id="admin_code" type="password" name="admin_code" inputmode="numeric" pattern="[0-9]{4}" maxlength="4" placeholder="4 números" value="">
        <?php if (isset($errors['admin_code'])): ?><p class="erro"><?= e($errors['admin_code']) ?></p><?php endif; ?>
        <small>Somente quem possui o código correto terá acesso ao painel administrativo.</small>
    </fieldset>

    <button type="submit" class="botao">Cadastrar</button>
</form>
