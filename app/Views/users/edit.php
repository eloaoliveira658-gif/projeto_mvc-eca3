<a href="<?= e(url('user/index')) ?>">Voltar</a>
<h1>Editar usuário</h1>
<form method="POST" action="<?= e(url('user/update/' . (int)$user['id'])) ?>">
<input type="hidden" name="csrf" value="<?= e($csrf) ?>">
<label>Nome completo</label><input type="text" name="name" maxlength="100" required value="<?= e($user['name'] ?? '') ?>">
<?php if(isset($errors['name'])): ?><p class="erro"><?= e($errors['name']) ?></p><?php endif; ?>
<label>E-mail</label><input type="email" name="email" maxlength="150" required value="<?= e($user['email'] ?? '') ?>">
<?php if(isset($errors['email'])): ?><p class="erro"><?= e($errors['email']) ?></p><?php endif; ?>
<label>Data de nascimento</label><input type="date" name="birth_date" max="<?= date('Y-m-d') ?>" required value="<?= e($user['data_nascimento'] ?? $user['birth_date'] ?? '') ?>">
<?php if(isset($errors['birth_date'])): ?><p class="erro"><?= e($errors['birth_date']) ?></p><?php endif; ?>
<label>Sexo</label><select name="sex" required><option value="">Selecione</option><?php foreach(['Feminino','Masculino','Outro','Prefiro não informar'] as $o): ?><option value="<?= e($o) ?>" <?= (($user['sexo'] ?? $user['sex'] ?? '')===$o)?'selected':'' ?>><?= e($o) ?></option><?php endforeach; ?></select>
<?php if(isset($errors['sex'])): ?><p class="erro"><?= e($errors['sex']) ?></p><?php endif; ?>
<label>Endereço</label><input type="text" name="address" maxlength="150" required value="<?= e($user['endereco'] ?? $user['address'] ?? '') ?>">
<?php if(isset($errors['address'])): ?><p class="erro"><?= e($errors['address']) ?></p><?php endif; ?>
<label>Cidade</label><input type="text" name="city" maxlength="100" required value="<?= e($user['cidade'] ?? $user['city'] ?? '') ?>">
<?php if(isset($errors['city'])): ?><p class="erro"><?= e($errors['city']) ?></p><?php endif; ?>
<label>Nome de usuário</label><input type="text" name="login" minlength="4" maxlength="50" required value="<?= e($user['login'] ?? '') ?>">
<?php if(isset($errors['login'])): ?><p class="erro"><?= e($errors['login']) ?></p><?php endif; ?>
<label>Nova senha (opcional)</label><input type="password" name="password" minlength="8" placeholder="Deixe vazio para manter a senha atual">
<?php if(isset($errors['password'])): ?><p class="erro"><?= e($errors['password']) ?></p><?php endif; ?>
<button type="submit" class="botao">Salvar alterações</button>
</form>
