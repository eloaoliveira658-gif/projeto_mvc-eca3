<section class="inicio-pagina">
    <div class="inicio-hero">
        <div class="inicio-hero-conteudo">
            <span class="inicio-etiqueta"><i class="fa-solid fa-shield-heart"></i> ECA DIGITAL</span>
            <h1>Seus direitos também existem no <em>mundo digital!</em></h1>
            <p>Conheça seus direitos, aprenda a se proteger e descubra como construir uma internet mais segura para crianças e adolescentes.</p>
            <div class="inicio-botoes">
                <a href="<?= e(url('eca/index')) ?>" class="inicio-botao-principal">Conheça seus direitos <i class="fa-solid fa-arrow-right"></i></a>
                <a href="<?= e(url('seguranca/index')) ?>" class="inicio-botao-secundario">Dicas de segurança</a>
            </div>
            <div class="inicio-destaque"><i class="fa-solid fa-lock"></i><span>Informação e proteção para navegar com mais consciência.</span></div>
        </div>
        <div class="inicio-hero-ilustracao" aria-hidden="true">
            <div class="inicio-circulo"><i class="fa-solid fa-user-shield"></i></div>
            <span class="inicio-flutuante inicio-flutuante-um"><i class="fa-solid fa-heart"></i> Respeito</span>
            <span class="inicio-flutuante inicio-flutuante-dois"><i class="fa-solid fa-lock"></i> Segurança</span>
        </div>
    </div>

    <section class="inicio-secao explorar">
        <div class="inicio-titulo">
            <span>EXPLORE</span>
            <h2>O que você quer conhecer?</h2>
            <p>Encontre informações importantes para aproveitar a internet com responsabilidade.</p>
        </div>
        <div class="inicio-cards">
            <a href="<?= e(url('eca/index')) ?>" class="inicio-card">
                <span class="inicio-card-icone"><i class="fa-solid fa-book-open"></i></span>
                <h3>Conheça o ECA</h3>
                <p>Entenda o Estatuto da Criança e do Adolescente e seus direitos.</p>
                <b>Saiba mais <i class="fa-solid fa-arrow-right"></i></b>
            </a>
            <a href="<?= e(url('direitos/index')) ?>" class="inicio-card">
                <span class="inicio-card-icone"><i class="fa-solid fa-scale-balanced"></i></span>
                <h3>Direitos digitais</h3>
                <p>Descubra como seus direitos também devem ser respeitados on-line.</p>
                <b>Saiba mais <i class="fa-solid fa-arrow-right"></i></b>
            </a>
            <a href="<?= e(url('seguranca/index')) ?>" class="inicio-card">
                <span class="inicio-card-icone"><i class="fa-solid fa-shield-halved"></i></span>
                <h3>Segurança digital</h3>
                <p>Aprenda atitudes simples para se proteger na internet.</p>
                <b>Saiba mais <i class="fa-solid fa-arrow-right"></i></b>
            </a>
            <a href="<?= e(url('ajuda/index')) ?>" class="inicio-card">
                <span class="inicio-card-icone"><i class="fa-solid fa-hand-holding-heart"></i></span>
                <h3>Ajuda e denúncias</h3>
                <p>Saiba onde procurar orientação e ajuda quando precisar.</p>
                <b>Saiba mais <i class="fa-solid fa-arrow-right"></i></b>
            </a>
        </div>
    </section>

    <section class="inicio-faixa">
        <div class="inicio-faixa-icone"><i class="fa-solid fa-lightbulb"></i></div>
        <div>
            <h2>Uma internet melhor começa com informação.</h2>
            <p>Crianças e adolescentes têm direitos dentro e fora da internet. Conhecê-los é um passo importante para se proteger.</p>
        </div>
        <a href="<?= e(url('responsaveis/index')) ?>">Orientações para famílias <i class="fa-solid fa-arrow-right"></i></a>
    </section>

    <?php if (!empty($_SESSION['usuario']['id'])): ?>
        <section class="inicio-boas-vindas">
            <div><span>QUE BOM TER VOCÊ AQUI</span><h2>Bem-vindo(a), <?= e($_SESSION['usuario']['nome'] ?? 'usuário') ?>!</h2><p>Continue explorando os conteúdos e participe da nossa comunidade.</p></div>
            <a href="<?= e(url('chat/index')) ?>" class="inicio-botao-principal">Acessar o chat <i class="fa-solid fa-arrow-right"></i></a>
        </section>
    <?php else: ?>
        <section class="inicio-acesso">
            <div class="inicio-acesso-texto">
                <span>FAÇA PARTE</span>
                <h2>Entre para aproveitar todos os recursos</h2>
                <p>Faça login na sua conta ou cadastre-se gratuitamente. Você também pode continuar explorando os conteúdos como visitante.</p>
                <a href="<?= e(url('eca/index')) ?>" class="inicio-link-visitante">Continuar como visitante <i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <div class="inicio-login-card">
                <div class="inicio-login-icone"><i class="fa-solid fa-user-lock"></i></div>
                <h3>Acesse sua conta</h3>
                <p>Que bom ter você de volta!</p>
                <form action="<?= e(url('user/login')) ?>" method="POST">
                    <label for="inicio-login">Nome de usuário</label>
                    <input id="inicio-login" type="text" name="login" placeholder="Digite seu usuário" required>
                    <label for="inicio-senha">Senha</label>
                    <input id="inicio-senha" type="password" name="senha" placeholder="Digite sua senha" required>
                    <button type="submit">Entrar <i class="fa-solid fa-arrow-right"></i></button>
                </form>
                <div class="inicio-login-cadastro">Ainda não tem conta? <a href="<?= e(url('user/create')) ?>">Cadastre-se</a></div>
            </div>
        </section>
    <?php endif; ?>
</section>
