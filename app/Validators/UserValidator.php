<?php
namespace App\Validators;

class UserValidator
{
    public function validate(array $input): array
    {
        $errors = [];
        if (trim($input['name'] ?? '') === '') $errors['name'] = 'Informe seu nome completo.';
        elseif (mb_strlen($input['name']) > 100) $errors['name'] = 'Nome muito grande.';

        if (!filter_var($input['email'] ?? '', FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Informe um e-mail válido.';
        elseif (mb_strlen($input['email']) > 150) $errors['email'] = 'E-mail muito grande.';

        if (!preg_match('/^[a-zA-Z0-9_.-]{4,50}$/', $input['login'] ?? '')) {
            $errors['login'] = 'Use de 4 a 50 caracteres: letras, números, ponto, hífen ou underline.';
        }
        if (!is_string($input['password'] ?? null) || strlen($input['password']) < 8) {
            $errors['password'] = 'A senha deve ter pelo menos 8 caracteres.';
        }
        $date = $input['birth_date'] ?? '';
        $parsed = \DateTime::createFromFormat('Y-m-d', $date);
        if (!$parsed || $parsed->format('Y-m-d') !== $date || $date > date('Y-m-d')) {
            $errors['birth_date'] = 'Informe uma data de nascimento válida.';
        }
        if (!in_array($input['sex'] ?? '', ['Feminino', 'Masculino', 'Outro', 'Prefiro não informar'], true)) {
            $errors['sex'] = 'Selecione uma opção para sexo.';
        }
        if (trim($input['address'] ?? '') === '') $errors['address'] = 'Informe seu endereço.';
        if (trim($input['city'] ?? '') === '') $errors['city'] = 'Informe sua cidade.';

        $adminCode = $input['admin_code'] ?? '';
        if ($adminCode !== '' && !preg_match('/^\d{4}$/', $adminCode)) {
            $errors['admin_code'] = 'O código deve conter exatamente quatro números.';
        } elseif ($adminCode !== '' && $adminCode !== '1234') {
            $errors['admin_code'] = 'Código de administrador incorreto. Deixe vazio para criar uma conta comum.';
        }
        return $errors;
    }
}
