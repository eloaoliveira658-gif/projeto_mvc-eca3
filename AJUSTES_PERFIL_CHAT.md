# Atualizações do ECA Digital: perfil, contas e chat

## 1. Atualizar o banco de dados

No phpMyAdmin, selecione o banco `projeto_eca`, abra a aba **SQL** e execute o conteúdo do arquivo `database/atualizar_perfil_e_contas.sql`. Isso adiciona o campo `foto_perfil` à tabela `pessoa`, necessário para guardar o caminho da foto.

## 2. Como funcionam as contas

- Cada conta possui seu próprio `id_usuario`, login e senha.
- O mesmo endereço de e-mail identifica a mesma pessoa.
- Ao cadastrar uma conta com um e-mail já existente, o sistema reutiliza o mesmo `id_pessoa` e cria outro `id_usuario`.
- O login é único para cada conta.
- Após o cadastro, a pessoa já entra automaticamente no site e pode usar o chat.

Exemplo: duas contas com o mesmo e-mail podem ter `id_usuario` 10 e 11, mas ambas terão `id_pessoa` 4.

## 3. Perfil

Depois do login, a página inicial continua sendo exibida. O bloco **Acesse nosso site** deixa de aparecer. No cabeçalho, ao lado do botão de tema, aparece o avatar do usuário. Se ainda não houver foto, será mostrada a inicial do nome.

Ao clicar no avatar, ficam disponíveis Meu perfil, Configurações, Privacidade e segurança, Meu chat e Sair da conta. Em Meu perfil, o usuário pode enviar uma foto JPG, PNG ou WEBP de até 3 MB e editar nome e e-mail.

## 4. Chat

Visitantes podem ler publicações. Para criar publicações, comentar ou excluir seu próprio conteúdo, é necessário estar conectado. As publicações e comentários usam as tabelas existentes `postagem` e `comentario`.

## 5. Instalação

1. Faça uma cópia de segurança da pasta atual e do banco de dados.
2. Extraia esta pasta do projeto em `C:\xampp\htdocs`.
3. Confirme os dados de conexão em `config/database.php`.
4. Execute a atualização SQL descrita no item 1.
5. Abra `http://localhost/projeto_mvc-eca3/`.

A pasta `public/uploads/perfis` é criada automaticamente quando a primeira foto for enviada. O Apache/PHP precisa ter permissão de escrita nessa pasta.
