# Ajustes do cadastro e do chat

## Cadastro
- O formulário está em `app/Views/users/form.php`.
- O envio continua sendo feito para `user/store`.
- `app/Controllers/UserController.php` valida os dados e chama `User::create()`.
- `app/Models/User.php` grava os dados pessoais em `pessoa` e a conta em `usuario`, dentro de uma transação. A senha é armazenada com `password_hash()`.
- Confira se os dados de acesso em `config/database.php` correspondem ao MySQL do seu computador.

## Chat
- `app/Controllers/chatcontroller.php` controla publicações e comentários.
- `app/Models/post.php` usa a tabela `postagem`.
- `app/Models/comentario.php` usa a tabela `comentario`.
- As publicações e os comentários são gravados no MySQL e carregados novamente ao abrir o chat.
- O login também define `$_SESSION['usuario_id']`, compatibilizando a sessão usada pelo chat.

## Banco de dados
Se você ainda não criou o banco, importe `database/database.sql` no phpMyAdmin. Se o banco já existe e as tabelas do chat ainda não existem, execute `database/ajustar_chat.sql`.

O banco deve se chamar `projeto_eca`, com as tabelas `pessoa`, `usuario`, `postagem` e `comentario`. Não altere os nomes dessas tabelas sem também alterar os Models.

## Como testar
1. Inicie Apache e MySQL no XAMPP.
2. Confira `config/database.php` e ajuste usuário/senha do MySQL, se necessário.
3. Abra a página de cadastro e crie uma conta.
4. Entre com o login e a senha cadastrados.
5. Abra o Chat, publique uma mensagem e depois adicione um comentário.
6. Atualize a página. A publicação e o comentário devem continuar aparecendo.

Observação: os arquivos PHP foram verificados com `php -l`. A gravação real no banco precisa ser confirmada no seu computador, pois este ambiente não possui driver PDO do MySQL nem acesso ao seu servidor local.
